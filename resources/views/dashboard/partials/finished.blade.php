@use(App\Domain\Execution\TrainingStatus)
@use(App\Domain\Result\ResultStage)
@use(App\View\NumberText)
@php
    $counts = $summary->statusCounts();
    $totals = $summary->totals();
    $passed = $totals->count(ResultStage::Passed);
    $onboarded = $totals->count(ResultStage::Onboarded);
    $registered = $totals->count(ResultStage::Registered);
    $pending = $summary->finishedCount() - $summary->filledCount();
@endphp
<section class="card" aria-labelledby="selesai-heading" data-range-part="selesai">
    <div class="section-head">
        <h2 id="selesai-heading">Pelatihan selesai</h2>
        <p class="muted">{{ $year->label() }}. {{ $summary->finishedCount() === 0 ? 'Belum ada pelatihan yang selesai' : 'Hasil terisi pada '.$summary->filledCount().' dari '.$summary->finishedCount().' pelatihan selesai' }}</p>
    </div>
    <div class="recap">
        <section class="recap-box" aria-labelledby="status-heading">
            <h3 id="status-heading">Status pelatihan</h3>
            @if ($counts)
                <x-donut :parts="$counts" :value="(string) array_sum($counts)" unit="pelatihan" />
                <ul class="legend">
                    @foreach ($counts as $status => $count)
                        <li><span class="key tone-{{ $status }}"></span>{{ TrainingStatus::from($status)->label() }}<span class="numeric">{{ $count }}</span></li>
                    @endforeach
                </ul>
            @else
                <p class="muted">Tidak ada pelatihan yang cocok dengan penyaring ini.</p>
            @endif
        </section>
        <section class="recap-box" aria-labelledby="kelulusan-heading">
            <h3 id="kelulusan-heading">Kelulusan</h3>
            @if ($totals->passRate() === null)
                <p class="muted">Belum ada hasil peserta yang dapat dihitung.</p>
            @else
                <x-donut :parts="['selesai' => $passed, 'berjalan' => $onboarded - $passed]" :value="NumberText::percent($totals->passRate())" />
                <p class="muted recap-note">{{ NumberText::count($passed) }} lulus dari {{ NumberText::count($onboarded) }} onboarding</p>
                <ul class="legend">
                    <li><span class="key tone-selesai"></span>Lulus<span class="numeric">{{ NumberText::count($passed) }}</span></li>
                    <li><span class="key tone-berjalan"></span>Belum lulus<span class="numeric">{{ NumberText::count($onboarded - $passed) }}</span></li>
                </ul>
            @endif
        </section>
        <section class="recap-box recap-stages" aria-labelledby="tahap-heading">
            <h3 id="tahap-heading">Tahap peserta</h3>
            @if ($totals->isEmpty())
                <p class="muted">Belum ada hasil peserta yang diisi.</p>
            @else
                <ul>
                    @foreach (ResultStage::cases() as $stage)
                        @php($genders = $totals->genders($stage))
                        <li>
                            <span>{{ $stage->label() }}</span>
                            <span class="muted">{{ $genders ? 'L '.NumberText::count($genders[0]).' · P '.NumberText::count($genders[1]) : '' }}</span>
                            <strong class="numeric">{{ NumberText::count($totals->count($stage)) }}</strong>
                            <progress class="progress" max="{{ max(1, $registered) }}" value="{{ $totals->count($stage) }}" aria-hidden="true"></progress>
                        </li>
                    @endforeach
                </ul>
                @if ($totals->genders(ResultStage::Registered) === null)<p class="muted">Sebagian hasil hanya berisi total, jadi rincian L dan P tidak dijumlahkan.</p>@endif
            @endif
        </section>
    </div>
    <div class="table-wrap">
        <table class="table-stacked">
            <thead><tr><th scope="col">Akademi</th><th scope="col" class="numeric">Selesai</th><th scope="col" class="numeric">Hasil terisi</th><th scope="col" class="numeric">Lulus</th><th scope="col" class="numeric">Persentase lulus</th></tr></thead>
            <tbody>
                @foreach ($filter->shownAcademies() as $academy)
                    @php($academyTotals = $summary->totals($academy->id))
                    <tr>
                        <td data-label="Akademi"><a href="{{ $dashboardUrl(['akademi' => $academy->id]) }}">{{ $academy->code }}</a></td>
                        <td data-label="Selesai" class="numeric">{{ $summary->finishedCount($academy->id) }}</td>
                        <td data-label="Hasil terisi" class="numeric">{{ $summary->filledCount($academy->id) }}</td>
                        <td data-label="Lulus" class="numeric">{{ $summary->finishedCount($academy->id) === 0 ? 'Belum ada' : NumberText::count($academyTotals->count(ResultStage::Passed)) }}</td>
                        <td data-label="Persentase lulus" class="numeric">{{ NumberText::percent($academyTotals->passRate()) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @if ($canManage && $pending > 0)
        <a class="block-link" href="{{ route('results.index', \Illuminate\Support\Arr::except($filter->query(), 'mode')) }}">Isi hasil {{ $pending }} pelatihan</a>
    @endif
</section>
