<section class="card" aria-labelledby="tindakan-heading">
    <h2 id="tindakan-heading">Perlu tindakan</h2>
    @if ($actions->count() === 0)
        <p class="muted">Tidak ada yang perlu ditindaklanjuti.</p>
    @else
        <ul class="action-list">
            @foreach ($actions->top(3) as $action)
                @include('partials.action-item', ['execution' => $monitored->executions()->get($action->executionId)])
            @endforeach
        </ul>
        <button type="button" class="link-button" data-open-dialog="panel-tindakan">Lihat semua tindakan ({{ $actions->count() }})</button>
    @endif
</section>
