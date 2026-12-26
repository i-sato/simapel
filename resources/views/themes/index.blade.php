@extends('layouts.app')

@section('title', 'Tema pelatihan')

@php
    $filters = array_filter(['q' => $search]);
    $closeUrl = route('themes.index', $filters);
@endphp

@section('content')
<div class="page-head">
    <div>
        <h1>Tema pelatihan</h1>
        <p>Berlaku untuk semua akademi dan tahun anggaran.</p>
    </div>
    @if ($filters || $themes->isNotEmpty())
        <a class="btn" href="{{ route('themes.index', [...$filters, 'tambah' => 1]) }}"><x-icon name="add" />Tambah tema</a>
    @endif
</div>

@if (! $filters && $themes->isEmpty())
    <section class="card card-narrow empty">
        <p>Belum ada tema. Pelatihan baru dapat disusun setelah temanya ditambahkan.</p>
        <a class="btn" href="{{ route('themes.index', ['tambah' => 1]) }}"><x-icon name="add" />Tambah tema</a>
    </section>
@else
    <form method="GET" action="{{ route('themes.index') }}" class="card filters filters-search">
        <div class="field">
            <label for="q">Cari tema</label>
            <input id="q" name="q" value="{{ $search }}" maxlength="200" placeholder="Nama tema">
        </div>
        <button type="submit" class="btn btn-outline">Terapkan</button>
    </form>

    @if ($themes->isEmpty())
        <section class="card empty">
            <p>Tidak ada tema yang cocok dengan pencarian ini.</p>
            <a class="btn btn-outline" href="{{ route('themes.index') }}">Hapus pencarian</a>
        </section>
    @else
        <section class="card table-card" aria-label="Daftar tema">
            <p class="table-meta">Menampilkan {{ $themes->firstItem() }} sampai {{ $themes->lastItem() }} dari {{ $themes->total() }} tema</p>
            <div class="table-wrap">
                <table class="table-actions">
                    <thead><tr><th scope="col">Tema</th><th scope="col">Dipakai pelatihan</th><th scope="col">Status</th><th scope="col">Aksi</th></tr></thead>
                    <tbody>
                        @foreach ($themes as $theme)
                            <tr>
                                <td>{{ $theme->name }}</td>
                                <td class="nowrap">{{ $theme->trainings_count }}</td>
                                <td><span @class(['badge', 'success' => $theme->is_active])>{{ $theme->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                                <td>
                                    <div class="row">
                                        <a class="link-button row" href="{{ route('themes.index', [...$filters, 'page' => $themes->currentPage(), 'ubah' => $theme->id]) }}">Ubah<span class="sr-only"> {{ $theme->name }}</span></a>
                                        <form method="POST" action="{{ route($theme->is_active ? 'themes.deactivate' : 'themes.activate', $theme) }}">
                                            @csrf
                                            <button type="submit" class="link-button">{{ $theme->is_active ? 'Nonaktifkan' : 'Aktifkan' }}<span class="sr-only"> {{ $theme->name }}</span></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            {{ $themes->links('partials.pagination') }}
        </section>
    @endif
@endif
@endsection

@if ($adding || $editing)
    @section('panel')
        <dialog class="drawer" open data-close-url="{{ $closeUrl }}" aria-labelledby="panel-heading">
            <form method="POST" action="{{ $editing ? route('themes.update', $editing) : route('themes.store') }}">
                @csrf
                @if ($editing)
                    @method('PUT')
                @endif
                <div class="drawer-head">
                    <h2 id="panel-heading">{{ $editing ? 'Ubah tema' : 'Tambah tema' }}</h2>
                    <a class="btn btn-outline btn-icon" href="{{ $closeUrl }}" aria-label="Tutup"><x-icon name="close" /></a>
                </div>
                <x-text-field name="theme_name" label="Nama tema" maxlength="200" required autofocus :value="old('theme_name', $editing?->name)"
                              :help="$editing ? 'Nama baru juga berlaku pada pelatihan yang sudah memakai tema ini.' : null" />
                <div class="drawer-actions">
                    <a class="btn btn-outline" href="{{ $closeUrl }}">Batal</a>
                    <button type="submit" class="btn">Simpan tema</button>
                </div>
            </form>
        </dialog>
    @endsection
@endif
