@extends('layouts.app')

@section('title', 'Daftar bukti standar')

@use(App\Domain\Accountability\EvidenceKind)
@use(App\Domain\Accountability\EvidenceRequirement)
@use(App\Domain\Accountability\EvidenceScope)

@php
    $closeUrl = route('standard-evidences.index');
    $options = fn (string $enum) => collect($enum::cases())->mapWithKeys(fn ($case) => [$case->value => $case->label()]);
@endphp

@section('content')
<div class="page-head">
    <div>
        <h1>Daftar bukti standar</h1>
        <p>Perubahan hanya berlaku untuk pelaksanaan dan pelatihan baru.</p>
    </div>
    <a class="btn" href="{{ route('standard-evidences.index', ['tambah' => 1]) }}"><x-icon name="add" />Tambah bukti standar</a>
</div>

<section class="card table-card" aria-label="Daftar bukti standar">
    @if ($standards->isEmpty())
        <p class="table-meta">Belum ada bukti standar. Pelaksanaan baru dibuat tanpa daftar bukti.</p>
    @else
        <div class="table-wrap">
            <table class="table-actions">
                <thead><tr><th scope="col">Nama bukti</th><th scope="col">Jenis</th><th scope="col">Berlaku untuk</th><th scope="col">Luring</th><th scope="col">Daring atau mandiri</th><th scope="col">Urutan</th><th scope="col">Aksi</th></tr></thead>
                <tbody>
                    @foreach ($standards as $standard)
                        <tr>
                            <td>{{ $standard->name }}</td>
                            <td>{{ $standard->kind->label() }}</td>
                            <td>{{ $standard->scope->label() }}</td>
                            @foreach ([$standard->onsite_requirement, $standard->remote_requirement] as $requirement)
                                <td>@if ($requirement){{ $requirement->label() }}@else<span class="muted">Tidak dibuat</span>@endif</td>
                            @endforeach
                            <td>{{ $standard->position }}</td>
                            <td><a class="link-button row" href="{{ route('standard-evidences.index', ['ubah' => $standard->id]) }}">Ubah<span class="sr-only"> {{ $standard->name }}</span></a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</section>
@endsection

@if ($adding || $editing)
    @section('panel')
        <dialog class="drawer" open data-close-url="{{ $closeUrl }}" aria-labelledby="panel-heading">
            <form method="POST" action="{{ $editing ? route('standard-evidences.update', $editing) : route('standard-evidences.store') }}">
                @csrf
                @if ($editing)
                    @method('PUT')
                @endif
                <div class="drawer-head">
                    <h2 id="panel-heading">{{ $editing ? 'Ubah bukti standar' : 'Tambah bukti standar' }}</h2>
                    <a class="btn btn-outline btn-icon" href="{{ $closeUrl }}" aria-label="Tutup"><x-icon name="close" /></a>
                </div>
                <x-text-field name="name" label="Nama bukti" maxlength="150" required autofocus :value="old('name', $editing?->name)" />
                <x-select-field name="kind" label="Jenis" required placeholder="Pilih jenis" :value="old('kind', $editing?->kind->value ?? '')" :options="$options(EvidenceKind::class)" />
                @if ($editing)
                    <dl class="facts"><dt>Berlaku untuk</dt><dd>{{ $editing->scope->label() }}</dd></dl>
                @else
                    <x-select-field name="scope" label="Berlaku untuk" required :value="old('scope', EvidenceScope::Training->value)" :options="$options(EvidenceScope::class)" />
                @endif
                <x-select-field name="onsite" label="Luring" placeholder="Tidak dibuat" :value="old('onsite', $editing ? ($editing->onsite_requirement?->value ?? '') : EvidenceRequirement::Required->value) ?? ''" :options="$options(EvidenceRequirement::class)" />
                <x-select-field name="remote" label="Daring atau mandiri" placeholder="Tidak dibuat" :value="old('remote', $editing ? ($editing->remote_requirement?->value ?? '') : EvidenceRequirement::Required->value) ?? ''" :options="$options(EvidenceRequirement::class)" />
                <x-text-field name="position" label="Urutan" type="number" min="1" max="999" required :value="old('position', $editing?->position ?? $standards->max('position') + 1)" />
                <div class="drawer-actions">
                    <a class="btn btn-outline" href="{{ $closeUrl }}">Batal</a>
                    <button type="submit" class="btn">Simpan bukti standar</button>
                </div>
            </form>
        </dialog>
    @endsection
@endif
