@extends('layouts.app')

@section('title', 'Tahun anggaran dan akademi')

@php
    $showYearPanel = $adding || $errors->hasAny(['year', 'copy_from']);
    $showAcademyPanel = ! $showYearPanel && $current && ($addingAcademy || $editingAcademy);
    $closeUrl = route('fiscal-years.index', array_filter(['ta' => $current?->id]));
@endphp

@section('content')
<div class="page-head">
    <h1>Tahun anggaran dan akademi</h1>
</div>

@if ($current === null)
    <section class="card card-narrow empty">
        <p>Belum ada tahun anggaran. Tambahkan TA dan akademinya untuk mulai menyusun jadwal.</p>
        <a class="btn" href="{{ route('fiscal-years.index', ['tambah' => 1]) }}"><x-icon name="add" />Tambah tahun anggaran</a>
    </section>
@else
    <div class="split">
        <nav class="card" aria-label="Daftar tahun anggaran">
            <ul class="pick-list">
                @foreach ($years as $year)
                    <li><a href="{{ route('fiscal-years.index', ['ta' => $year->id]) }}" @if ($year->is($current)) aria-current="page" @endif>{{ $year->label() }}<x-status-badge :status="$year->status" /></a></li>
                @endforeach
            </ul>
            <a class="btn btn-outline" href="{{ route('fiscal-years.index', ['ta' => $current->id, 'tambah' => 1]) }}"><x-icon name="add" />Tambah tahun anggaran</a>
        </nav>

        <section class="card" aria-labelledby="ta-heading">
            <div class="section-head">
                <div class="row"><h2 id="ta-heading">{{ $current->label() }}</h2><x-status-badge :status="$current->status" /></div>
                @unless ($current->isActive())
                    <form method="POST" action="{{ route('fiscal-years.activate', $current) }}">
                        @csrf
                        <button type="submit" class="btn">Aktifkan {{ $current->label() }}</button>
                    </form>
                @endunless
            </div>

            @if ($current->created_automatically && ! $current->isActive())
                <div class="notice info"><x-icon name="info" />Dibuat otomatis pada {{ $current->created_at->translatedFormat('j F Y') }}. Akademi disalin dari TA {{ $current->academies_copied_from }}. Periksa sebelum mengaktifkan.</div>
            @endif

            <dl class="facts"><dt>Batas tutup buku</dt><dd>15 Desember {{ $current->year }}</dd></dl>
            <form method="POST" action="{{ route('fiscal-years.update', $current) }}" class="inline-form">
                @csrf
                @method('PUT')
                <x-text-field name="onboarding_threshold" id="current-onboarding-threshold" label="Batas onboarding (% modul)" type="number" min="1" max="100" required
                              :value="$showYearPanel ? $current->onboarding_threshold : old('onboarding_threshold', $current->onboarding_threshold)" />
                <button type="submit" class="btn btn-outline">Simpan batas</button>
            </form>

            <div class="section-head">
                <h2>Daftar akademi</h2>
                <a class="btn btn-outline" href="{{ route('fiscal-years.index', ['ta' => $current->id, 'tambah-akademi' => 1]) }}"><x-icon name="add" />Tambah akademi</a>
            </div>
            @if ($academies->isEmpty())
                <p class="muted">Belum ada akademi pada {{ $current->label() }}. Pelatihan memerlukan sedikitnya satu akademi.</p>
            @else
                <div class="table-wrap">
                    <table class="table-actions">
                        <thead><tr><th scope="col">Singkatan</th><th scope="col">Nama lengkap</th><th scope="col">Dipakai pelatihan</th><th scope="col">Status</th><th scope="col">Aksi</th></tr></thead>
                        <tbody>
                            @foreach ($academies as $academy)
                                <tr>
                                    <td>{{ $academy->code }}</td>
                                    <td>@if ($academy->name){{ $academy->name }}@else<span class="muted">Belum diisi</span>@endif</td>
                                    <td>{{ $academy->trainings_count }}</td>
                                    <td><span @class(['badge', 'success' => $academy->is_active])>{{ $academy->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                                    <td>
                                        <div class="row">
                                            <a class="link-button row" href="{{ route('fiscal-years.index', ['ta' => $current->id, 'ubah-akademi' => $academy->id]) }}">Ubah<span class="sr-only"> {{ $academy->code }}</span></a>
                                            <form method="POST" action="{{ route($academy->is_active ? 'academies.deactivate' : 'academies.activate', $academy) }}">
                                                @csrf
                                                <button type="submit" class="link-button">{{ $academy->is_active ? 'Nonaktifkan' : 'Aktifkan' }}<span class="sr-only"> {{ $academy->code }}</span></button>
                                            </form>
                                            @if ($academy->trainings_count + $academy->indicators_count === 0)
                                                <form method="POST" action="{{ route('academies.destroy', $academy) }}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="link-button danger" data-confirm="Hapus akademi {{ $academy->code }} dari {{ $current->label() }}?">Hapus<span class="sr-only"> {{ $academy->code }}</span></button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>
    </div>
@endif
@endsection

@if ($showYearPanel)
    @section('panel')
        @php($source = $years->first())
        <dialog class="drawer" open data-close-url="{{ $closeUrl }}" aria-labelledby="panel-heading">
            <form method="POST" action="{{ route('fiscal-years.store') }}">
                @csrf
                <div class="drawer-head">
                    <h2 id="panel-heading">Tambah tahun anggaran</h2>
                    <a class="btn btn-outline btn-icon" href="{{ $closeUrl }}" aria-label="Tutup"><x-icon name="close" /></a>
                </div>
                <x-text-field name="year" label="Tahun" type="number" min="2020" max="2100" required autofocus :value="old('year', $source ? $source->year + 1 : now()->year)" />
                <x-text-field name="onboarding_threshold" label="Batas onboarding (% modul)" type="number" min="1" max="100" required
                              :value="old('onboarding_threshold', $source?->onboarding_threshold)" :help="$source ? 'Terisi dari '.$source->label().' dan dapat diubah.' : null" />
                @if ($source)
                    <x-select-field name="copy_from" label="Salin akademi dari" :value="(string) old('copy_from', $source->id)" placeholder="Tanpa menyalin" :options="$years->mapWithKeys(fn ($year) => [$year->id => $year->label()])" />
                    <div class="muted">
                        <p>Akademi aktif yang disalin:</p>
                        <ul class="bullets">
                            @foreach ($years as $year)
                                <li>{{ $year->label() }}: {{ $activeCodes->get($year->id)?->implode('code', ', ') ?? 'belum ada' }}</li>
                            @endforeach
                        </ul>
                    </div>
                @else
                    <p class="muted">Tambahkan akademinya setelah tahun anggaran disimpan.</p>
                @endif
                <p class="muted">Tahun anggaran baru berstatus Persiapan sampai Anda mengaktifkannya.</p>
                <div class="drawer-actions">
                    <a class="btn btn-outline" href="{{ $closeUrl }}">Batal</a>
                    <button type="submit" class="btn">Simpan tahun anggaran</button>
                </div>
            </form>
        </dialog>
    @endsection
@elseif ($showAcademyPanel)
    @section('panel')
        <dialog class="drawer" open data-close-url="{{ $closeUrl }}" aria-labelledby="panel-heading">
            <form method="POST" action="{{ $editingAcademy ? route('academies.update', $editingAcademy) : route('academies.store', $current) }}">
                @csrf
                @if ($editingAcademy)
                    @method('PUT')
                @endif
                <div class="drawer-head">
                    <h2 id="panel-heading">{{ $editingAcademy ? 'Ubah akademi' : 'Tambah akademi' }}</h2>
                    <a class="btn btn-outline btn-icon" href="{{ $closeUrl }}" aria-label="Tutup"><x-icon name="close" /></a>
                </div>
                <x-text-field name="code" label="Singkatan" maxlength="20" required autofocus :value="old('code', $editingAcademy?->code)" />
                <x-text-field name="name" label="Nama lengkap" maxlength="150" optional :value="old('name', $editingAcademy?->name)" />
                <div class="drawer-actions">
                    <a class="btn btn-outline" href="{{ $closeUrl }}">Batal</a>
                    <button type="submit" class="btn">Simpan akademi</button>
                </div>
            </form>
        </dialog>
    @endsection
@endif
