@extends('layouts.app')

@section('title', $execution->location)

@use(App\Domain\Execution\DeliveryMode)
@use(App\Domain\Execution\Execution)
@use(App\Domain\Execution\PlanStatus)
@use(App\View\PeriodText)

@php
    $plan = $execution->plan_status;
    $number = fn (?int $value) => $value === null ? 'Belum diisi' : number_format($value, 0, ',', '.');
    $detailUrl = fn (array $query = []) => route('executions.show', [$execution, 'pelatihan' => $selected->id, ...$query]);
@endphp

@section('content')
<a class="back-link" href="{{ route('trainings.index') }}"><x-icon name="arrow-back" />Kembali ke pelatihan</a>
<div class="page-head">
    <div>
        <h1>{{ $execution->location }}</h1>
        <p>Periode {{ PeriodText::of($execution->period()) }} · {{ $execution->delivery_mode->label() }} · {{ $execution->fiscalYear->label() }}</p>
        @if ($execution->letters->isNotEmpty())<p>Mitra: {{ $execution->letters->map(fn ($letter) => $letter->partner->name)->implode(', ') }}</p>@endif
        <div class="row"><span class="muted">Status rencana:</span><x-status-badge :status="$plan" /></div>
    </div>
    @if ($canManage)
        <div class="row">
            @if (Execution::canEdit($plan))
                <a class="btn btn-outline" href="{{ route('executions.edit', $execution) }}">{{ $plan === PlanStatus::Returned ? 'Perbaiki rencana' : 'Ubah' }}</a>
            @endif
            @if (Execution::canDelete($plan))
                <a class="btn btn-outline" href="{{ $detailUrl(['panel' => 'hapus']) }}">Hapus draf</a>
            @endif
            @if (Execution::canSubmit($plan))
                <form method="POST" action="{{ route('executions.submit', $execution) }}">@csrf<button type="submit" class="btn">Ajukan rencana</button></form>
            @endif
            @if ($plan === PlanStatus::Submitted)
                <a class="btn btn-outline" href="{{ $detailUrl(['panel' => 'kembalikan']) }}">Kembalikan</a>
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

<div class="split split-wide">
    <nav class="card" aria-labelledby="pelatihan-heading">
        <div class="section-head"><h2 id="pelatihan-heading">Pelatihan di pelaksanaan ini</h2><span class="muted">{{ $execution->trainings->count() }} pelatihan</span></div>
        <ul class="training-list">
            @foreach ($execution->trainings as $training)
                <li>
                    <a href="{{ route('executions.show', [$execution, 'pelatihan' => $training->id]) }}" @if ($training->is($selected)) aria-current="page" @endif>
                        <span class="training-title">{{ $training->title() }}</span>
                        <span class="muted">{{ PeriodText::of($training->dates()) }}</span>
                        <span class="row"><x-status-badge :status="$training->status()" />@unless ($training->cancelled_at)<span class="training-progress">{{ $training->completeness()->label() }}</span>@endunless</span>
                    </a>
                </li>
            @endforeach
        </ul>
    </nav>
    @include('executions.partials.accountability')
</div>

@include('executions.partials.training-info')

<section class="card card-narrow" aria-labelledby="info-heading">
    <h2 id="info-heading">Informasi lokasi, panitia, dan penyedia</h2>
    <dl class="facts">
        <dt>Wilayah</dt><dd>{{ $execution->region?->label() ?? 'Belum diisi' }}</dd>
        <dt>Batch lokasi</dt><dd>{{ $execution->location_batch ?? 'Belum diisi' }}</dd>
        <dt>Panitia balai</dt><dd>@include('executions.partials.people', ['people' => $execution->committee])</dd>
        @if ($execution->delivery_mode === DeliveryMode::Onsite)
            <dt>Jumlah panitia daerah</dt><dd>{{ $number($execution->local_committee_count) }}</dd>
            <dt>Tempat pelatihan</dt><dd>{{ $execution->training_venue ?? 'Belum diisi' }}</dd>
            <dt>Tempat pembukaan</dt><dd>{{ $execution->opening_venue ?? 'Belum diisi' }}</dd>
            <dt>Penyedia katering</dt><dd>{{ $execution->catering_provider ?? 'Belum diisi' }}</dd>
            <dt>Penyedia penginapan</dt><dd>{{ $execution->lodging_provider ?? 'Belum diisi' }}</dd>
        @endif
    </dl>
</section>
@endsection

@includeWhen($canManage, 'executions.partials.panels')
