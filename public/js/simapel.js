// SIMAPEL: perilaku antarmuka global, tanpa dependensi dan sesuai CSP 'self'.
'use strict';

// Isi tombol sebelum diganti "Memproses…", agar ikonnya ikut dipulihkan.
var originalContent = new Map();

// data-confirm="..." meminta konfirmasi; pengiriman ganda dicegah.
document.addEventListener('submit', function (event) {
    var form = event.target;
    var button = event.submitter;

    if (button && button.dataset.confirm && !window.confirm(button.dataset.confirm)) {
        event.preventDefault();
        return;
    }

    if (form.dataset.submitting === 'true') {
        event.preventDefault();
        return;
    }

    form.dataset.submitting = 'true';

    if (button) {
        originalContent.set(button, Array.from(button.childNodes));
        button.setAttribute('aria-busy', 'true');
        button.replaceChildren('Memproses…');
    }
});

// Pulihkan tombol bila halaman kembali dari bfcache (tombol Kembali browser).
window.addEventListener('pageshow', function () {
    document.querySelectorAll('form[data-submitting]').forEach(function (form) {
        delete form.dataset.submitting;
    });

    originalContent.forEach(function (nodes, button) {
        button.replaceChildren.apply(button, nodes);
        button.removeAttribute('aria-busy');
    });
    originalContent.clear();
});

// Klik di luar dialog menutupnya. Tekanan harus dimulai di luar juga, agar memblok teks
// isian sampai melewati tepi dialog tidak ikut menutupnya.
function closeOnOutsideClick(dialog, close) {
    var startedOutside = false;

    function isOutside(event) {
        var box = dialog.getBoundingClientRect();
        return event.target === dialog
            && (event.clientX < box.left || event.clientX > box.right || event.clientY < box.top || event.clientY > box.bottom);
    }

    dialog.addEventListener('pointerdown', function (event) { startedOutside = isOutside(event); });
    dialog.addEventListener('click', function (event) {
        if (startedOutside && isOutside(event)) {
            close();
        }
    });
}

function formValues(dialog) {
    return Array.from(dialog.querySelectorAll('form'), function (form) {
        return new URLSearchParams(new FormData(form)).toString();
    }).join('|');
}

// Panel samping dirender terbuka oleh server; di sini dijadikan modal.
// Escape dan klik di luar membuka alamat data-close-url, sama seperti tombol Batal.
// Keduanya mudah terjadi tanpa sengaja, jadi isian yang belum disimpan ditanyakan dulu.
document.querySelectorAll('dialog[data-close-url]').forEach(function (dialog) {
    dialog.removeAttribute('open');
    dialog.showModal();

    var savedValues = formValues(dialog);

    function leave() {
        // Setelah penyimpanan ditolak, isian yang tampil juga belum tersimpan.
        var isUnsaved = formValues(dialog) !== savedValues || dialog.querySelector('[aria-invalid="true"]') !== null;

        if (!isUnsaved || window.confirm('Isian belum disimpan. Tutup tanpa menyimpan?')) {
            window.location.assign(dialog.dataset.closeUrl);
        }
    }

    dialog.addEventListener('cancel', function (event) {
        event.preventDefault();
        leave();
    });
    closeOnOutsideClick(dialog, leave);
});

// Panel Perlu tindakan. Escape dan pengembalian fokus ditangani browser.
document.querySelectorAll('[data-open-dialog]').forEach(function (button) {
    button.addEventListener('click', function () {
        var dialog = document.getElementById(button.dataset.openDialog);
        dialog.showModal();
        loadContent(dialog.querySelector('[data-source]'));
    });
});

