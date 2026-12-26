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
    dialog.addEventListener('click', function (event) {
        // Klik pada latar mengenai elemen dialog, bukan isinya.
        if (event.target === dialog && event.clientX < dialog.getBoundingClientRect().left) {
            dialog.close();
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

    button.hidden = false;
    button.addEventListener('click', function () {
        var show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        button.setAttribute('aria-label', show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
        icons[0].toggleAttribute('hidden', show);
        icons[1].toggleAttribute('hidden', !show);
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
