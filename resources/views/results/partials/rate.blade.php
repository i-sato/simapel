@use(App\View\NumberText)
{{-- Persentase otomatis. result-form.js memperbaruinya saat jumlah diketik, memakai data-text yang sama. --}}
<section class="card rate" id="{{ $id }}" data-text="{{ $text }}" aria-labelledby="{{ $id }}-heading">
    <h2 id="{{ $id }}-heading">{{ $title }}</h2>
    <p @class(['rate-value' => $rate !== null, 'muted' => $rate === null]) data-value aria-live="polite">{{ NumberText::percent($rate) }}</p>
    <progress class="progress" max="100" value="{{ min(100, $rate ?? 0) }}" aria-labelledby="{{ $id }}-heading" @if ($rate === null) hidden @endif></progress>
    <p class="muted" data-detail>@if ($rate !== null){{ strtr($text, [':part' => NumberText::count($part), ':whole' => NumberText::count($whole)]) }}@endif</p>
</section>
