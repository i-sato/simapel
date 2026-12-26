@extends('layouts.app')

@section('title', $execution->location)

@use(App\Domain\Execution\Execution)
@use(App\Domain\Execution\PlanStatus)
@use(App\View\PeriodText)

@php
    $canManage = auth()->user()?->can('manage-organization');
    $plan = $execution->plan_status;
    $showReturnDialog = $canManage && $plan === PlanStatus::Submitted && ($returning || $errors->has('return_note'));
    $closeUrl = route('executions.show', $execution);
@endphp

@section('content')
<a class="back-link" href="{{ route('trainings.index') }}"><x-icon name="arrow-back" />Kembali ke pelatihan</a>
<div class="page-head">
    <div>
        <h1>{{ $execution->location }}</h1>
        <p>Periode {{ PeriodText::of($execution->period()) }} · {{ $execution->delivery_mode->label() }} · {{ $execution->fiscalYear->label() }}</p>
        <div class="row"><span class="muted">Status rencana:</span><x-status-badge :status="$plan" /></div>
    </div>
    @if ($canManage)
        <div class="row">
            @if (Execution::canEdit($plan))
                <a class="btn btn-outline" href="{{ route('executions.edit', $execution) }}">{{ $plan === PlanStatus::Returned ? 'Perbaiki rencana' : 'Ubah' }}</a>
            @endif
            @if (Execution::canSubmit($plan))
                <form method="POST" action="{{ route('executions.submit', $execution) }}">@csrf<button type="submit" class="btn">Ajukan rencana</button></form>
            @endif
            @if ($plan === PlanStatus::Submitted)
                <a class="btn btn-outline" href="{{ route('executions.show', [$execution, 'kembalikan' => 1]) }}">Kembalikan</a>
                <form method="POST" action="{{ route('executions.approve', $execution) }}">@csrf<button type="submit" class="btn">Tetapkan rencana</button></form>
            @endif
        </div>
    @endif
</div>

@if ($plan === PlanStatus::Returned)
    <div class="notice warning"><x-icon name="warning" /><div><strong>Catatan perbaikan</strong><p class="pre-line">{{ $execution->return_note }}</p></div></div>
@endif
@foreach ($notices as $notice)
    <div class="notice info"><x-icon name="info" />{{ $notice }}</div>
@endforeach

<section class="card" aria-labelledby="pelatihan-heading">
    <div class="section-head"><h2 id="pelatihan-heading">Pelatihan di pelaksanaan ini</h2><span class="muted">{{ $execution->trainings->count() }} pelatihan</span></div>
    @foreach ($execution->trainings as $training)
        <article class="training-item" aria-labelledby="pelatihan-{{ $training->id }}">
            <div class="section-head">
                <div class="row"><h3 id="pelatihan-{{ $training->id }}">{{ $training->title() }}</h3><x-status-badge :status="$training->status()" /></div>
                @if ($canManage && $plan === PlanStatus::Approved)
                    <form method="POST" action="{{ route($training->cancelled_at ? 'executions.trainings.restore' : 'executions.trainings.cancel', [$execution, $training]) }}">
                        @csrf
                        <button type="submit" class="link-button" @unless ($training->cancelled_at) data-confirm="Batalkan pelatihan {{ $training->title() }}?" @endunless>{{ $training->cancelled_at ? 'Pulihkan' : 'Batalkan pelatihan' }}<span class="sr-only"> {{ $training->title() }}</span></button>
                    </form>
                @endif
            </div>
            <dl class="facts">
                <dt>Tanggal pelaksanaan</dt><dd>{{ PeriodText::of($training->dates()) }}</dd>
                <dt>Level</dt><dd>{{ $training->level->label() }}</dd>
                <dt>Batch</dt><dd>{{ $training->batch ?? 'Belum diisi' }}</dd>
                <dt>Target peserta</dt><dd>{{ $training->target_participants ? number_format($training->target_participants, 0, ',', '.') : 'Belum diisi' }}</dd>
                <dt>JP</dt><dd>{{ $training->training_hours ?? 'Belum diisi' }}</dd>
                <dt>Silabus</dt><dd>@if ($training->syllabus_url)<a href="{{ $training->syllabus_url }}" target="_blank" rel="noopener noreferrer">Buka silabus<span class="sr-only"> {{ $training->title() }} di tab baru</span></a>@else Belum diisi @endif</dd>
            </dl>
            <details class="terms">
                <summary>Ketentuan pelatihan</summary>
                <dl class="facts terms-facts">
                    <dt>Metode pelaksanaan</dt><dd>{{ $training->method->label() }}</dd>
                    <dt>Sasaran peserta</dt><dd>{{ $training->audience->label() }}</dd>
                    <dt>Zonasi</dt><dd>{{ $training->zoning->label() }}</dd>
                    <dt>Alur seleksi</dt><dd>{{ $training->selection_flow->label() }}</dd>
                    <dt>Mid test</dt><dd>{{ $training->has_mid_test ? 'Ya' : 'Tidak' }}</dd>
                    <dt>JP per materi tercantum di silabus</dt><dd>{{ $training->hours_in_syllabus ? 'Ya' : 'Tidak' }}</dd>
                    <dt>Sertifikasi</dt><dd>{{ $training->certification->label() }}</dd>
                    @if ($training->certification_body)<dt>LSP</dt><dd>{{ $training->certification_body }}</dd>@endif
                    <dt>Certificate of completion menampilkan nilai</dt><dd>{{ $training->certificate_shows_score ? 'Ya' : 'Tidak' }}</dd>
                </dl>
            </details>
        </article>
    @endforeach
</section>

<section class="card card-narrow" aria-labelledby="info-heading">
    <h2 id="info-heading">Informasi pelaksanaan</h2>
    <dl class="facts">
        <dt>Wilayah</dt><dd>{{ $execution->region?->label() ?? 'Belum diisi' }}</dd>
        <dt>Batch lokasi</dt><dd>{{ $execution->location_batch ?? 'Belum diisi' }}</dd>
    </dl>
</section>
@endsection

@if ($showReturnDialog)
    @section('panel')
        <dialog class="modal" open data-close-url="{{ $closeUrl }}" aria-labelledby="kembalikan-heading">
            <form method="POST" action="{{ route('executions.return', $execution) }}" class="stack">
                @csrf
                <div class="drawer-head">
                    <h2 id="kembalikan-heading">Kembalikan rencana</h2>
                    <a class="btn btn-outline btn-icon" href="{{ $closeUrl }}" aria-label="Tutup"><x-icon name="close" /></a>
                </div>
                <div class="field">
                    <label for="return_note">Catatan perbaikan <span class="muted">(wajib diisi)</span></label>
                    <textarea id="return_note" name="return_note" maxlength="1000" required autofocus @error('return_note') aria-invalid="true" aria-describedby="return_note-error" @enderror>{{ old('return_note') }}</textarea>
                    @error('return_note')<p class="field-error" id="return_note-error" role="alert">{{ $message }}</p>@enderror
                </div>
                <div class="drawer-actions">
                    <a class="btn btn-outline" href="{{ $closeUrl }}">Batal</a>
                    <button type="submit" class="btn">Kembalikan rencana</button>
                </div>
            </form>
        </dialog>
    @endsection
@endif
