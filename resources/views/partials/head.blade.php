<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title>@yield('title', 'SIMAPEL') · SIMAPEL</title>
<link rel="icon" href="{{ asset('favicon.ico') }}">
<link rel="stylesheet" href="{{ \App\View\Asset::url('css/simapel.css') }}">
<script src="{{ \App\View\Asset::url('js/simapel.js') }}" defer></script>
@stack('scripts')
