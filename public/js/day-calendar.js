// SIMAPEL: kalender pemilih tanggal dengan jumlah pelaksanaan per hari. Dipakai formulir
// pelaksanaan dan tombol Pilih tanggal pada linimasa.
'use strict';

window.simapelCalendar = (function () {
    var DAY = 86400000;

    // Seluruh tanggal memakai UTC agar tidak bergeser oleh zona waktu.
    function parse(value) {
        return value ? new Date(value + 'T00:00:00Z') : null;
    }

    function iso(date) {
        return date.toISOString().slice(0, 10);
    }

    function show(date, options) {
        return new Intl.DateTimeFormat('id-ID', Object.assign({ timeZone: 'UTC' }, options)).format(date);
    }

    function shiftMonth(month, step) {
        var date = parse(month + '-01');
        date.setUTCMonth(date.getUTCMonth() + step);
        return iso(date).slice(0, 7);
    }

    function element(tag, className, text) {
        var node = document.createElement(tag);
        node.className = className;
        if (text !== undefined) {
            node.textContent = text;
        }
        return node;
    }

    function arrow(step, label, icon) {
        var button = element('button', 'btn btn-outline btn-icon');
        button.type = 'button';
        button.setAttribute('aria-label', label);
        button.dataset.step = step;
        var source = document.querySelector('.topbar .icon use').getAttribute('href').split('#')[0];
        var svg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
        var use = document.createElementNS('http://www.w3.org/2000/svg', 'use');
        svg.setAttribute('class', 'icon');
        svg.setAttribute('aria-hidden', 'true');
        use.setAttribute('href', source + '#' + icon);
        svg.append(use);
        button.append(svg);
        return button;
    }

    /**
     * options: day (tanggal awal), months (jumlah bulan yang tampil), first dan last (batas, opsional),
     * help, countOf(tanggal), isSelected(tanggal), isInRange(tanggal), onPick(tanggal),
     * serta summary() dan onDraw(bulan) yang opsional.
     */
    function create(container, options) {
        var focusDay = clamp(options.day);
        var shownMonth = focusDay.slice(0, 7);

        function clamp(value) {
            if (options.first && value < options.first) {
                return options.first;
            }
            return options.last && value > options.last ? options.last : value;
        }

        function lastMonth() {
            return shiftMonth(shownMonth, options.months - 1);
        }

        function dayButton(value) {
            var count = options.countOf(value);
            var selected = options.isSelected(value);
            var button = element('button', 'calendar-day', String(Number(value.slice(8))));
            button.type = 'button';
            button.dataset.day = value;
            button.tabIndex = value === focusDay ? 0 : -1;
            button.setAttribute('aria-pressed', String(selected));
            button.setAttribute('aria-label', show(parse(value), { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' }) + (count ? ', ' + count + ' pelaksanaan terjadwal' : ''));
            button.classList.toggle('in-range', !selected && options.isInRange(value));
            button.append(element('span', 'calendar-count', count ? String(count) : '\u00a0'));
            return button;
        }

        function monthGrid(month) {
            var box = element('div', 'calendar-month');
            var head = element('div', 'calendar-head');
            var grid = element('div', 'calendar-grid');
            var first = parse(month + '-01');

            head.append(element('div', 'calendar-title', show(first, { month: 'long', year: 'numeric' })));
            if (month === shownMonth) {
                var previous = arrow(-1, 'Bulan sebelumnya', 'chevron-left');
                previous.disabled = Boolean(options.first) && month <= options.first.slice(0, 7);
                head.prepend(previous);
            }
            if (month === lastMonth()) {
                var next = arrow(1, 'Bulan berikutnya', 'chevron-right');
                next.disabled = Boolean(options.last) && month >= options.last.slice(0, 7);
                head.append(next);
            }
            ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'].forEach(function (name) {
                var cell = element('span', 'calendar-weekday', name);
                cell.setAttribute('aria-hidden', 'true');
                grid.append(cell);
            });
            for (var blank = 0; blank < first.getUTCDay(); blank++) {
                grid.append(element('span', ''));
            }
            for (var day = first; iso(day).slice(0, 7) === month; day = new Date(day.getTime() + DAY)) {
                grid.append(dayButton(iso(day)));
            }
            box.append(head, grid);
            return box;
        }

        function draw() {
            var months = element('div', 'calendar-months');
            var parts = [months, element('p', 'help', options.help)];

            if (focusDay.slice(0, 7) < shownMonth || focusDay.slice(0, 7) > lastMonth()) {
                focusDay = shownMonth + '-01';
            }
            for (var index = 0; index < options.months; index++) {
                months.append(monthGrid(shiftMonth(shownMonth, index)));
            }
            if (options.summary) {
                var status = element('p', 'calendar-summary', options.summary());
                status.setAttribute('role', 'status');
                parts.unshift(status);
            }
            container.replaceChildren.apply(container, parts);
            container.hidden = false;
            if (options.onDraw) {
                options.onDraw(shownMonth);
            }
        }

        function focusOn(value) {
            focusDay = clamp(value);
            if (focusDay.slice(0, 7) < shownMonth) {
                shownMonth = focusDay.slice(0, 7);
            } else if (focusDay.slice(0, 7) > lastMonth()) {
                shownMonth = shiftMonth(focusDay.slice(0, 7), 1 - options.months);
            }
            draw();
            container.querySelector('[data-day="' + focusDay + '"]').focus();
        }

        container.addEventListener('click', function (event) {
            var button = event.target.closest('button');
            if (!button) {
                return;
            }
            if (button.dataset.step) {
                shownMonth = shiftMonth(shownMonth, Number(button.dataset.step));
                draw();
                var same = container.querySelector('[data-step="' + button.dataset.step + '"]');
                (same.disabled ? container.querySelector('[data-day][tabindex="0"]') : same).focus();
                return;
            }
            options.onPick(button.dataset.day);
        });

        container.addEventListener('keydown', function (event) {
            var step = { ArrowLeft: -1, ArrowRight: 1, ArrowUp: -7, ArrowDown: 7 }[event.key];
            if (step && event.target.dataset.day) {
                event.preventDefault();
                focusOn(iso(new Date(parse(event.target.dataset.day).getTime() + step * DAY)));
            }
        });

        return {
            draw: draw,
            focusOn: focusOn,
            // Setelah angka baru tiba: gambar ulang tanpa memindahkan fokus dari tanggal yang sedang dipilih.
            refresh: function () {
                var hadFocus = container.contains(document.activeElement) && document.activeElement.dataset.day;
                draw();
                if (hadFocus) {
                    focusOn(focusDay);
                }
            },
            moveTo: function (value) {
                focusDay = clamp(value);
                shownMonth = focusDay.slice(0, 7);
                draw();
            },
            shownMonth: function () {
                return shownMonth;
            },
        };
    }

    return { parse: parse, iso: iso, show: show, create: create };
})();
