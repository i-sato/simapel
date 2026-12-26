@extends('layouts.app')

@section('title', 'Pegawai')

@section('content')
<div class="page-head">
    <h1>Pegawai</h1>
    @if ($hasOthers)
        <div class="row">
            <a class="btn btn-outline" href="{{ route('employees.import.create') }}">Impor CSV</a>
            <a class="btn" href="{{ route('employees.create') }}"><x-icon name="add" />Tambah pegawai</a>
        </div>
    @endif
</div>

@if (! $hasOthers)
    <section class="card card-narrow empty">
        <p>Belum ada pegawai selain akun Anda. Pegawai diperlukan untuk memilih panitia.</p>
        <div class="row">
            <a class="btn" href="{{ route('employees.create') }}"><x-icon name="add" />Tambah pegawai</a>
            <a class="btn btn-outline" href="{{ route('employees.import.create') }}">Impor CSV</a>
        </div>
    </section>
@else
    <form method="GET" action="{{ route('employees.index') }}" class="card filters">
        <div class="field">
            <label for="q">Cari pegawai</label>
            <input id="q" name="q" value="{{ $search }}" maxlength="100" placeholder="Nama, jabatan, email, atau NIP lengkap">
        </div>
        <div class="field">
            <label for="status">Status akun</label>
            <select id="status" name="status">
                <option value="">Semua</option>
                <option value="aktif" @selected($status === 'aktif')>Aktif</option>
                <option value="nonaktif" @selected($status === 'nonaktif')>Tidak aktif</option>
            </select>
        </div>
        <button type="submit" class="btn btn-outline">Terapkan</button>
    </form>

    @if ($employees->isEmpty())
        <section class="card empty">
            <p>Tidak ada pegawai yang cocok dengan penyaring ini.</p>
            <a class="btn btn-outline" href="{{ route('employees.index') }}">Hapus penyaring</a>
        </section>
    @else
        <section class="card table-card" aria-label="Daftar pegawai">
            <p class="table-meta">Menampilkan {{ $employees->firstItem() }} sampai {{ $employees->lastItem() }} dari {{ $employees->total() }} pegawai</p>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr><th scope="col">Nama</th><th scope="col">NIP</th><th scope="col">Jabatan</th><th scope="col">Peran</th><th scope="col">Status akun</th></tr>
                    </thead>
                    <tbody>
                        @foreach ($employees as $employee)
                            <tr>
                                <td><a href="{{ route('employees.show', $employee) }}">{{ $employee->name }}</a></td>
                                <td class="nowrap">{{ $employee->maskedNip() }}</td>
                                <td>
                                    {{ $employee->jabatan ?? 'Belum diisi' }}
                                    @if ($employee->pangkat_golongan)<div class="muted">{{ $employee->pangkat_golongan }}</div>@endif
                                </td>
                                <td>{{ $employee->role->label() }}</td>
                                <td>
                                    <span @class(['badge', 'success' => $employee->is_active])>{{ $employee->is_active ? 'Aktif' : 'Tidak aktif' }}</span>
                                    @if ($employee->password_change_required)
                                        <span class="badge warning">Wajib ganti sandi</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            {{ $employees->links('partials.pagination') }}
        </section>
    @endif
@endif
@endsection
