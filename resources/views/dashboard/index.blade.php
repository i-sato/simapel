@extends('layouts.app')

@section('title', 'Dasbor')

@if ($window)
    @push('scripts')
    <script src="{{ \App\View\Asset::url('js/day-calendar.js') }}" defer></script>
    <script src="{{ \App\View\Asset::url('js/timeline.js') }}" defer></script>
    @endpush
@endif

@section('content')
<div class="page-head">
    <div>
        <h1>Dasbor</h1>
        @if ($year)<p>Pemantauan tindak lanjut pelatihan dan capaian Perjanjian Kinerja (PK) {{ $year->label() }}</p>@endif
    </div>
</div>

@if ($inactiveYear)
    <div class="notice warning"><x-icon name="warning" /><div>{{ $inactiveYear->label() }} belum aktif. Periksa akademinya, lalu aktifkan. <a href="{{ route('fiscal-years.index', ['ta' => $inactiveYear->id]) }}">Periksa {{ $inactiveYear->label() }}</a></div></div>
@endif

@if ($steps)
    <section class="card card-narrow" aria-labelledby="mulai-heading">
        <h2 id="mulai-heading">Mulai dari pelaksanaan pertama</h2>
        <ol class="steps">
            @foreach ($steps as $step)
                <li>
                    <a class="step" href="{{ $step['url'] }}">
                        <span @class(['step-mark', 'done' => $step['done']]) aria-hidden="true">@if ($step['done'])<x-icon name="check-circle" />@else{{ $loop->iteration }}@endif</span>
                        <span class="step-body">{{ $step['label'] }}<span class="muted">{{ $step['note'] }}</span></span>
                        @if ($step['done'])<span class="badge success">Selesai</span>@endif
                        <x-icon name="chevron-right" />
                    </a>
                </li>
            @endforeach
        </ol>
    </section>
@endif

@if (! $year)
    @unless ($steps)
        @include('partials.no-fiscal-year')
    @endunless
@elseif (! $window)
    @unless ($steps)
        <section class="card card-narrow empty">
            <p>Belum ada pelaksanaan pada {{ $year->label() }}.</p>
            @if ($canManage)<a class="btn" href="{{ route('executions.create') }}"><x-icon name="add" />Tambah pelaksanaan</a>@endif
        </section>
    @endunless
    @if ($indicators->isNotEmpty())
        @include('dashboard.partials.achievements')
    @endif
@else
    @php
        $dashboardUrl = fn (array $query = []) => route('dashboard', ['rentang' => \App\Http\Support\TimelineChoice::key($window), ...$filter->query(), ...$query]);
        $trainingUrl = fn ($training) => route('executions.show', [$training->execution_id, 'pelatihan' => $training->id]);
    @endphp
    @includeWhen($incomplete->isNotEmpty(), 'dashboard.partials.closing')
    @includeWhen($canManage, 'dashboard.partials.actions')
    <div data-range-part="jadwal">@include('dashboard.partials.schedule')</div>

    <section class="card" aria-labelledby="pendaftaran-heading">
        <h2 id="pendaftaran-heading">Pendaftaran berlangsung</h2>
        @if ($registrations->isEmpty())
            <p class="muted">Tidak ada pendaftaran yang sedang berlangsung.</p>
        @else
            <ul class="action-list">
                @foreach ($registrations as ['training' => $training, 'closesOn' => $closesOn])
                    @php($daysLeft = (int) today()->diffInDays($closesOn))
                    <li>
                        <div class="action-body">
                            <a href="{{ $trainingUrl($training) }}">{{ $training->title() }}</a>
                            <p class="muted">{{ $training->execution->location }}</p>
                        </div>
                        <span>{{ $daysLeft === 0 ? 'Tutup hari ini' : 'Tutup '.$closesOn->translatedFormat('j F Y').', '.$daysLeft.' hari lagi' }}</span>
                    </li>
                @endforeach
            </ul>
        @endif
    </section>

    <div class="dashboard-columns">
        @include('dashboard.partials.ongoing')
        @include('dashboard.partials.achievements')
    </div>
    @include('dashboard.partials.finished')
@endif
@endsection

@if ($window && $opened)
    @section('panel')
        @include('dashboard.partials.accountability-panel')
    @endsection
@endif
