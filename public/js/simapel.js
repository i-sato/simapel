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

// Panel samping dirender terbuka oleh server; di sini dijadikan modal.
// Escape membuka alamat data-close-url, sama seperti tombol Batal.
document.querySelectorAll('dialog[data-close-url]').forEach(function (dialog) {
    dialog.removeAttribute('open');
    dialog.showModal();
    dialog.addEventListener('cancel', function (event) {
        event.preventDefault();
        window.location.assign(dialog.dataset.closeUrl);
    });
});

document.querySelectorAll('.password-toggle').forEach(function (button) {
    var input = document.getElementById(button.getAttribute('aria-controls'));
    var icons = button.querySelectorAll('.icon');

    button.hidden = false;
    button.addEventListener('click', function () {
        var show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        button.setAttribute('aria-label', show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
        icons[0].toggleAttribute('hidden', show);
        icons[1].toggleAttribute('hidden', !show);
    });
});

var menus = document.querySelectorAll('.topbar .menu');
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
