{{-- Isi panel Perlu tindakan, dikelompokkan (B38). --}}
@use(App\Domain\Monitoring\ActionGroup)
<p class="muted">{{ $actions->count() }} tindakan{{ $year ? ', '.$year->label() : '' }}</p>
@if ($actions->count() === 0)
    <p>Tidak ada yang perlu ditindaklanjuti.</p>
@endif
@foreach (ActionGroup::cases() as $group)
    @if ($items = $actions->in($group))
        <section aria-labelledby="tindakan-{{ $group->value }}">
            <h3 id="tindakan-{{ $group->value }}">{{ $group->label() }} ({{ count($items) }})</h3>
            <ul class="action-list">
                @foreach ($items as $action)
                    @include('partials.action-item', ['execution' => $executions->get($action->executionId)])
                @endforeach
            </ul>
        </section>
    @endif
@endforeach
