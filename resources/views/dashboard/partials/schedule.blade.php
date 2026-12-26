{{-- Penyaring dan linimasa. Rentang waktu hanya mengatur linimasa; penyaring lain juga berlaku untuk bagian di bawahnya. --}}
@use(App\Domain\Monitoring\TimelineScale)
@use(App\Http\Support\TimelineChoice)
@use(App\View\PeriodText)
@php
    $isWeek = $window->scale === TimelineScale::Week;
    $current = collect(TimelineScale::cases())->map(fn ($scale) => TimelineChoice::window($year, $scale, null, $scale));
    $isCurrent = $current->contains(fn ($option) => $option->scale === $window->scale && $option->range == $window->range);
    $ranges = $current->mapWithKeys(fn ($option) => [TimelineChoice::key($option) => ($option->scale === TimelineScale::Week ? 'Minggu ini' : '3 minggu sebelum dan sesudah minggu ini').': '.PeriodText::of($option->range)]);
    $selectedRange = $isCurrent ? TimelineChoice::key($current->firstWhere('scale', $window->scale)) : TimelineChoice::key($window);
    $barUrl = $trainingUrl;
    $emptyText = $filter->query() ? 'Tidak ada pelatihan yang cocok dengan penyaring ini pada periode ini.' : 'Belum ada pelaksanaan pada periode ini.';
@endphp
<form method="GET" action="{{ route('dashboard') }}" class="card filters filters-dashboard">
    <x-select-field name="rentang" label="Rentang waktu" :value="$selectedRange" :options="$isCurrent ? $ranges : $ranges->put(TimelineChoice::key($window), PeriodText::of($window->range))" />
    @include('partials.training-filters')
    <button type="submit" class="btn btn-outline">Terapkan</button>
</form>

<section class="card" aria-labelledby="linimasa-heading">
    <div class="section-head">
        <div>
            <h2 id="linimasa-heading" data-range-title>{{ $isWeek && $isCurrent ? 'Pelaksanaan minggu ini' : 'Pelaksanaan '.PeriodText::of($window->range) }}</h2>
            <p class="muted">{{ $isWeek ? 'Senin sampai Minggu, '.PeriodText::of($window->range) : 'Satu kolom mewakili satu minggu, Senin sampai Minggu' }}</p>
        </div>
        <div class="row">
            <nav class="segmented" aria-label="Rentang tanggal">
                <a href="{{ $dashboardUrl(['rentang' => TimelineChoice::key($window->previous())]) }}" data-shift-weeks="-{{ $window->step() }}" aria-label="Rentang sebelumnya"><x-icon name="chevron-left" /></a>
                <x-date-jump :window="$window" :year="$year" :counts="$counts" :url="$dashboardUrl()" />
                <a href="{{ $dashboardUrl(['rentang' => TimelineChoice::key($window->next())]) }}" data-shift-weeks="{{ $window->step() }}" aria-label="Rentang berikutnya"><x-icon name="chevron-right" /></a>
            </nav>
            <nav class="segmented" aria-label="Lebar linimasa">
                @foreach (TimelineScale::cases() as $scale)
                    <a href="{{ $dashboardUrl(['rentang' => $scale->value.'_'.$window->anchor->format('Y-m-d')]) }}" @if ($scale === $window->scale) aria-current="true" @endif>{{ $scale->label() }}</a>
                @endforeach
            </nav>
        </div>
    </div>
    @include('partials.timeline', ['collapsible' => false, 'selected' => null])
    @include('partials.schedule-list', ['mobileOnly' => true, 'selected' => null])
</section>
