@extends('layouts.app')

@section('title', 'Mitra dan lokasi')

@php
    $canManage = auth()->user()?->can('manage-organization');
    $filters = array_filter(['q' => $search, 'wilayah' => $region?->value]);
    $showPanel = $canManage && ($editing || $adding || $errors->hasAny(['partner_name', 'work_region']));
@endphp

@section('content')
<div class="page-head">
    <h1>Mitra dan lokasi</h1>
    @if ($canManage && ($filters || $partners->isNotEmpty()))
        <a class="btn" href="{{ route('partners.index', [...$filters, 'tambah' => 1]) }}"><x-icon name="add" />Tambah mitra</a>
    @endif
</div>

@if (! $filters && $partners->isEmpty())
    <section class="card card-narrow empty">
        @if ($canManage)
            <p>Belum ada mitra. Mitra diperlukan sebagai penerima SPF.</p>
            <a class="btn" href="{{ route('partners.index', ['tambah' => 1]) }}"><x-icon name="add" />Tambah mitra</a>
        @else
            <p>Belum ada mitra. Mitra didaftarkan oleh Super Admin.</p>
        @endif
    </section>
@else
    <form method="GET" action="{{ route('partners.index') }}" class="card filters">
        <div class="field">
            <label for="q">Cari mitra</label>
            <input id="q" name="q" value="{{ $search }}" maxlength="150" placeholder="Nama mitra">
        </div>
        <div class="field">
            <label for="wilayah">Wilayah</label>
            <select id="wilayah" name="wilayah">
                <option value="">Semua</option>
                @foreach ($regions as $option)
                    <option value="{{ $option->value }}" @selected($region === $option)>{{ $option->label() }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn btn-outline">Terapkan</button>
    </form>

    @if ($partners->isEmpty())
        <section class="card empty">
            <p>Tidak ada mitra yang cocok dengan penyaring ini.</p>
            <a class="btn btn-outline" href="{{ route('partners.index') }}">Hapus penyaring</a>
        </section>
    @else
        <section class="card table-card" aria-label="Daftar mitra">
            <p class="table-meta">Menampilkan {{ $partners->firstItem() }} sampai {{ $partners->lastItem() }} dari {{ $partners->total() }} mitra</p>
            <div class="table-wrap">
                <table>
                    <thead><tr><th scope="col">Mitra</th><th scope="col">Wilayah</th><th scope="col">Jumlah pelaksanaan{{ $year ? ' '.$year->label() : '' }}</th></tr></thead>
                    <tbody>
                        @foreach ($partners as $partner)
                            <tr>
                                <td>
                                    @if ($canManage)
                                        <a href="{{ route('partners.index', [...$filters, 'page' => $partners->currentPage(), 'ubah' => $partner->id]) }}"><span class="sr-only">Ubah </span>{{ $partner->name }}</a>
                                    @else
                                        {{ $partner->name }}
                                    @endif
                                </td>
                                <td>{{ $partner->region->label() }}</td>
                                <td class="nowrap">{{ $partner->execution_count }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            {{ $partners->links('partials.pagination') }}
        </section>
    @endif
@endif
@endsection

@if ($showPanel)
    @section('panel')
        @php($closeUrl = route('partners.index', $filters))
        <dialog class="drawer" open data-close-url="{{ $closeUrl }}" aria-labelledby="panel-heading">
            <form method="POST" action="{{ $editing ? route('partners.update', $editing) : route('partners.store') }}">
                @csrf
                @if ($editing)
                    @method('PUT')
                @endif
                <div class="drawer-head">
                    <h2 id="panel-heading">{{ $editing ? 'Ubah mitra' : 'Tambah mitra' }}</h2>
                    <a class="btn btn-outline btn-icon" href="{{ $closeUrl }}" aria-label="Tutup"><x-icon name="close" /></a>
                </div>
                <div class="field">
                    <label for="partner_name">Nama mitra</label>
                    <input id="partner_name" name="partner_name" maxlength="150" required autofocus placeholder="Nama dinas, sekolah, atau kampus"
                           value="{{ old('partner_name', $editing?->name) }}" @error('partner_name') aria-invalid="true" aria-describedby="partner_name-error" @enderror>
                    @error('partner_name')<p class="field-error" id="partner_name-error" role="alert">{{ $message }}</p>@enderror
                </div>
                <div class="field">
                    <label for="work_region">Wilayah</label>
                    <select id="work_region" name="work_region" required @error('work_region') aria-invalid="true" aria-describedby="work_region-error" @enderror>
                        <option value="">Pilih wilayah</option>
                        @foreach ($regions as $option)
                            <option value="{{ $option->value }}" @selected(old('work_region', $editing?->region->value) === $option->value)>{{ $option->label() }}</option>
                        @endforeach
                    </select>
                    @error('work_region')<p class="field-error" id="work_region-error" role="alert">{{ $message }}</p>@enderror
                </div>
                <div class="drawer-actions">
                    <a class="btn btn-outline" href="{{ $closeUrl }}">Batal</a>
                    <button type="submit" class="btn">Simpan mitra</button>
                </div>
            </form>
        </dialog>
    @endsection
@endif
