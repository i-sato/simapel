@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="page-head">
    <div>
        <h1>Dashboard</h1>
        <p>Pencatatan pelaksanaan dan pelatihan belum tersedia pada versi ini.</p>
    </div>
</div>

<div class="grid align-start">
    @can('manage-organization')
        <section class="card" aria-labelledby="mulai-heading">
            <h2 id="mulai-heading">Siapkan data dasar</h2>
            <ol class="list-clean">
                <li>
                    <a href="{{ route('partners.index') }}">Tambah mitra</a>
                    @if ($hasPartners)<span class="badge success">Selesai</span>@endif
                    <div class="muted">Mitra diperlukan sebagai penerima SPF.</div>
                </li>
                <li>
                    <a href="{{ route('employees.create') }}">Tambah pegawai</a>
                    @if ($hasEmployees)<span class="badge success">Selesai</span>@endif
                    <div class="muted">Pegawai diperlukan untuk memilih panitia.</div>
                </li>
            </ol>
        </section>
    @endcan

    <section class="card" aria-labelledby="akun-heading">
        <h2 id="akun-heading">Akun Anda</h2>
        <ul class="list-clean">
            <li><div class="muted">Nama</div>{{ $user->name }}</li>
            <li><div class="muted">NIP</div>{{ $user->maskedNip() }}</li>
            <li><div class="muted">Peran</div><span class="badge blue">{{ $user->role->label() }}</span></li>
            <li>
                <div class="muted">Kata sandi terakhir diganti</div>
                {{ $user->password_changed_at?->translatedFormat('d F Y, H:i') ?? 'Belum pernah diganti' }}
            </li>
        </ul>
        <a class="btn btn-outline mt-12" href="{{ route('account.password.edit') }}">Kelola keamanan akun</a>
    </section>
</div>
@endsection
