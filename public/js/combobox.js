// SIMAPEL: mengubah <select data-pick> menjadi isian dengan pencarian. Nilai yang dikirim
// tetap milik <select>, sehingga teks yang tidak dipilih dari daftar tidak pernah tersimpan.
// Tanpa skrip ini pilihan tetap dapat dipakai sebagai dropdown biasa.
'use strict';

var simapelPicker = (function () {
    var LIMIT = 20;
    var MESSAGE = 'Pilih dari daftar.';

    function create(tag, className, attributes) {
        var node = document.createElement(tag);
        node.className = className;
        Object.keys(attributes || {}).forEach(function (name) {
            node.setAttribute(name, attributes[name]);
        });
        return node;
    }

    function moreText(shown, total) {
        return 'Menampilkan ' + shown + ' dari ' + total + '. Ketik lebih lengkap untuk mempersempit.';
    }

    function enhance(select) {
        var id = select.id;
        var required = select.required;
        var active = -1;
        var matches = [];
        var box = create('div', 'combo');
        var input = create('input', '', {
            id: id, type: 'text', role: 'combobox', autocomplete: 'off', placeholder: select.dataset.pick,
            'aria-autocomplete': 'list', 'aria-expanded': 'false', 'aria-controls': id + '-list',
        });
        var panel = create('div', 'combo-panel', { hidden: '' });
        var list = create('ul', '', { id: id + '-list', role: 'listbox', 'aria-label': select.closest('.field').querySelector('label').textContent });
        var status = create('p', 'help', { role: 'status' });
        var error = create('p', 'field-error', { id: id + '-pick-error' });

        select.id = id + '-value';
        select.required = false;
        select.hidden = true;
        input.required = required;
        ['aria-invalid', 'aria-describedby'].forEach(function (name) {
            if (select.hasAttribute(name)) {
                input.setAttribute(name, select.getAttribute(name));
            }
        });
        input.setAttribute('aria-describedby', ((input.getAttribute('aria-describedby') || '') + ' ' + error.id).trim());
        select.before(box);
        panel.append(list, status);
        box.append(input, panel);
        select.after(error);

        function chosen() {
            return select.value === '' ? '' : select.selectedOptions[0].textContent.trim();
        }

        function validate() {
            input.setCustomValidity(select.value === '' && (required || input.value.trim() !== '') ? MESSAGE : '');
        }

        function close() {
            panel.hidden = true;
            active = -1;
            input.setAttribute('aria-expanded', 'false');
            input.removeAttribute('aria-activedescendant');
        }

        function open() {
            var term = select.value === '' ? input.value.trim().toLowerCase() : '';
            var found = Array.from(select.options).filter(function (option) {
                return option.value !== '' && option.textContent.toLowerCase().includes(term);
            });
            matches = found.slice(0, LIMIT);
            active = -1;
            input.removeAttribute('aria-activedescendant');
            list.replaceChildren.apply(list, matches.map(function (option, index) {
                var item = create('li', 'combo-option', { id: id + '-option-' + index, role: 'option', 'aria-selected': String(option.selected) });
                item.textContent = option.textContent.trim();
                return item;
            }));
            list.hidden = matches.length === 0;
            status.textContent = found.length === 0 ? 'Tidak ada yang cocok.' : found.length > LIMIT ? moreText(LIMIT, found.length) : '';
            panel.hidden = false;
            input.setAttribute('aria-expanded', 'true');
        }

        function highlight(step) {
            if (matches.length === 0) {
                return;
            }
            if (active >= 0) {
                list.children[active].classList.remove('active');
            }
            active = active < 0 && step < 0 ? matches.length - 1 : (active + step + matches.length) % matches.length;
            list.children[active].classList.add('active');
            list.children[active].scrollIntoView({ block: 'nearest' });
            input.setAttribute('aria-activedescendant', list.children[active].id);
        }

        function set(value) {
            if (select.value !== value) {
                select.value = value;
                select.dispatchEvent(new Event('change', { bubbles: true }));
            }
            validate();
        }

        function pick(index) {
            var option = matches[index];
            input.value = option.textContent.trim();
            error.textContent = '';
            set(option.value);
            close();
        }

        input.addEventListener('input', function () {
            error.textContent = '';
            set('');
            open();
        });
        input.addEventListener('click', open);
        input.addEventListener('keydown', function (event) {
            if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
                event.preventDefault();
                if (panel.hidden) {
                    open();
                }
                highlight(event.key === 'ArrowDown' ? 1 : -1);
            } else if (event.key === 'Enter' && !panel.hidden) {
                event.preventDefault();
                if (active >= 0) {
                    pick(active);
                }
            } else if (event.key === 'Escape' && !panel.hidden) {
                event.stopPropagation();
                close();
            }
        });
        input.addEventListener('blur', function () {
            close();
            error.textContent = select.value === '' && input.value.trim() !== '' ? MESSAGE : '';
        });
        // Fokus tetap di isian saat pilihan ditekan, supaya daftarnya tidak lebih dulu tertutup.
        panel.addEventListener('mousedown', function (event) {
            event.preventDefault();
        });
        list.addEventListener('click', function (event) {
            var item = event.target.closest('[role=option]');
            if (item) {
                pick(Array.from(list.children).indexOf(item));
            }
        });

        input.value = chosen();
        validate();
    }

    return {
        LIMIT: LIMIT,
        moreText: moreText,
        enhance: function (root) {
            root.querySelectorAll('select[data-pick]:not([hidden])').forEach(enhance);
        },
    };
})();

simapelPicker.enhance(document);
