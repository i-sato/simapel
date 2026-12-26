{{-- Isi linimasa sebagai daftar: tampilan Daftar pada kalender dan pengganti linimasa pada ponsel. --}}
@use(App\View\PeriodText)
<div @class(['schedule-list', 'schedule-list-mobile' => $mobileOnly])>
    @forelse ($rows as $row)
        <section aria-label="{{ $row->execution->location }}">
            <h3>{{ $row->execution->location }}</h3>
            <p class="muted">{{ $row->note() }}</p>
            <ul>
                @foreach ($row->bars as $bar)
                    <li>
                        @if ($bar->training)
                            <a href="{{ $barUrl($bar->training) }}" @if ($selected?->is($bar->training)) aria-current="true" @endif><span><strong>{{ $bar->training->title() }}</strong><span class="muted">{{ PeriodText::of($bar->training->dates()) }}</span></span><x-status-badge :status="$bar->training->status()" /></a>
                        @else
                            <span class="muted">{{ $bar->label }}</span>
                        @endif
                    </li>
                @endforeach
            </ul>
        </section>
    @empty
        <p>{{ $emptyText }}</p>
    @endforelse
</div>
