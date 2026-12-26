@extends('layouts.guest')

@section('content')
<main class="auth-wrap">
    <div class="auth-card">
        <div class="auth-head">
            <p class="auth-brand">SIMAPEL</p>
            <p class="muted">BLSDM Komdigi Yogyakarta</p>
        </div>
        <div class="stack">
            <h1>@yield('heading')</h1>
            <p>@yield('message')</p>
            <p class="muted">Kode galat @yield('code')</p>
            <a class="btn" href="{{ url('/') }}">Kembali ke SIMAPEL</a>
        </div>
    </div>
</main>
@endsection
