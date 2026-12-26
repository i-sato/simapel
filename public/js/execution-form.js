// SIMAPEL: formulir pelaksanaan. Tanpa skrip ini formulir tetap dapat dikirim;
// server memeriksa ulang seluruh aturannya.
'use strict';

(function () {
    var MIN_SEARCH_LENGTH = 2;
    var form = document.getElementById('execution-form');

    if (!form) {
        return;
    }

    var years = JSON.parse(form.dataset.years);
    var start = document.getElementById('period_start');
    var end = document.getElementById('period_end');
    var place = document.getElementById('location');
    var overlaps = document.getElementById('overlaps');
    var trainings = document.getElementById('trainings');
    var addButton = document.getElementById('add-training');
    var saveButton = document.getElementById('save-draft');
    var submitButton = document.getElementById('submit-plan');
    var saveLabel = saveButton.textContent;
    var nextKey = Date.now();

    // --- Tanggal ---

    var parse = window.simapelCalendar.parse;
    var iso = window.simapelCalendar.iso;
    var show = window.simapelCalendar.show;

    function rangeText(from, until) {
        var full = { day: 'numeric', month: 'long', year: 'numeric' };
        if (from === until) {
            return show(parse(from), full);
        }
        var sameYear = from.slice(0, 4) === until.slice(0, 4);
        var sameMonth = from.slice(0, 7) === until.slice(0, 7);
        var first = sameMonth ? { day: 'numeric' } : sameYear ? { day: 'numeric', month: 'long' } : full;
        return show(parse(from), first) + '–' + show(parse(until), full);
    }

    function validRange(from, until) {
        return from !== '' && until !== '' && from <= until;
    }

    function checkOrder(from, until) {
        until.setCustomValidity(from.value && until.value && until.value < from.value ? 'Tanggal selesai tidak boleh sebelum tanggal mulai.' : '');
    }

    function notice(element, text) {
        element.hidden = text === '';
        element.querySelector('span').textContent = text;
    }

    // --- Menambahkan pelatihan ke pelaksanaan lain ---

    function joinedChoice() {
        return overlaps.querySelector('input[name=placement]:checked');
    }

    function updatePlacement() {
        var choice = joinedChoice();
        document.getElementById('time-and-place').disabled = choice !== null;
        document.getElementById('support').disabled = choice !== null;
        notice(document.getElementById('joined-summary'), choice ? 'Waktu, lokasi, mitra, petugas, dan logistik mengikuti pelaksanaan yang dipilih: ' + choice.dataset.summary + '.' : '');
        saveButton.textContent = choice ? 'Tambahkan ke pelaksanaan' : saveLabel;
        saveButton.classList.toggle('btn-outline', choice === null && submitButton !== null);
        if (submitButton) {
            submitButton.hidden = choice !== null;
        }
    }

    // --- Tahun anggaran dan pemberitahuan ---

    function currentYear() {
        return start.value ? start.value.slice(0, 4) : form.dataset.currentYear;
    }

    function updateYear() {
        var year = currentYear();
        var label = 'TA ' + year;
        var known = Object.prototype.hasOwnProperty.call(years, year);
        document.getElementById('fiscal-year-text').textContent = !known
            ? label + ' belum ada. Tambahkan dulu di Tahun anggaran dan akademi.'
            : label + (start.value ? ', mengikuti tanggal mulai' : ', tahun berjalan selama tanggal mulai belum diisi');
        notice(document.getElementById('preparation-notice'), known && !years[year]
            ? label + ' masih dalam persiapan. Rencana dapat disimpan sebagai draf dan diajukan setelah ' + label + ' aktif.' : '');

        trainings.querySelectorAll('optgroup').forEach(function (group) {
            group.disabled = group.dataset.year !== year;
            group.hidden = group.disabled;
        });
        trainings.querySelectorAll('[data-academy]').forEach(function (select) {
            var option = select.selectedOptions[0];
            if (option && option.parentElement.disabled) {
                select.value = '';
            }
        });
        updateTrainings();

        if (year !== batchYear) {
            batchYear = year;
            refreshBatches();
        }
    }

    // --- Batch: melanjutkan nomor tema dan level yang sama pada tahun anggaran yang sama ---

    var batchYear = currentYear();

    function hasSeries(row, theme, level) {
        return row.querySelector('[data-theme]').value === theme && row.querySelector('[data-level]').value === level;
    }

    function sameSeries(row, theme, level) {
        return Array.from(trainings.querySelectorAll('[data-training]')).filter(function (other) {
            return other !== row && hasSeries(other, theme, level);
        });
    }

    function fillBatch(row) {
        var theme = row.querySelector('[data-theme]').value;
        var level = row.querySelector('[data-level]').value;
        var batch = row.querySelector('[data-batch]');
        var year = currentYear();
        batch.value = '';

        if (theme === '' || level === '') {
            return Promise.resolve();
        }
        return fetch(form.dataset.batchUrl + '?' + new URLSearchParams({ tema: theme, level: level, tahun: year, kecuali: row.querySelector('[name$="[id]"]').value }), { headers: { Accept: 'application/json' } })
            .then(function (response) {
                return response.ok ? response.json() : null;
            })
            .then(function (result) {
                // Tema, level, tahun, atau batch dapat berubah selagi jawaban ditunggu.
                if (!result || batch.value !== '' || year !== currentYear() || !hasSeries(row, theme, level)) {
                    return;
                }
                batch.value = Math.max.apply(null, [result.batch].concat(sameSeries(row, theme, level).map(function (other) {
                    return Number(other.querySelector('[data-batch]').value) + 1;
                })));
                row.dataset.autoBatch = batch.value;
            })
            .catch(function () {});
    }

    // Pergantian tahun hanya menghitung ulang batch yang belum diubah pengguna.
    function refreshBatches() {
        var rows = Array.from(trainings.querySelectorAll('[data-auto-batch]')).filter(function (row) {
            return row.querySelector('[data-batch]').value === row.dataset.autoBatch;
        });
        rows.forEach(function (row) {
            row.querySelector('[data-batch]').value = '';
        });
        rows.reduce(function (previous, row) {
            return previous.then(function () {
                return fillBatch(row);
            });
        }, Promise.resolve());
    }

    function updateTrainings() {
        var closing = currentYear() + '-12-15';
        var late = end.value > closing;

        trainings.querySelectorAll('[data-training]').forEach(function (row, index) {
            var academy = row.querySelector('[data-academy]');
            var picked = row.querySelector('[data-theme]');
            var theme = picked.value ? picked.selectedOptions[0].textContent.trim() : '';
            var from = row.querySelector('[data-start]');
            var until = row.querySelector('[data-end]');
            var body = row.querySelector('[data-certification-body]').closest('.field');
            var name = [academy.value ? academy.selectedOptions[0].textContent : '', theme].filter(Boolean).join(' · ');

            row.querySelector('[data-training-title]').textContent = 'Pelatihan ' + (index + 1) + (name ? ': ' + name : '');
            body.hidden = row.querySelector('[data-certification]').value === 'tidak_ada';
            checkOrder(from, until);
            late = late || until.value > closing;

            var outside = validRange(from.value, until.value) && validRange(start.value, end.value) && (from.value < start.value || until.value > end.value);
            notice(row.querySelector('[data-outside-period]'), outside
                ? 'Tanggal pelaksanaan berada di luar tanggal periode, ' + rangeText(start.value, end.value) + '.' : '');

            var openLate = false;
            row.querySelectorAll('[data-closes]').forEach(function (closes) {
                var opens = closes.closest('[data-row]').querySelector('[data-opens]');
                closes.setCustomValidity(opens.value && closes.value && closes.value < opens.value ? 'Tanggal tutup tidak boleh sebelum tanggal buka.' : '');
                openLate = openLate || (from.value !== '' && closes.value > from.value);
            });
            notice(row.querySelector('[data-open-after-start]'), openLate ? 'Pendaftaran masih dibuka setelah pelatihan dimulai.' : '');

            row.querySelectorAll('[data-repeater]').forEach(function (repeater) {
                var removers = repeater.querySelectorAll('[data-remove-row]');
                repeater.querySelector('[data-add-row]').hidden = false;
                removers.forEach(function (button) {
                    button.hidden = removers.length === 1;
                });
            });

            var remove = row.querySelector('[data-remove-training]');
            if (remove) {
                remove.hidden = trainings.children.length === 1;
            }
        });

        notice(document.getElementById('closing-notice'), late
            ? 'Tanggal selesai melewati 15 Desember, batas tutup buku TA ' + currentYear() + '.' : '');
    }

    // --- Pelaksanaan yang beririsan ---

    var overlapRequest = null;
    var overlapTimer = null;

    function loadOverlaps() {
        clearTimeout(overlapTimer);
        overlapTimer = setTimeout(function () {
            var choice = joinedChoice();
            var query = new URLSearchParams({
                location: place.value, period_start: start.value, period_end: end.value,
                placement: choice ? choice.value : '', kecuali: form.dataset.execution,
            });
            if (overlapRequest) {
                overlapRequest.abort();
            }
            overlapRequest = new AbortController();
            fetch(form.dataset.overlapsUrl + '?' + query, { signal: overlapRequest.signal, headers: { Accept: 'text/html' } })
                .then(function (response) {
                    if (!response.ok) {
                        throw new Error(String(response.status));
                    }
                    return response.text();
                })
                .then(function (html) {
                    // HTML dari server sendiri, sudah di-escape oleh Blade.
                    overlaps.innerHTML = html;
                    updatePlacement();
                })
                .catch(function (error) {
                    if (error.name !== 'AbortError') {
                        overlaps.textContent = 'Jadwal lain belum dapat diperiksa. Pelaksanaan tetap dapat disimpan.';
                    }
                });
        }, 300);
    }

    // Permintaan yang tiba setelah penyimpanan akan menghabiskan pesan sukses di sesi.
    form.addEventListener('submit', function () {
        clearTimeout(overlapTimer);
        if (overlapRequest) {
            overlapRequest.abort();
        }
    });

    // --- Kalender dua bulan ---

    var counts = {};
    var countsMonth = '';
    var calendar = window.simapelCalendar.create(document.getElementById('period-calendar'), {
        day: start.value || iso(new Date()),
        months: 2,
        help: 'Angka pada tanggal menunjukkan jumlah pelaksanaan yang sudah terjadwal.',
        countOf: function (value) {
            return counts[value] || 0;
        },
        isSelected: function (value) {
            return value === start.value || value === end.value;
        },
        isInRange: function (value) {
            return validRange(start.value, end.value) && value > start.value && value < end.value;
        },
        summary: function () {
            if (validRange(start.value, end.value)) {
                return 'Terpilih: ' + rangeText(start.value, end.value) + ' (' + ((parse(end.value) - parse(start.value)) / 86400000 + 1) + ' hari)';
            }
            return start.value && !end.value
                ? 'Mulai ' + rangeText(start.value, start.value) + '. Pilih tanggal selesai.'
                : 'Pilih tanggal mulai, lalu tanggal selesai.';
        },
        onDraw: loadCounts,
        onPick: function (value) {
            if (start.value && !end.value && value >= start.value) {
                end.value = value;
            } else {
                start.value = value;
                end.value = '';
            }
            periodChanged();
            calendar.focusOn(value);
        },
    });

    function loadCounts(month) {
        if (countsMonth === month) {
            return;
        }
        countsMonth = month;
        fetch(form.dataset.countsUrl + '?' + new URLSearchParams({ bulan: month, kecuali: form.dataset.execution }), { headers: { Accept: 'application/json' } })
            .then(function (response) {
                return response.ok ? response.json() : {};
            })
            .then(function (result) {
                if (month === calendar.shownMonth()) {
                    counts = result;
                    calendar.refresh();
                }
            })
            .catch(function () {
                counts = {};
            });
    }

    function periodChanged() {
        checkOrder(start, end);
        updateYear();
        loadOverlaps();
    }

    // --- Pelatihan ---

    addButton.hidden = false;
    addButton.addEventListener('click', function () {
        var template = document.getElementById('training-template');
        trainings.insertAdjacentHTML('beforeend', template.innerHTML.replaceAll('__KEY__', String(nextKey++)));
        simapelPicker.enhance(trainings.lastElementChild);
        updateYear();
        trainings.lastElementChild.querySelector('[data-academy]').focus();
    });

    trainings.addEventListener('click', function (event) {
        if (event.target.closest('[data-remove-training]')) {
            event.target.closest('[data-training]').remove();
            updateTrainings();
            addButton.focus();
            return;
        }

        var repeater = event.target.closest('[data-repeater]');
        if (repeater && event.target.closest('[data-add-row]')) {
            var rows = repeater.querySelector('[data-rows]');
            rows.insertAdjacentHTML('beforeend', repeater.querySelector('[data-row-template]').innerHTML.replaceAll('__ROW__', String(nextKey++)));
            simapelPicker.enhance(rows.lastElementChild);
            updateTrainings();
            rows.lastElementChild.querySelector('input, select').focus();
        } else if (repeater && event.target.closest('[data-remove-row]')) {
            event.target.closest('[data-row]').remove();
            updateTrainings();
            repeater.querySelector('[data-add-row]').focus();
        }
    });
    trainings.addEventListener('input', updateTrainings);
    trainings.addEventListener('change', function (event) {
        updateTrainings();
        if (event.target.matches('[data-theme], [data-level]')) {
            fillBatch(event.target.closest('[data-training]'));
        }
    });

    // Tema yang baru ditambahkan di tab lain langsung dapat dipilih tanpa memuat ulang formulir.
    var themesOpened = false;

    trainings.addEventListener('click', function (event) {
        themesOpened = themesOpened || event.target.closest('[data-manage-themes]') !== null;
    });
    window.addEventListener('focus', function () {
        if (!themesOpened) {
            return;
        }
        fetch(form.dataset.themesUrl, { headers: { Accept: 'application/json' } })
            .then(function (response) {
                return response.ok ? response.json() : [];
            })
            .then(function (themes) {
                var template = document.getElementById('training-template').content;
                [trainings, template].forEach(function (root) {
                    root.querySelectorAll('[data-theme]').forEach(function (select) {
                        themes.forEach(function (theme) {
                            if (!select.querySelector('option[value="' + theme.id + '"]')) {
                                select.append(new Option(theme.name, theme.id));
                            }
                        });
                    });
                });
            })
            .catch(function () {});
    });

    // --- Mitra, panitia, dan logistik ---

    document.querySelectorAll('[data-check-list]').forEach(function (list) {
        var searchField = list.querySelector('[data-check-search]');
        var options = Array.from(list.querySelectorAll('.check-option'));

        function count() {
            var picked = options.filter(function (option) {
                return option.querySelector('input').checked;
            }).length;
            list.querySelector('[data-check-count]').textContent = '(' + picked + ' dipilih)';
        }

        if (!searchField) {
            return;
        }
        var search = searchField.querySelector('input');
        searchField.hidden = false;
        var box = list.querySelector('.check-options');

        // Yang sudah dipilih selalu tampil di atas; yang lain muncul setelah dua huruf diketik.
        function filter() {
            var term = search.value.trim().toLowerCase();
            var ready = term.length >= MIN_SEARCH_LENGTH;
            var picked = options.filter(function (option) {
                return option.querySelector('input').checked;
            });
            var found = options.filter(function (option) {
                return ready && !picked.includes(option) && option.textContent.toLowerCase().includes(term);
            });
            var shown = picked.concat(found.slice(0, simapelPicker.LIMIT));
            options.forEach(function (option) {
                option.hidden = !shown.includes(option);
            });
            box.prepend.apply(box, shown);
            box.hidden = shown.length === 0;
            list.querySelector('[data-check-status]').textContent = !ready ? 'Ketik minimal ' + MIN_SEARCH_LENGTH + ' huruf untuk mencari.'
                : found.length === 0 ? 'Tidak ada yang cocok.'
                    : found.length > simapelPicker.LIMIT ? simapelPicker.moreText(simapelPicker.LIMIT, found.length) : '';
        }

        search.addEventListener('input', filter);
        search.addEventListener('keydown', function (event) {
            if (event.key === 'Enter') {
                event.preventDefault();
            }
        });
        list.addEventListener('change', count);
        count();
        filter();
    });

    var mode = document.getElementById('delivery_mode');

    function updateMode() {
        document.getElementById('logistics').hidden = mode.value !== 'luring';
    }

    mode.addEventListener('change', updateMode);

    // Isian wajib di dalam rincian tertutup tidak dapat difokuskan browser.
    form.addEventListener('invalid', function (event) {
        for (var box = event.target.closest('details'); box; box = box.parentElement.closest('details')) {
            box.open = true;
        }
    }, true);

    [start, end].forEach(function (input) {
        input.addEventListener('change', function () {
            periodChanged();
            if (start.value) {
                calendar.moveTo(start.value);
            } else {
                calendar.draw();
            }
        });
    });
    place.addEventListener('input', loadOverlaps);
    overlaps.addEventListener('change', function (event) {
        // Hanya satu pelaksanaan tujuan; centang dilepas berarti dicatat terpisah.
        overlaps.querySelectorAll('input[name=placement]').forEach(function (choice) {
            choice.checked = choice === event.target && choice.checked;
        });
        updatePlacement();
    });

    checkOrder(start, end);
    updateYear();
    updatePlacement();
    updateMode();
    calendar.draw();
})();
