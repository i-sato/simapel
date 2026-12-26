@extends('layouts.guest')

@section('title', 'Masuk')

@section('content')
<main class="auth-wrap">
    <div class="auth-card">
        <div class="auth-head">
            <h1 class="auth-brand">SIMAPEL</h1>
            <p class="muted">BLSDM Komdigi Yogyakarta</p>
        </div>

        @if (session('success'))
            <div class="notice success" role="status"><x-icon name="check-circle" />{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="notice error" role="alert" id="login-error"><x-icon name="error" />{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('login.store') }}" class="stack">
            @csrf
            <div class="field">
                <label for="nip">NIP</label>
                <input id="nip" name="nip" value="{{ old('nip') }}" required pattern="[0-9]{18}" maxlength="18"
                       inputmode="numeric" autocomplete="username" autofocus placeholder="Masukkan 18 digit NIP"
                       @if ($errors->any()) aria-invalid="true" aria-describedby="login-error" @endif>
            </div>
            <div class="field">
                <label for="password">Kata sandi</label>
                <div class="password-field">
                    <input id="password" type="password" name="password" required autocomplete="current-password" placeholder="Masukkan kata sandi"
                           @if ($errors->any()) aria-invalid="true" aria-describedby="login-error" @endif>
                    <button type="button" class="password-toggle" aria-controls="password" aria-label="Tampilkan kata sandi" hidden>
                        <x-icon name="visibility" />
                        <x-icon name="visibility-off" hidden />
                    </button>
                </div>
            </div>
            <button type="submit" class="btn">Masuk</button>
            <p class="help">SIMAPEL mencatat waktu akses, alamat IP, dan perangkat yang digunakan saat masuk.</p>
        </form>
    </div>
</main>
@endsection