// Mengisi panel dari server setiap kali dibuka, agar daftarnya mengikuti data terbaru.
function loadContent(container) {
    container.textContent = 'Memuat daftar tindakan…';
    fetch(container.dataset.source, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
        .then(function (response) {
            if (!response.ok || response.redirected) {
                throw new Error('Status ' + response.status);
            }
            return response.text();
        })
        .then(function (html) { container.innerHTML = html; })
        .catch(function () { container.textContent = 'Daftar tindakan tidak dapat dimuat. Muat ulang halaman, lalu coba lagi.'; });
}

document.querySelectorAll('[data-close-dialog]').forEach(function (button) {
    var dialog = button.closest('dialog');

    button.addEventListener('click', function () { dialog.close(); });
    closeOnOutsideClick(dialog, function () { dialog.close(); });
});

// data-digits="id-catatan": isian hanya menerima angka. Server tetap memeriksa ulang.
document.querySelectorAll('[data-digits]').forEach(function (input) {
    var note = document.getElementById(input.dataset.digits);
    var maxLength = input.maxLength;

    // Batas bawaan memotong tempelan sebelum spasinya dibuang, mis. "19850101 201001 1 001".
    input.removeAttribute('maxlength');
    input.addEventListener('input', function () {
        var typed = input.value;
        var digits = typed.replace(/[^0-9]/g, '');
        var caret = typed.slice(0, input.selectionStart).replace(/[^0-9]/g, '').length;
        var isOnlySpacing = /^[0-9\s.-]*$/.test(typed);

        note.textContent = isOnlySpacing ? '' : 'NIP hanya menerima angka.';

        if (digits.length > maxLength) {
            note.textContent = 'NIP maksimal ' + maxLength + ' digit. Kelebihannya tidak dimasukkan.';
            digits = digits.slice(0, maxLength);
        }
        if (digits !== typed) {
            input.value = digits;
            input.setSelectionRange(caret, caret);
        }
    });
});

// Baris linimasa dapat dilipat per lokasi.
document.querySelectorAll('[data-collapse]').forEach(function (button) {
    button.hidden = false;
    button.addEventListener('click', function () {
        var expanded = button.getAttribute('aria-expanded') === 'true';
        button.setAttribute('aria-expanded', String(!expanded));
        document.getElementById(button.dataset.collapse).hidden = expanded;
    });
});

document.querySelectorAll('.password-toggle').forEach(function (button) {
    var input = document.getElementById(button.getAttribute('aria-controls'));
    var icons = button.querySelectorAll('.icon');

    function setVisible(show) {
        input.type = show ? 'text' : 'password';
        button.setAttribute('aria-label', show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
        icons[0].toggleAttribute('hidden', show);
        icons[1].toggleAttribute('hidden', !show);
    }

    button.hidden = false;
    button.addEventListener('click', function () {
        setVisible(input.type === 'password');
    });
    // Dikirim sebagai teks biasa, isian dapat tersimpan di riwayat isian browser.
    input.form.addEventListener('submit', function () {
        setVisible(false);
    });
});

var menus = document.querySelectorAll('.menu');
var sidebar = document.getElementById('menu-navigasi');
var menuToggle = document.querySelector('.menu-toggle');

function setMenu(open) {
    sidebar.classList.toggle('open', open);
    menuToggle.setAttribute('aria-expanded', String(open));
    // Konten di belakang menu tidak boleh menerima fokus.
    document.querySelectorAll('.topbar, .content').forEach(function (element) {
        element.inert = open;
    });
    (open ? sidebar.querySelector('.menu-close') : menuToggle).focus();
}

if (sidebar && menuToggle) {
    menuToggle.addEventListener('click', function () { setMenu(true); });
    sidebar.querySelector('.menu-close').addEventListener('click', function () { setMenu(false); });

    document.addEventListener('click', function (event) {
        menus.forEach(function (menu) {
            if (!menu.contains(event.target)) {
                menu.open = false;
            }
        });
        if (sidebar.classList.contains('open') && !sidebar.contains(event.target) && !menuToggle.contains(event.target)) {
            setMenu(false);
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key !== 'Escape') {
            return;
        }
        menus.forEach(function (menu) {
            if (menu.open) {
                menu.open = false;
                menu.querySelector('summary').focus();
            }
        });
        if (sidebar.classList.contains('open')) {
            setMenu(false);
        }
    });

    // Layar yang melebar menampilkan navigasi tetap; lepaskan keadaan modal.
    window.matchMedia('(min-width: 901px)').addEventListener('change', function (event) {
        if (event.matches && sidebar.classList.contains('open')) {
            setMenu(false);
        }
    });
}
