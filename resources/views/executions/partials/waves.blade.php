{{-- Masa pendaftaran satu pelatihan beserta tautannya. --}}
@use(App\View\PeriodText)
@forelse ($training->waves as $wave)
    <div>{{ PeriodText::of($wave->period()) }}@if ($wave->url) · <a class="wave-link" href="{{ $wave->url }}" target="_blank" rel="noopener noreferrer">Buka pendaftaran<span class="sr-only"> {{ $training->title() }} gelombang {{ $loop->iteration }} di tab baru</span></a>@endif</div>
@empty
    Belum diisi
@endforelse
