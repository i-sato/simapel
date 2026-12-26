{{-- Realisasi diisi manual (B13), jadi tanggal datanya selalu disebut. --}}
@use(App\View\NumberText)
<section class="card" aria-labelledby="capaian-heading">
    <h2 id="capaian-heading">Capaian PK {{ $year->year }}</h2>
    @if ($indicators->isEmpty())
        <p><strong>Target PK {{ $year->year }} belum diisi</strong></p>
        @if ($canManage)
            <div class="empty">
                <p class="muted">Isi target tahunan tiap indikator agar capaiannya dapat dihitung.</p>
                <a class="btn" href="{{ route('performance-indicators.index', ['tambah' => 1]) }}">Isi target PK</a>
            </div>
        @endif
    @else
        <ul class="indicator-list">
            @foreach ($indicators as $indicator)
                @php($achievement = $indicator->toDomain()->achievement())
                <li>
                    <p><strong>{{ $indicator->name }}</strong> <span class="muted">{{ $indicator->academy?->code ?? 'Semua akademi' }}</span></p>
                    <p>{{ NumberText::inUnit($indicator->realization, $indicator->unit) }} dari target {{ NumberText::inUnit($indicator->target, $indicator->unit) }}</p>
                    @if ($achievement !== null)<progress class="progress" max="100" value="{{ min(100, $achievement) }}" aria-hidden="true"></progress>@endif
                    <p class="muted">Capaian: {{ NumberText::percent($achievement) }}{{ $indicator->data_date ? '. Data per '.$indicator->data_date->translatedFormat('j F Y') : '' }}</p>
                </li>
            @endforeach
        </ul>
        <a class="block-link" href="{{ route('performance-indicators.index') }}">Buka Target PK</a>
    @endif
</section>
