@extends('layouts.app')

@section('title', 'Kalender pelaksanaan')

@use(App\View\PeriodText)
@use(Carbon\CarbonImmutable)

@push('scripts')
<script src="{{ \App\View\Asset::url('js/day-calendar.js') }}" defer></script>
<script src="{{ \App\View\Asset::url('js/timeline.js') }}" defer></script>
@endpush

@section('content')
<div class="page-head">
    <div>
        <h1>Kalender pelaksanaan</h1>
        @if ($year)<p>{{ $year->label() }}</p>@endif
    </div>
    @can('manage-organization')
        @if ($year)<a class="btn" href="{{ route('executions.create') }}"><x-icon name="add" />Tambah pelaksanaan</a>@endif
    @endcan
</div>

@if (! $year)
    @include('partials.no-fiscal-year')
@else
    @php
        $anchor = $window->anchor->format('Y-m-d');
        $calendarUrl = fn (array $query = []) => route('calendar.index', ['tampilan' => $view, 'tanggal' => $anchor, ...$filter->query(), ...$query]);
        $barUrl = fn ($training) => $calendarUrl(['pelatihan' => $training->id]).'#ringkasan';
        $emptyText = $filter->query() ? 'Tidak ada pelatihan yang cocok dengan penyaring ini pada periode ini.' : 'Belum ada pelaksanaan pada periode ini.';
    @endphp
    <div data-range-part="jadwal">
    <div class="card calendar-bar">
        <form method="GET" action="{{ route('calendar.index') }}" class="filters filters-calendar">
            <input type="hidden" name="tampilan" value="{{ $view }}">
            <input type="hidden" name="tanggal" value="{{ $anchor }}">
            @include('partials.training-filters')
            <button type="submit" class="btn btn-outline">Terapkan</button>
        </form>
        <div class="section-head">
            <nav class="segmented" aria-label="Tampilan">
                @foreach ($views as $value => $label)
                    <a href="{{ $calendarUrl(['tampilan' => $value]) }}" @if ($value === $view) aria-current="true" @endif>{{ $label }}</a>
                @endforeach
            </nav>
            <h2 data-range-title>{{ PeriodText::of($window->range) }}</h2>
            <nav class="segmented" aria-label="Rentang tanggal">
                <a href="{{ $calendarUrl(['tanggal' => $window->previous()->anchor->format('Y-m-d')]) }}" data-shift-weeks="-{{ $window->step() }}"><x-icon name="chevron-left" class="shift-icon" /><span class="shift-label">Sebelumnya</span></a>
                <a href="{{ $calendarUrl(['tanggal' => null]) }}">Hari ini</a>
                <x-date-jump :window="$window" :year="$year" :counts="$counts" :url="$calendarUrl()" />
                <a href="{{ $calendarUrl(['tanggal' => $window->next()->anchor->format('Y-m-d')]) }}" data-shift-weeks="{{ $window->step() }}"><x-icon name="chevron-right" class="shift-icon" /><span class="shift-label">Berikutnya</span></a>
            </nav>
        </div>
    </div>

    <section class="card" aria-label="Jadwal pelaksanaan">
        @if ($view === 'daftar')
            @include('partials.schedule-list', ['mobileOnly' => false])
        @else
            <ul class="legend legend-inline timeline-legend">
                <li><span class="key-registration"></span>Pendaftaran</li>
                <li><span class="key-training"></span>Pelatihan</li>
                <li><span class="key-today"></span>Hari ini, {{ CarbonImmutable::today()->translatedFormat('j F Y') }}</li>
            </ul>
            @include('partials.timeline', ['collapsible' => true])
            @include('partials.schedule-list', ['mobileOnly' => true])
        @endif
        @if ($groups === [] && $filter->query())
            <a class="btn btn-outline" href="{{ route('calendar.index', ['tampilan' => $view, 'tanggal' => $anchor]) }}">Hapus penyaring</a>
        @endif
    </section>

    @if ($selected)
        <section class="card" id="ringkasan" aria-labelledby="ringkasan-heading">
            <div class="section-head">
                <div>
                    <p class="muted">Ringkasan pelatihan terpilih</p>
                    <h2 id="ringkasan-heading">{{ $selected->title() }}</h2>
                </div>
                <a class="btn btn-outline" href="{{ route('executions.show', [$selected->execution_id, 'pelatihan' => $selected->id]) }}">Buka detail<span class="sr-only"> {{ $selected->title() }}</span></a>
            </div>
            <dl class="summary-facts">
                <div><dt>Akademi</dt><dd>{{ $selected->academy->code }}</dd></div>
                <div><dt>Level</dt><dd>{{ $selected->level->label() }}</dd></div>
                <div><dt>Tanggal pelaksanaan</dt><dd>{{ PeriodText::of($selected->dates()) }}</dd></div>
                <div><dt>Tempat</dt><dd>{{ $selected->execution->training_venue ?? $selected->execution->location }}</dd></div>
                <div><dt>Status</dt><dd><x-status-badge :status="$selected->status()" /></dd></div>
                <div><dt>Kelengkapan</dt><dd>{{ $selected->cancelled_at ? 'Tidak dihitung' : $selected->completeness()->label() }}</dd></div>
            </dl>
        </section>
    @endif
    </div>
@endif
@endsection
