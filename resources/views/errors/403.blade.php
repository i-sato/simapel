@extends(auth()->check() ? 'layouts.app' : 'errors.layout')

@section('title', 'Akses ditolak')
@section('code', '403')
@section('heading', 'Anda tidak memiliki akses ke halaman ini.')
@section('message', 'Masuk dengan akun yang memiliki izin.')

@auth
    @section('content')
        <section class="card card-narrow">
            <h1>Anda tidak memiliki akses ke halaman ini.</h1>
            <a class="back-link" href="{{ route('dashboard') }}">Kembali ke Dasbor</a>
        </section>
    @endsection
@endauth
