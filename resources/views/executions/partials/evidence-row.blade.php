{{-- Satu bukti. Tautannya hanya tampil bagi yang mengelola karena berkasnya dapat memuat data peserta. --}}
@use(App\Domain\Accountability\EvidenceRequirement)
@use(App\Domain\Accountability\EvidenceStatus)
@php
    ['evidence' => $evidence, 'step' => $step, 'canManage' => $canManage, 'canOpen' => $canOpen, 'detailUrl' => $detailUrl, 'trainingId' => $trainingId] = $row;
    $status = $evidence->toDomain()->status();
    $note = match (true) {
        $status === EvidenceStatus::NotApplicable => 'Alasan: '.$evidence->waiver_reason,
        $evidence->requirement === EvidenceRequirement::Optional => 'Opsional',
        $evidence->requirement === EvidenceRequirement::RequiredAfterFinish && $status === EvidenceStatus::Missing => 'Diisi setelah pelatihan selesai',
        default => $evidence->document_date?->translatedFormat('j F Y'),
    };
@endphp
<li>
    <div class="evidence-name">@if ($step)<span @class(['step-mark', 'done' => $status === EvidenceStatus::Available])>{{ $step }}</span>@endif<span>{{ $evidence->name }}@if ($note) <span class="muted">{{ $note }}</span>@endif</span></div>
    <x-status-badge :status="$status" />
    <div class="evidence-actions">
        @if ($evidence->url && $canOpen)
            <a href="{{ $evidence->url }}" target="_blank" rel="noopener noreferrer">Buka tautan<span class="sr-only"> {{ $evidence->name }} di tab baru</span></a>
        @elseif ($canManage && $status === EvidenceStatus::Missing)
            <a href="{{ $detailUrl(['panel' => 'ubah-bukti', 'bukti' => $evidence->id]) }}">Isi tautan<span class="sr-only"> {{ $evidence->name }}</span></a>
        @endif
        @if ($canManage)
            <details class="menu">
                <summary class="btn btn-outline btn-icon" aria-label="Aksi lain untuk {{ $evidence->name }}"><x-icon name="more-vert" /></summary>
                <div class="menu-panel">
                    <a class="account-link" href="{{ $detailUrl(['panel' => 'ubah-bukti', 'bukti' => $evidence->id]) }}">Ubah</a>
                    @if ($status === EvidenceStatus::NotApplicable)
                        <form method="POST" action="{{ route('evidences.restore', $evidence) }}">@csrf<input type="hidden" name="training_id" value="{{ $trainingId }}"><button type="submit" class="account-link">Berlakukan kembali</button></form>
                    @else
                        <a class="account-link" href="{{ $detailUrl(['panel' => 'tidak-berlaku', 'bukti' => $evidence->id]) }}">Tandai tidak berlaku</a>
                    @endif
                    @unless ($evidence->standard_evidence_id)
                        <a class="account-link" href="{{ $detailUrl(['panel' => 'hapus-bukti', 'bukti' => $evidence->id]) }}">Hapus</a>
                    @endunless
                </div>
            </details>
        @endif
    </div>
</li>
