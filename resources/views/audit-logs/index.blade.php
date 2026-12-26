@extends('layouts.app')

@section('title', 'Log audit')

@section('content')
<div class="page-head">
    <div>
        <h1>Log audit</h1>
        <p>Riwayat aktivitas dicatat otomatis dan tidak dapat diubah atau dihapus.</p>
    </div>
</div>

<form method="GET" action="{{ route('audit-logs.index') }}" class="card filters filters-audit">
    <div class="field"><label for="dari">Dari tanggal</label><input id="dari" name="dari" type="date" value="{{ $filters['dari'] ?? '' }}"></div>
    <div class="field"><label for="sampai">Sampai tanggal</label><input id="sampai" name="sampai" type="date" value="{{ $filters['sampai'] ?? '' }}"></div>
    <div class="field">
        <label for="aksi">Aksi</label>
        <select id="aksi" name="aksi">
            <option value="">Semua aksi</option>
            @foreach ($types as $type)
                <option value="{{ $type->value }}" @selected(($filters['aksi'] ?? null) === $type->value)>{{ $type->label() }}</option>
            @endforeach
        </select>
    </div>
    <button type="submit" class="btn btn-outline">Terapkan</button>
</form>

@if ($logs->isEmpty())
    <section class="card empty">
        <p>Tidak ada catatan yang cocok dengan penyaring ini.</p>
        <a class="btn btn-outline" href="{{ route('audit-logs.index') }}">Hapus penyaring</a>
    </section>
@else
    <section class="card table-card" aria-label="Catatan audit">
        <p class="table-meta">Menampilkan {{ $logs->firstItem() }} sampai {{ $logs->lastItem() }} dari {{ $logs->total() }} catatan, urut dari waktu terbaru</p>
        <div class="table-wrap">
            <table>
                <thead><tr><th scope="col">Waktu</th><th scope="col">Pengguna</th><th scope="col">Aksi</th><th scope="col">Keterangan</th></tr></thead>
                <tbody>
                    @foreach ($logs as $log)
                        <tr>
                            <td class="nowrap">{{ $log->occurred_at->translatedFormat('j F Y, H:i') }}</td>
                            <td>{{ $log->actor?->name ?? 'Sistem' }}</td>
                            <td>{{ $log->event_type->label() }}</td>
                            <td>{{ $log->description }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{ $logs->links('partials.pagination') }}
    </section>
@endif
@endsection
