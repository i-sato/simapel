{{-- Daftar pertanggungjawaban satu pelatihan. Alamat tautan bukti tidak ditampilkan di sini (B56). --}}
@use(App\Domain\Accountability\EvidenceRequirement)
@use(App\Domain\Accountability\EvidenceStatus)
@use(App\Domain\Execution\LetterStatus)
@use(App\Domain\Execution\TrainingStatus)
@use(App\View\PeriodText)
@php
    $closeUrl = $dashboardUrl();
    $isFinished = $opened->status() === TrainingStatus::Finished;
    $detailUrl = fn (array $query = []) => route('executions.show', [$opened->execution_id, 'pelatihan' => $opened->id, ...$query]);
    $letters = $opened->execution->letters;
    $evidenceItem = fn ($evidence) => [
        'name' => $evidence->name.($evidence->requirement === EvidenceRequirement::Optional ? ' (opsional)' : ''),
        'status' => $evidence->toDomain()->status(),
        'later' => $evidence->requirement === EvidenceRequirement::RequiredAfterFinish && ! $isFinished,
        'url' => $detailUrl(['panel' => 'ubah-bukti', 'bukti' => $evidence->id]),
        'action' => 'Isi tautan',
    ];
    $items = [
        ...$letters->map(fn ($letter) => ['name' => $letters->count() === 1 ? 'SPF' : 'SPF '.$letter->partner->name, 'status' => $letter->status, 'later' => false, 'url' => $detailUrl(['spf' => $letter->id]), 'action' => 'Perbarui SPF']),
        ...$opened->execution->evidences->map($evidenceItem),
        ['name' => 'Silabus', 'status' => $opened->syllabus_url ? EvidenceStatus::Available : EvidenceStatus::Missing, 'later' => false, 'url' => $detailUrl(['panel' => 'silabus']), 'action' => 'Isi tautan'],
        ...$opened->evidences->map($evidenceItem),
    ];
@endphp
<dialog class="drawer drawer-actions-list" open data-close-url="{{ $closeUrl }}" aria-labelledby="pertanggungjawaban-heading">
    <div class="drawer-head">
        <div>
            <p class="muted">Daftar pertanggungjawaban</p>
            <h2 id="pertanggungjawaban-heading">{{ $opened->title() }}</h2>
            <p class="muted">{{ $opened->execution->location }} · {{ PeriodText::of($opened->dates()) }}</p>
        </div>
        <a class="btn btn-outline btn-icon" href="{{ $closeUrl }}" aria-label="Tutup"><x-icon name="close" /></a>
    </div>
    <p><strong>{{ $opened->cancelled_at ? 'Pelatihan dibatalkan, tidak dihitung' : $opened->completeness()->label() }}</strong></p>
    <ol class="check-items">
        @foreach ($items as $item)
            <li>
                <span>{{ $loop->iteration }}. {{ $item['name'] }}</span>
                @if ($item['later'] && $item['status'] === EvidenceStatus::Missing)
                    <span class="badge">Diisi setelah selesai</span>
                @else
                    <x-status-badge :status="$item['status']" />
                    @if ($canManage && ! in_array($item['status'], [EvidenceStatus::Available, EvidenceStatus::NotApplicable, LetterStatus::Sent, LetterStatus::NotRequired], true))
                        <a href="{{ $item['url'] }}">{{ $item['action'] }}<span class="sr-only"> {{ $item['name'] }}</span></a>
                    @endif
                @endif
            </li>
        @endforeach
    </ol>
    <a class="btn" href="{{ $detailUrl() }}">Buka detail pelaksanaan</a>
</dialog>
