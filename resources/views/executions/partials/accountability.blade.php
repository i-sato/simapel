{{-- Bukti pertanggungjawaban pelatihan yang dipilih. SPF dan silabus punya isian sendiri. --}}
@use(App\Domain\Accountability\ParticipantLetters)
@php
    $completeness = $selected->completeness();
    $own = $selected->evidences->map(fn ($evidence) => $evidence->toDomain())->all();
    $steps = array_map(fn ($evidence) => $evidence->id, ParticipantLetters::steps($own));
    $sequenceNotice = ParticipantLetters::notice($own);
    $isShared = $execution->trainings->count() > 1;
@endphp
<section class="card" aria-labelledby="bukti-heading">
    <div class="section-head"><h2 id="bukti-heading">Pertanggungjawaban</h2><span class="badge primary">{{ $selected->title() }}</span></div>
    @if ($selected->cancelled_at)
        <p class="muted">Pelatihan ini dibatalkan, jadi kelengkapannya tidak dihitung.</p>
    @else
        <p>{{ $completeness->label() }}.@unless ($completeness->isComplete()) Belum ada: {{ implode(', ', $completeness->missing) }}.@endunless</p>
        <progress class="progress" value="{{ $completeness->done() }}" max="{{ $completeness->total }}" aria-label="Kelengkapan bukti">{{ $completeness->label() }}</progress>
    @endif

    {{-- Pembagian menurut cakupan hanya berarti bila pelatihannya lebih dari satu (B83). --}}
    @if ($isShared)
        <h3>Berlaku untuk semua pelatihan di pelaksanaan ini</h3>
    @elseif ($sequenceNotice)
        <div class="notice info"><x-icon name="info" />{{ $sequenceNotice }}</div>
    @endif
    <ul class="evidence-list">
        @forelse ($execution->letters as $letter)
            <li>
                <div class="evidence-name"><span>SPF <span class="muted">Penerima: {{ $letter->partner->name }}@if ($letter->creator) · Pembuat: {{ $letter->creator->name }}@endif</span></span></div>
                <x-status-badge :status="$letter->status" />
                <div class="evidence-actions">
                    @if ($letter->url)<a href="{{ $letter->url }}" target="_blank" rel="noopener noreferrer">Buka tautan<span class="sr-only"> SPF {{ $letter->partner->name }} di tab baru</span></a>@endif
                    @if ($canManage)<a href="{{ $detailUrl(['spf' => $letter->id]) }}">Perbarui SPF<span class="sr-only"> {{ $letter->partner->name }}</span></a>@endif
                </div>
            </li>
        @empty
            <li><div class="evidence-name"><span>SPF <span class="muted">Tidak dihitung karena mitra belum dipilih. Pilih mitranya di formulir bila surat diperlukan.</span></span></div></li>
        @endforelse
        @each('executions.partials.evidence-row', $execution->evidences->map(fn ($evidence) => ['evidence' => $evidence, 'step' => null, 'canManage' => $canManage, 'canOpen' => $canOpenDocuments, 'detailUrl' => $detailUrl, 'trainingId' => $selected->id]), 'row')
    @if ($isShared)
        </ul>
        <h3>Khusus pelatihan ini</h3>
        @if ($sequenceNotice)<div class="notice info"><x-icon name="info" />{{ $sequenceNotice }}</div>@endif
        <ul class="evidence-list">
    @endif
        <li>
            <div class="evidence-name">Silabus</div>
            <span @class(['badge', 'success' => $selected->syllabus_url, 'warning' => ! $selected->syllabus_url])>{{ $selected->syllabus_url ? 'Ada' : 'Belum ada' }}</span>
            <div class="evidence-actions">
                @if ($selected->syllabus_url)<a href="{{ $selected->syllabus_url }}" target="_blank" rel="noopener noreferrer">Buka tautan<span class="sr-only"> silabus di tab baru</span></a>@endif
                @if ($canManage)<a href="{{ $detailUrl(['panel' => 'silabus']) }}">{{ $selected->syllabus_url ? 'Ubah' : 'Isi tautan' }}<span class="sr-only"> silabus</span></a>@endif
            </div>
        </li>
        @each('executions.partials.evidence-row', $selected->evidences->map(fn ($evidence) => ['evidence' => $evidence, 'step' => array_search($evidence->id, $steps, true) ?: null, 'canManage' => $canManage, 'canOpen' => $canOpenDocuments, 'detailUrl' => $detailUrl, 'trainingId' => $selected->id]), 'row')
    </ul>
    @if ($canManage)
        <a class="btn btn-outline" href="{{ $detailUrl(['panel' => 'tambah-bukti']) }}"><x-icon name="add" />Tambah bukti</a>
    @endif
</section>
