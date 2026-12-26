@extends('layouts.app')

@section('title', 'Keamanan akun')

@section('content')
<div class="page-head">
    <div>
        <h1>Keamanan akun</h1>
        <p>Ganti kata sandi secara berkala dan jangan membagikannya kepada siapa pun.</p>
    </div>
</div>

@if ($forced)
    <div class="notice warning" role="alert">
        <x-icon name="warning" />
        <div>
            <strong>Ganti kata sandi awal</strong>
            <p>Akun Anda dibuat dengan kata sandi awal dari administrator. Ganti sekarang untuk melanjutkan.</p>
        </div>
    </div>
@endif

<section class="card card-narrow" aria-labelledby="akun-heading">
    <h2 id="akun-heading">Akun Anda</h2>
    <dl class="facts">
        <dt>Nama</dt><dd>{{ $user->name }}</dd>
        <dt>NIP</dt><dd>{{ $user->maskedNip() }}</dd>
        <dt>Peran</dt><dd>{{ $user->role->label() }}</dd>
        <dt>Kata sandi terakhir diganti</dt><dd>{{ $user->password_changed_at?->translatedFormat('j F Y, H:i') ?? 'Belum pernah diganti' }}</dd>
    </dl>
</section>

<section class="card card-narrow" aria-labelledby="password-heading">
    <h2 id="password-heading">Ganti kata sandi</h2>
    <form method="POST" action="{{ route('account.password.update') }}" class="form-grid">
        @csrf
        @method('PUT')
        <div class="field full">
            <label for="current_password">Kata sandi saat ini</label>
            <input id="current_password" type="password" name="current_password" required autocomplete="current-password">
        </div>
        <div class="field">
            <label for="password">Kata sandi baru</label>
            <input id="password" type="password" name="password" required autocomplete="new-password" aria-describedby="password-policy">
        </div>
        <div class="field">
            <label for="password_confirmation">Ulangi kata sandi baru</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password">
        </div>
        <div class="field full">
            <ul class="help bullets" id="password-policy">
                @foreach ($policy as $rule)
                    <li>{{ $rule }}</li>
                @endforeach
            </ul>
        </div>
        <div class="field full">
            <button type="submit" class="btn">Simpan kata sandi baru</button>
        </div>
        <p class="field full help">Setelah kata sandi diganti, sesi SIMAPEL pada perangkat lain akan diakhiri.</p>
    </form>
</section>
@endsection
