{{-- Bukti yang belum lengkap menjelang dan setelah tutup buku (B24, B25). --}}
@php
    $daysLeft = (int) today()->diffInDays($closingDate);
    $deadline = $closingDate->translatedFormat('j F Y');
    $visible = 3;
@endphp
<section class="card closing" aria-labelledby="tutup-buku-heading">
    <div class="closing-head">
        <x-icon name="warning" />
        <div>
            <h2 id="tutup-buku-heading">Bukti {{ $incomplete->count() }} pelatihan belum lengkap</h2>
            <p>
                @if ($daysLeft < 0) Batas tutup buku {{ $deadline }} sudah lewat. Bukti masih dapat dilengkapi.
                @elseif ($daysLeft === 0) Lengkapi paling lambat hari ini, {{ $deadline }}.
                @else Lengkapi paling lambat {{ $deadline }}, {{ $daysLeft }} hari lagi.
                @endif
            </p>
        </div>
    </div>
    <ul class="action-list">
        @each('dashboard.partials.closing-item', $incomplete->take($visible), 'training')
    </ul>
    @if ($incomplete->count() > $visible)
        <details class="closing-more">
            <summary>Tampilkan {{ $incomplete->count() - $visible }} pelatihan lainnya</summary>
            <ul class="action-list">
                @each('dashboard.partials.closing-item', $incomplete->skip($visible), 'training')
            </ul>
        </details>
    @endif
</section>
