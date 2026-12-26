// SIMAPEL: formulir hasil peserta. Total dan persentase dihitung langsung saat angka diketik;
// server menghitung dan memeriksa ulang seluruhnya.
'use strict';

(function () {
    var form = document.getElementById('result-form');

    if (!form) {
        return;
    }

    var totalsOnly = document.getElementById('totals_only');
    var stages = Array.from(form.querySelectorAll('[data-stage]'));
    var certified = document.getElementById('certified');
    var competent = document.getElementById('competent');
    var countFormat = new Intl.NumberFormat('id-ID');
    var rateFormat = new Intl.NumberFormat('id-ID', { maximumFractionDigits: 1 });

    function field(stage, column) {
        return document.getElementById(stage.dataset.stage + '_' + column);
    }

    // Kosong berarti belum diisi, berbeda dari 0.
    function read(input) {
        return input === null || input.value === '' ? null : Number(input.value);
    }

    function showError(row, message) {
        row.classList.toggle('invalid', message !== '');
        row.querySelector('.field-error').textContent = message;
        row.querySelectorAll('input').forEach(function (input) {
            if (message === '') {
                input.removeAttribute('aria-invalid');
            } else {
                input.setAttribute('aria-invalid', 'true');
            }
        });
    }

    function updateTotals() {
        stages.forEach(function (stage) {
            var male = read(field(stage, 'male'));
            var female = read(field(stage, 'female'));
            if (!totalsOnly.checked) {
                field(stage, 'total').value = male === null || female === null ? '' : male + female;
            }
        });
    }

    /** Pesan yang sama dengan App\Domain\Result\ParticipantResult. */
    function stageError(stage, previous) {
        var message = '';
        [['total', ''], ['male', ' L'], ['female', ' P']].some(function (pair) {
            var number = read(field(stage, pair[0]));
            var limit = read(field(previous, pair[0]));
            if (number !== null && limit !== null && number > limit) {
                message = 'Jumlah ' + stage.dataset.name + pair[1] + ' tidak boleh melebihi ' + previous.dataset.name + pair[1] + ' (' + limit + ').';
            }
            return message !== '';
        });
        return message;
    }

    function checkStages() {
        var previous = null;
        stages.forEach(function (stage) {
            showError(stage, previous === null ? '' : stageError(stage, previous));
            if (field(stage, 'total').value !== '') {
                previous = stage;
            }
        });
    }

    function showRate(id, part, whole, mustFit) {
        var card = document.getElementById(id);
        var value = card.querySelector('[data-value]');
        var bar = card.querySelector('progress');
        var hasBoth = part !== null && whole !== null && whole > 0;
        var tooLarge = hasBoth && mustFit && part > whole;
        var rate = hasBoth && !tooLarge ? part / whole * 100 : null;
        var text = rate !== null ? rateFormat.format(rate) + '%' : tooLarge ? 'Persentase muncul setelah jumlah diperbaiki' : 'Belum dapat dihitung';

        value.textContent = text;
        value.className = rate === null ? 'muted' : 'rate-value';
        bar.hidden = rate === null;
        bar.value = Math.min(100, rate === null ? 0 : rate);
        card.querySelector('[data-detail]').textContent = hasBoth
            ? card.dataset.text.replace(':part', countFormat.format(part)).replace(':whole', countFormat.format(whole))
            : '';
    }

    function updateCertification(passed) {
        if (certified === null) {
            return;
        }
        var takers = read(certified);
        var passing = read(competent);
        var tooMany = takers !== null && passing !== null && passing > takers;

        showError(competent.closest('.count-row'), tooMany ? 'Jumlah kompeten tidak boleh melebihi peserta sertifikasi (' + takers + ').' : '');
        showError(certified.closest('.count-row'), '');
        document.getElementById('not_competent').value = takers === null || passing === null || tooMany ? '' : takers - passing;
        document.getElementById('certified-notice').hidden = takers === null || passed === null || takers <= passed;
        showRate('certification-rate', takers, passed, false);
        showRate('competence-rate', passing, takers, true);
    }

    function refresh() {
        updateTotals();
        var passed = read(document.getElementById('passed_total'));
        checkStages();
        showRate('pass-rate', passed, read(document.getElementById('onboarded_total')), true);
        updateCertification(passed);
    }

    // Rincian L dan P disimpan sementara agar kembali bila pilihannya dibatalkan.
    totalsOnly.addEventListener('change', function () {
        stages.forEach(function (stage) {
            ['male', 'female'].forEach(function (column) {
                var input = field(stage, column);
                if (totalsOnly.checked) {
                    input.dataset.kept = input.value;
                    input.value = '';
                } else {
                    input.value = input.dataset.kept || '';
                }
                input.disabled = totalsOnly.checked;
            });
            field(stage, 'total').readOnly = !totalsOnly.checked;
        });
        refresh();
    });

    form.addEventListener('input', refresh);

    // --- Perubahan yang belum disimpan ---

    var dialog = document.getElementById('leave-dialog');
    var leaveLink = document.getElementById('leave-confirm');
    // Formulir yang kembali dengan galat memuat isian yang belum tersimpan.
    var isDirty = form.querySelector('[aria-invalid=true]') !== null;

    form.addEventListener('input', function () { isDirty = true; });
    form.addEventListener('submit', function () { isDirty = false; });
    leaveLink.addEventListener('click', function () { isDirty = false; });
    document.getElementById('leave-cancel').addEventListener('click', function () { dialog.close(); });
    window.addEventListener('beforeunload', function (event) {
        if (isDirty) {
            event.preventDefault();
        }
    });

    document.addEventListener('click', function (event) {
        var link = event.target.closest('a[href]');
        var staysHere = !link || link === leaveLink || link.target === '_blank' || link.getAttribute('href').charAt(0) === '#';

        if (!isDirty || staysHere || event.ctrlKey || event.metaKey || event.shiftKey) {
            return;
        }
        event.preventDefault();
        leaveLink.href = link.href;
        dialog.showModal();
    });

    // Galat dari server dipertahankan sampai angkanya diubah.
    if (!isDirty) {
        refresh();
    }
}());
