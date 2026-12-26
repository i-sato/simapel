// SIMAPEL: linimasa pada dasbor dan kalender. Tombol geser mengganti bagian jadwal tanpa memuat
// ulang halaman. Tanpa skrip ini tombolnya tetap berupa tautan biasa.
'use strict';

(function () {
    var DATE = /\d{4}-\d{2}-\d{2}/;
    var DAYS_PER_WEEK = 7;
    var target = null;
    var isLoading = false;
    var isLeaving = false;
    var status = document.createElement('p');

    status.className = 'sr-only';
    status.setAttribute('role', 'status');
    document.querySelector('main').append(status);

    function showCollapseButtons() {
        document.querySelectorAll('[data-collapse]').forEach(function (button) {
            button.hidden = false;
        });
    }

    // Alamat tautan sudah bergeser satu langkah; klik berikutnya melanjutkan dari tujuan terakhir.
    function addressAfter(link) {
        if (target === null) {
            return link.href;
        }
        var date = new Date(target.match(DATE)[0] + 'T00:00:00Z');
        date.setUTCDate(date.getUTCDate() + Number(link.dataset.shiftWeeks) * DAYS_PER_WEEK);
        return target.replace(DATE, date.toISOString().slice(0, 10));
    }

    function parts(root) {
        return Array.from(root.querySelectorAll('[data-range-part]'));
    }

    function setBusy(busy) {
        parts(document).forEach(function (part) {
            part.setAttribute('aria-busy', String(busy));
        });
    }

    function swap(html) {
        var next = new DOMParser().parseFromString(html, 'text/html');
        var focused = document.activeElement.closest('[data-shift-weeks]');
        var fresh = parts(next);

        if (fresh.length === 0) {
            throw new Error('Bagian jadwal tidak ditemukan.');
        }
        parts(document).forEach(function (part) {
            part.replaceWith(fresh.find(function (candidate) {
                return candidate.dataset.rangePart === part.dataset.rangePart;
            }));
        });
        showCollapseButtons();
        if (focused) {
            document.querySelector('[data-shift-weeks="' + focused.dataset.shiftWeeks + '"]').focus({ preventScroll: true });
        }
        status.textContent = document.querySelector('[data-range-title]').textContent.trim();
    }

    // Paling banyak satu permintaan berjalan. Klik yang datang selagi menunggu digabung ke tujuan terakhir.
    function load() {
        var address = target;
        isLoading = true;
        setBusy(true);

        fetch(address, { headers: { Accept: 'text/html' } })
            .then(function (response) {
                if (!response.ok || response.redirected) {
                    throw new Error('Status ' + response.status);
                }
                return response.text();
            })
            .then(function (html) {
                swap(html);
                window.history.replaceState(null, '', address);
                if (address !== target) {
                    load();
                    return;
                }
                target = null;
                isLoading = false;
            })
            .catch(function () {
                // Sesi berakhir atau jaringan terputus: biarkan browser membuka alamatnya sendiri.
                // Permintaan juga gagal saat pengguna pindah halaman; tujuan itu tidak boleh ditimpa.
                if (!isLeaving) {
                    window.location.assign(target);
                }
            });
    }

    document.addEventListener('click', function (event) {
        var collapse = event.target.closest('[data-collapse]');
        var link = event.target.closest('[data-shift-weeks]');

        if (collapse) {
            var expanded = collapse.getAttribute('aria-expanded') === 'true';
            collapse.setAttribute('aria-expanded', String(!expanded));
            document.getElementById(collapse.dataset.collapse).hidden = expanded;
        }
        if (!link || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) {
            return;
        }
        event.preventDefault();
        target = addressAfter(link);
        if (!isLoading) {
            load();
        }
    });

    window.addEventListener('beforeunload', function () { isLeaving = true; });
    window.addEventListener('pageshow', function () {
        isLeaving = false;
        isLoading = false;
        target = null;
    });

    showCollapseButtons();
})();
