{{-- Linimasa per lokasi. Letak batang memakai kelas from-N dan to-N karena style inline dilarang CSP. --}}
@use(App\Domain\Monitoring\TimelineScale)
@use(App\Domain\Shared\DateRange)
@use(App\View\PeriodText)
@use(Carbon\CarbonImmutable)
@php
    $today = CarbonImmutable::today();
    $todaySpan = $window->spanOf(new DateRange($today, $today));
    $isWeek = $window->scale === TimelineScale::Week;
@endphp
<ul class="legend legend-inline timeline-legend">
    <li><span class="key-registration"></span>Pendaftaran</li>
    <li><span class="key-training"></span>Pelatihan</li>
    <li><span class="key-today"></span>Hari ini, {{ $today->translatedFormat('j F Y') }}</li>
</ul>
<div @class(['timeline', 'timeline-'.$window->scale->value])>
    <div class="timeline-head" aria-hidden="true">
        <div>Lokasi dan periode</div>
        <div class="timeline-columns">
            @foreach ($window->columns() as $column)
                @php($isToday = $column->overlaps(new DateRange($today, $today)))
                <span @class(['today' => $isToday])>{{ $isWeek ? CarbonImmutable::instance($column->start)->translatedFormat('D j') : str_replace(['Agustus', 'September', 'Oktober', 'November', 'Desember', 'Januari', 'Februari', 'Maret', 'April', 'Juni', 'Juli'], ['Agu', 'Sep', 'Okt', 'Nov', 'Des', 'Jan', 'Feb', 'Mar', 'Apr', 'Jun', 'Jul'], PeriodText::short($column)) }}</span>
            @endforeach
        </div>
    </div>
    @forelse ($groups as $group)
        @php($heading = $group->isShared() ? 'h4' : 'h3')
        @if ($group->isShared())
            <div class="timeline-group">
                <h3>{{ $group->location }}</h3>
                <p class="muted">{{ count($group->rows) }} pelaksanaan beririsan</p>
            </div>
        @endif
        @foreach ($group->rows as $row)
            <section class="timeline-row" aria-label="{{ $group->nameOf($row) }}">
                <div class="timeline-place">
                    <div>
                        <{{ $heading }}>{{ $group->titleOf($row) }}</{{ $heading }}>
                        <p class="muted">{{ $row->note() }}</p>
                    </div>
                    @if ($collapsible)
                        <button type="button" class="btn btn-outline btn-icon" data-collapse="linimasa-{{ $row->execution->id }}" aria-expanded="true" aria-controls="linimasa-{{ $row->execution->id }}" aria-label="Pelatihan di {{ $group->nameOf($row) }}" hidden><x-icon name="expand-more" /></button>
                    @endif
                </div>
                <div class="timeline-track">
                    @if ($todaySpan)<span class="timeline-today from-{{ $todaySpan->firstDay }}"></span>@endif
                    <ul id="linimasa-{{ $row->execution->id }}">
                        @foreach ($row->bars as $bar)
                            @php($span = $bar->span)
                            <li>
                                <{{ $bar->training ? 'a' : 'div' }} @class(['timeline-item', 'registration' => ! $bar->training]) @if ($bar->training) href="{{ $barUrl($bar->training) }}" @if ($selected?->is($bar->training)) aria-current="true" @endif @endif>
                                    <span @class(['timeline-bar', 'from-'.$span->firstDay, 'to-'.($span->lastDay + 1), 'cut-start' => $span->startsBefore, 'cut-end' => $span->endsAfter])>@if ($bar->placement === 'inside')<span>{{ $bar->label }}</span>@if ($span->endsAfter)<span class="timeline-continues">Berlanjut<x-icon name="chevron-right" /></span>@endif @endif</span>
                                    @if ($bar->placement === 'after')<span class="timeline-label from-{{ $span->lastDay + 1 }}">{{ $bar->label }}</span>@elseif ($bar->placement === 'before')<span class="timeline-label timeline-label-before to-{{ $span->firstDay }}">{{ $bar->label }}</span>@endif
                                </{{ $bar->training ? 'a' : 'div' }}>
                            </li>
                        @endforeach
                    </ul>
                    @if ($row->bars === [])<p class="muted">Tidak ada pendaftaran atau pelatihan pada rentang ini.</p>@endif
                </div>
            </section>
        @endforeach
    @empty
        <p class="timeline-empty">{{ $emptyText }}</p>
    @endforelse
</div>
