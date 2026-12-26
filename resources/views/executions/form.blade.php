@extends('layouts.app')

@use(App\Domain\Execution\Execution)
@use(App\Domain\Execution\PlanStatus)

@php
    $title = $execution ? 'Ubah pelaksanaan' : 'Tambah pelaksanaan';
    $approved = $execution?->plan_status === PlanStatus::Approved;
    $canSubmit = ! $execution || Execution::canSubmit($execution->plan_status);
    $backUrl = $execution ? route('executions.show', $execution) : route('trainings.index');
    $labels = fn (array $cases) => collect($cases)->mapWithKeys(fn ($case) => [$case->value => $case->label()]);
@endphp

@section('title', $title)

@push('scripts')
<script src="{{ \App\View\Asset::url('js/execution-form.js') }}" defer></script>
@endpush

@section('content')
<a class="back-link" href="{{ $backUrl }}"><x-icon name="arrow-back" />{{ $execution ? 'Kembali ke detail pelaksanaan' : 'Kembali ke pelatihan' }}</a>
<div class="page-head">
    <div>
        <h1>{{ $title }}</h1>
        <p>Satu pelaksanaan mencakup satu periode di satu lokasi dan dapat berisi satu atau lebih pelatihan.</p>
    </div>
</div>

@if ($years->every(fn ($year) => $year->academies->isEmpty()))
    <section class="card card-narrow empty">
        <p>Pelatihan memerlukan tahun anggaran dan sedikitnya satu akademi.</p>
        <a class="btn" href="{{ route('fiscal-years.index') }}">Siapkan tahun anggaran dan akademi</a>
    </section>
@else
<form method="POST" action="{{ $execution ? route('executions.update', $execution) : route('executions.store') }}" id="execution-form"
      data-years="{{ $years->mapWithKeys(fn ($year) => [$year->year => $year->isActive()])->toJson() }}"
      data-current-year="{{ now()->year }}" data-execution="{{ $execution?->id }}"
      data-overlaps-url="{{ route('executions.overlaps') }}" data-counts-url="{{ route('executions.day-counts') }}">
    @csrf
    @if ($execution)
        @method('PUT')
    @endif

    <section class="card" aria-labelledby="waktu-heading">
        <h2 id="waktu-heading">1. Waktu dan lokasi</h2>
        <div class="notice info" id="joined-summary" role="status" hidden><x-icon name="info" /><span></span></div>
        <fieldset id="time-and-place">
            <legend class="sr-only">Waktu dan lokasi</legend>
            <div class="form-grid">
                <x-select-field name="delivery_mode" label="Mode penyelenggaraan" required placeholder="Pilih mode" :value="$values['delivery_mode']" :options="$labels(\App\Domain\Execution\DeliveryMode::cases())" />
                <x-select-field name="region" label="Wilayah" placeholder="Pilih wilayah" :value="$values['region']" :options="$labels(\App\Domain\Shared\WorkRegion::cases())" />
                <x-text-field name="location" label="Lokasi" maxlength="150" required placeholder="Kabupaten, sekolah, atau kampus" :value="$values['location']" />
                <x-text-field name="location_batch" label="Batch lokasi" optional type="number" min="1" max="999" :value="$values['location_batch']" />
                <x-text-field name="period_start" label="Tanggal mulai periode" type="date" :value="$values['period_start']" />
                <x-text-field name="period_end" label="Tanggal selesai periode" type="date" :value="$values['period_end']" />
            </div>
            <p class="help">Tahun anggaran: <span id="fiscal-year-text">mengikuti tanggal mulai periode</span></p>
            <div class="calendar" id="period-calendar" hidden></div>
        </fieldset>
        <div class="notice info" id="preparation-notice" role="status" hidden><x-icon name="info" /><span></span></div>
        <div class="notice info" id="closing-notice" role="status" hidden><x-icon name="info" /><span></span></div>
        <div id="overlaps" aria-live="polite">@include('executions.partials.overlaps', ['placement' => $values['placement'], 'canJoin' => ! $execution])</div>
        @error('placement')<p class="field-error" role="alert">{{ $message }}</p>@enderror
    </section>

    <section class="card" aria-labelledby="pelatihan-heading">
        <div class="section-head">
            <h2 id="pelatihan-heading">2. Pelatihan</h2>
            <button type="button" class="btn btn-outline" id="add-training" hidden><x-icon name="add" />Tambah pelatihan</button>
        </div>
        <div id="trainings">
            @foreach ($rows as $key => $row)
                @include('executions.partials.training', ['open' => $loop->first, 'removable' => ! ($approved && $row['id'] !== '')])
            @endforeach
        </div>
        <template id="training-template">@include('executions.partials.training', ['key' => '__KEY__', 'row' => \App\View\TrainingFormRow::blank(), 'open' => true, 'removable' => true])</template>
    </section>

    <div class="form-actions">
        <a class="btn btn-outline" href="{{ $backUrl }}">Batal</a>
        <button type="submit" name="action" value="draft" @class(['btn', 'btn-outline' => $canSubmit]) id="save-draft">{{ $approved ? 'Simpan perubahan' : 'Simpan draf' }}</button>
        @if ($canSubmit)
            <button type="submit" name="action" value="submit" class="btn" id="submit-plan">Ajukan rencana</button>
        @endif
    </div>
</form>
@endif
@endsection
