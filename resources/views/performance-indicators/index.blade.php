@extends('layouts.app')

@use(App\Domain\Performance\IndicatorUnit)
@use(App\View\NumberText)

@section('title', 'Target PK')

@if ($showPanel)
    @push('scripts')
    <script src="{{ \App\View\Asset::url('js/indicator-form.js') }}" defer></script>
    @endpush
@endif

@section('content')
<div class="page-head">
    <div>
        <h1>Target PK{{ $year ? ' '.$year->year : '' }}</h1>
        @if ($year)<p>Perjanjian Kinerja tahunan {{ $year->label() }} untuk pemantauan capaian indikator.</p>@endif
    </div>
    @can('manage-organization')
        @if ($indicators->isNotEmpty())<a class="btn" href="{{ route('performance-indicators.index', ['tambah' => 1]) }}"><x-icon name="add" />Tambah indikator</a>@endif
    @endcan
</div>

@if (! $year)
    @include('partials.no-fiscal-year')
@elseif ($indicators->isEmpty())
    <section class="card card-narrow empty">
        <p>Target PK {{ $year->year }} belum diisi.@can('manage-organization') Tambahkan indikator dari dokumen PK agar capaian tampil di dasbor.@endcan</p>
        @can('manage-organization')<a class="btn" href="{{ route('performance-indicators.index', ['tambah' => 1]) }}"><x-icon name="add" />Tambah indikator</a>@endcan
    </section>
@else
    <section class="card table-card" aria-label="Daftar indikator {{ $year->label() }}">
        <p class="table-meta">{{ $indicators->count() }} indikator</p>
        <div class="table-wrap">
            <table class="table-actions">
                <thead>
                    <tr>
                        <th scope="col">Indikator</th><th scope="col">Akademi</th><th scope="col">Satuan</th><th scope="col" class="numeric">Target</th><th scope="col" class="numeric">Realisasi</th><th scope="col" class="numeric">Capaian</th><th scope="col">Tanggal data</th>
                        @can('manage-organization')<th scope="col">Aksi</th>@endcan
                    </tr>
                </thead>
                <tbody>
                    @foreach ($indicators as $indicator)
                        @php
                            $achievement = $indicator->toDomain()->achievement();
                        @endphp
                        <tr>
                            <td>{{ $indicator->name }}</td>
                            <td>{{ $indicator->academy?->code ?? 'Semua' }}</td>
                            <td>{{ $indicator->unit->value }}</td>
                            <td @class(['numeric', 'muted' => $indicator->target === null])>{{ NumberText::inUnit($indicator->target, $indicator->unit) }}</td>
                            <td @class(['numeric', 'muted' => $indicator->realization === null])>{{ NumberText::inUnit($indicator->realization, $indicator->unit) }}</td>
                            <td @class(['numeric', 'muted' => $achievement === null])>{{ NumberText::percent($achievement) }}</td>
                            <td @class(['muted' => $indicator->data_date === null])>{{ $indicator->data_date?->translatedFormat('j F Y') ?? 'Belum diisi' }}</td>
                            @can('manage-organization')
                                <td>
                                    <div class="row">
                                        <a class="link-button row" href="{{ route('performance-indicators.index', ['ubah' => $indicator->id]) }}">Ubah<span class="sr-only"> {{ $indicator->name }}</span></a>
                                        <form method="POST" action="{{ route('performance-indicators.destroy', $indicator) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="link-button danger" data-confirm="Hapus indikator {{ $indicator->name }}?">Hapus<span class="sr-only"> {{ $indicator->name }}</span></button>
                                        </form>
                                    </div>
                                </td>
                            @endcan
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
@endif
@endsection

@if ($showPanel)
    @section('panel')
        @php
            $closeUrl = route('performance-indicators.index');
            $unit = IndicatorUnit::tryFrom((string) old('unit', $editing?->unit->value)) ?? IndicatorUnit::People;
            $academyId = (string) old('academy_id', $editing?->academy_id);
        @endphp
        <dialog class="drawer" open data-close-url="{{ $closeUrl }}" aria-labelledby="panel-heading">
            <form method="POST" id="indicator-form" action="{{ $editing ? route('performance-indicators.update', $editing) : route('performance-indicators.store') }}" data-comparisons="{{ json_encode($comparisons) }}">
                @csrf
                @if ($editing)
                    @method('PUT')
                @endif
                <div class="drawer-head">
                    <h2 id="panel-heading">{{ $editing ? 'Ubah indikator' : 'Tambah indikator' }}</h2>
                    <a class="btn btn-outline btn-icon" href="{{ $closeUrl }}" aria-label="Tutup"><x-icon name="close" /></a>
                </div>
                <x-text-field name="name" label="Nama indikator" maxlength="300" required autofocus :value="old('name', $editing?->name)" help="Salin dari dokumen PK." />
                <x-select-field name="academy_id" label="Akademi" :value="$academyId" placeholder="Semua" :options="$academies->mapWithKeys(fn ($academy) => [$academy->id => $academy->code])" />
                <x-select-field name="unit" label="Satuan" :value="$unit->value" :options="collect(IndicatorUnit::cases())->mapWithKeys(fn ($option) => [$option->value => $option->label()])" />
                <div class="form-grid form-grid-pair">
                    <x-text-field name="target" label="Target" type="number" min="0" step="any" :value="old('target', $editing?->target)" />
                    <x-text-field name="realization" label="Realisasi" type="number" min="0" step="any" :value="old('realization', $editing?->realization)" />
                </div>
                <div class="notice info"><x-icon name="info" /><span id="comparison" aria-live="polite">{{ $comparisons[$academyId][$unit->value] ?? $comparisons[''][$unit->value] }}</span></div>
                <dl class="facts"><dt>Capaian otomatis</dt><dd id="achievement" aria-live="polite">{{ NumberText::percent($editing?->toDomain()->achievement()) }}</dd></dl>
                <x-text-field name="data_date" label="Tanggal data" type="date" :value="old('data_date', $editing?->data_date?->format('Y-m-d'))" help="Realisasi dihitung sampai tanggal ini. Wajib bila realisasi diisi." />
                <div class="drawer-actions">
                    <a class="btn btn-outline" href="{{ $closeUrl }}">Batal</a>
                    <button type="submit" class="btn">Simpan indikator</button>
                </div>
            </form>
        </dialog>
    @endsection
@endif
