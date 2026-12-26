{{-- Tombol Pilih tanggal pada linimasa. `url` memuat tanggal acuan yang diganti timeline.js dengan tanggal pilihan.
    Tersembunyi sampai skripnya siap; tombol geser tetap dapat dipakai tanpa skrip. --}}
@props(['window', 'year', 'counts', 'url'])
@php($bounds = \App\View\ScheduleCounts::yearOf($year))
<details class="menu date-jump" hidden data-date-jump="{{ $url }}" data-anchor="{{ $window->anchor->format('Y-m-d') }}"
    data-range-start="{{ $window->range->start->format('Y-m-d') }}" data-range-end="{{ $window->range->end->format('Y-m-d') }}"
    data-first="{{ $bounds->start->format('Y-m-d') }}" data-last="{{ $bounds->end->format('Y-m-d') }}"
    data-counts="{{ json_encode((object) $counts) }}"
    data-help="Angka pada tanggal menunjukkan jumlah pelaksanaan {{ $year->label() }} yang terjadwal, sesuai penyaring.">
    <summary><x-icon name="calendar-month" />Pilih tanggal</summary>
    <div class="menu-panel" role="group" aria-label="Pilih tanggal"></div>
</details>
