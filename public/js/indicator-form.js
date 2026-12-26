// SIMAPEL: panel indikator PK. Pembanding dan capaian mengikuti isian; server menghitung ulang.
'use strict';

(function () {
    var form = document.getElementById('indicator-form');

    if (!form) {
        return;
    }

    var comparisons = JSON.parse(form.dataset.comparisons);
    var format = new Intl.NumberFormat('id-ID', { maximumFractionDigits: 1 });

    function refresh() {
        var target = form.elements.target.value;
        var realization = form.elements.realization.value;
        var isPercent = form.elements.unit.value === 'persen';
        var canCount = target !== '' && realization !== '' && Number(target) > 0;

        [form.elements.target, form.elements.realization].forEach(function (input) {
            input.step = isPercent ? '0.01' : '1';
            input.toggleAttribute('max', isPercent);
            if (isPercent) {
                input.max = '100';
            }
        });
        document.getElementById('comparison').textContent = comparisons[form.elements.academy_id.value][form.elements.unit.value];
        document.getElementById('achievement').textContent = canCount ? format.format(Number(realization) / Number(target) * 100) + '%' : 'Belum dapat dihitung';
        form.elements.data_date.required = realization !== '';
    }

    form.addEventListener('input', refresh);
    refresh();
}());
