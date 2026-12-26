{{-- Satu tindakan, dipakai panel lonceng dan dasbor. --}}
@php($text = \App\View\ActionText::of($action, $execution))
<li>
    <div class="action-body">
        <div class="row"><strong>{{ $text->title }}</strong>@if ($text->label)<span class="badge warning">{{ $text->label }}</span>@endif</div>
        <p class="muted">{{ $text->detail }}</p>
    </div>
    <a class="btn btn-outline" href="{{ $text->url }}">{{ $text->button }}<span class="sr-only">: {{ $text->detail }}</span></a>
</li>
