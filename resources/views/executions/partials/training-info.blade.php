@use(App\Domain\Execution\PlanStatus)
@use(App\Domain\Execution\TrainingStatus)
@use(App\Domain\Result\ResultStage)
@use(App\View\NumberText)
@use(App\View\PeriodText)
{{-- Rincian pelatihan yang sedang dipilih. --}}
@php
    $status = $selected->status();
@endphp
<section class="card" aria-labelledby="pelatihan-info-heading">
    <div class="section-head">
        <div class="row">
            <h2 id="pelatihan-info-heading">Informasi pelatihan</h2><span class="badge primary">{{ $selected->title() }}</span><x-status-badge :status="$status" />
            @if ($selected->isRegisteringWhileOngoing())<span class="muted">Pendaftaran masih dibuka</span>@elseif ($selected->nextWaveNote())<span class="muted">{{ $selected->nextWaveNote() }}</span>@endif
        </div>
        @if ($canManage && $plan === PlanStatus::Approved)
            <form method="POST" action="{{ route($selected->cancelled_at ? 'executions.trainings.restore' : 'executions.trainings.cancel', [$execution, $selected]) }}">
                @csrf
                <button type="submit" class="link-button" @unless ($selected->cancelled_at) data-confirm="Batalkan pelatihan {{ $selected->title() }}?" @endunless>{{ $selected->cancelled_at ? 'Pulihkan' : 'Batalkan pelatihan' }}<span class="sr-only"> {{ $selected->title() }}</span></button>
            </form>
        @endif
    </div>
    <dl class="facts">
        <dt>Tanggal pelaksanaan</dt><dd>{{ PeriodText::of($selected->dates()) }}</dd>
        <dt>Level</dt><dd>{{ $selected->level->label() }}</dd>
        <dt>Batch</dt><dd>{{ $selected->batch ?? 'Belum diisi' }}</dd>
        <dt>Target peserta</dt><dd>{{ $number($selected->target_participants) }}@if ($selected->regionTargets->isNotEmpty()) ({{ $selected->regionTargets->map(fn ($target) => $target->area.' '.$number($target->participants))->implode(', ') }})@endif</dd>
        <dt>Kuota pendaftar</dt><dd>{{ $number($selected->registration_quota) }}</dd>
        <dt>Tanggal pendaftaran</dt>
        <dd>
            @forelse ($selected->waves as $wave)
                <div>{{ PeriodText::of($wave->period()) }}@if ($wave->url) · <a href="{{ $wave->url }}" target="_blank" rel="noopener noreferrer">Buka pendaftaran<span class="sr-only"> {{ $selected->title() }} gelombang {{ $loop->iteration }} di tab baru</span></a>@endif</div>
            @empty
                Belum diisi
            @endforelse
        </dd>
        <dt>Admin utama Digitalent</dt><dd>@include('executions.partials.people', ['people' => $selected->admins])</dd>
        <dt>Pengajar</dt>
        <dd>
            @forelse ($selected->instructors as $instructor)
                <div>{{ $instructor->name }}@if ($instructor->institution), {{ $instructor->institution }}@endif</div>
            @empty
                Belum diisi
            @endforelse
        </dd>
        <dt>JP</dt><dd>{{ $selected->training_hours ?? 'Belum diisi' }}</dd>
        @if ($canOpenDocuments)
            <dt>Daftar peserta</dt>
            <dd>
                @if ($selected->participant_list_url)
                    <a href="{{ route('executions.trainings.participant-list', [$execution, $selected]) }}" target="_blank" rel="noopener noreferrer">Buka daftar peserta<span class="sr-only"> di tab baru</span></a>
                @else
                    Belum diisi
                @endif
                @if ($canManage) · <a href="{{ $detailUrl(['panel' => 'daftar-peserta']) }}">{{ $selected->participant_list_url ? 'Ubah tautan' : 'Isi tautan' }}<span class="sr-only"> daftar peserta</span></a>@endif
            </dd>
        @endif
        @if ($status === TrainingStatus::Finished)
            @php($result = $selected->participantResult())
            <dt>Hasil peserta</dt>
            <dd>
                @if ($result->isEmpty())
                    Belum diisi
                @else
                    {{ collect(ResultStage::cases())->map(fn ($stage) => $stage->label().' '.mb_strtolower($number($result->count($stage)->total)))->implode(', ') }}@if ($result->passRate() !== null). Persentase lulus {{ NumberText::percent($result->passRate()) }}@endif
                @endif
                @if ($canManage) · <a href="{{ route('results.edit', $selected) }}">{{ $result->isEmpty() ? 'Isi hasil' : 'Ubah hasil' }}<span class="sr-only"> peserta</span></a>@endif
            </dd>
        @endif
    </dl>
    <details class="terms">
        <summary>Ketentuan pelatihan</summary>
        <dl class="facts terms-facts">
            <dt>Metode pelaksanaan</dt><dd>{{ $selected->method->label() }}</dd>
            <dt>Sasaran peserta</dt><dd>{{ $selected->audience->label() }}</dd>
            <dt>Zonasi</dt><dd>{{ $selected->zoning->label() }}</dd>
            <dt>Alur seleksi</dt><dd>{{ $selected->selection_flow->label() }}</dd>
            <dt>Mid test</dt><dd>{{ $selected->has_mid_test ? 'Ya' : 'Tidak' }}</dd>
            <dt>JP per materi tercantum di silabus</dt><dd>{{ $selected->hours_in_syllabus ? 'Ya' : 'Tidak' }}</dd>
            <dt>Sertifikasi</dt><dd>{{ $selected->certification->label() }}</dd>
            @if ($selected->certification_body)<dt>LSP</dt><dd>{{ $selected->certification_body }}</dd>@endif
            <dt>Certificate of completion menampilkan nilai</dt><dd>{{ $selected->certificate_shows_score ? 'Ya' : 'Tidak' }}</dd>
        </dl>
    </details>
</section>
