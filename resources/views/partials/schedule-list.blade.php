{{-- Isi linimasa sebagai daftar: tampilan Daftar pada kalender dan pengganti linimasa pada ponsel. --}}
@use(App\View\PeriodText)
<div @class(['schedule-list', 'schedule-list-mobile' => $mobileOnly])>
    @forelse ($groups as $group)
        @php($heading = $group->isShared() ? 'h4' : 'h3')
        <div @class(['schedule-group' => $group->isShared()])>
            @if ($group->isShared())
                <h3>{{ $group->location }}</h3>
                <p class="muted">{{ count($group->rows) }} pelaksanaan beririsan</p>
            @endif
            @foreach ($group->rows as $row)
                <section aria-label="{{ $group->nameOf($row) }}">
                    <{{ $heading }}>{{ $group->titleOf($row) }}</{{ $heading }}>
                    <p class="muted">{{ $row->note() }}</p>
                    <ul>
                        @foreach ($row->bars as $bar)
                            <li>
                                <a href="{{ $barUrl($bar->training) }}" @if ($selected?->is($bar->training)) aria-current="true" @endif><span><strong>{{ $bar->isRegistration ? 'Pendaftaran ' : '' }}{{ $bar->training->title() }}</strong><span class="muted">{{ PeriodText::of($bar->period) }}</span></span>@unless ($bar->isRegistration)<x-status-badge :status="$bar->training->status()" />@endunless</a>
                            </li>
                        @endforeach
                    </ul>
                </section>
            @endforeach
        </div>
    @empty
        <p>{{ $emptyText }}</p>
    @endforelse
</div>
