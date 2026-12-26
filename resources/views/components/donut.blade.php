{{-- Diagram donat. `parts` berupa nada warna => jumlah; keterangannya ditulis pemanggil di dekatnya. --}}
@props(['parts', 'value', 'unit' => null])
@php
    $parts = array_filter($parts);
    $total = array_sum($parts);
    $gap = count($parts) > 1 ? 0.8 : 0;
    $offset = 0;
@endphp
<div class="donut">
    <svg viewBox="0 0 120 120" aria-hidden="true" focusable="false">
        @foreach ($parts as $tone => $count)
            @php($length = $count / $total * 100)
            <circle class="tone-{{ $tone }}" cx="60" cy="60" r="46" pathLength="100" stroke-dasharray="{{ max(0.5, $length - $gap) }} 100" stroke-dashoffset="{{ -$offset }}" transform="rotate(-90 60 60)" />
            @php($offset += $length)
        @endforeach
    </svg>
    <div class="donut-value"><strong>{{ $value }}</strong>@if ($unit)<span>{{ $unit }}</span>@endif</div>
</div>
