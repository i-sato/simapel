@php($completeness = $training->completeness())
<li>
    <div class="action-body">
        <p><strong>{{ $training->title() }}</strong>, {{ $training->execution->location }}: {{ $completeness->label() }}</p>
        <p>Kurang: {{ \App\View\ListText::join($completeness->missing) }}</p>
    </div>
    <a class="btn btn-outline" href="{{ route('executions.show', [$training->execution_id, 'pelatihan' => $training->id]) }}">Lengkapi bukti<span class="sr-only"> {{ $training->title() }}</span></a>
</li>
