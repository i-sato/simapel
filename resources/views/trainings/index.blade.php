@extends('layouts.app')

@section('title', 'Pelatihan')

@section('content')
<div class="page-head">
    <div>
        <h1>Pelatihan</h1>
        @if ($year)<p>{{ $year->label() }}</p>@endif
    </div>
    @can('manage-organization')
        @if ($year && ($filters || $trainings->isNotEmpty()))
            <a class="btn" href="{{ route('executions.create') }}"><x-icon name="add" />Tambah pelaksanaan</a>
        @endif
    @endcan
</div>

@if (! $year)
    <section class="card card-narrow empty">
        @can('manage-organization')
            <p>Belum ada tahun anggaran. Tambahkan TA dan akademinya untuk mulai menyusun jadwal.</p>
            <a class="btn" href="{{ route('fiscal-years.index', ['tambah' => 1]) }}"><x-icon name="add" />Tambah tahun anggaran</a>
        @else
            <p>Belum ada tahun anggaran. Tahun anggaran disiapkan oleh Super Admin.</p>
        @endcan
    </section>
@elseif (! $filters && $trainings->isEmpty())
    <section class="card card-narrow empty">
        <p>Belum ada pelatihan pada {{ $year->label() }}. Pelatihan dicatat di dalam pelaksanaan, yaitu satu periode di satu lokasi.</p>
        @can('manage-organization')
            <a class="btn" href="{{ route('executions.create') }}"><x-icon name="add" />Tambah pelaksanaan</a>
        @endcan
    </section>
@else
    <form method="GET" action="{{ route('trainings.index') }}" class="card filters filters-wide">
        <div class="field"><label for="q">Cari pelatihan</label><input id="q" name="q" value="{{ $filters['q'] ?? '' }}" maxlength="200" placeholder="Tema atau lokasi"></div>
        @foreach ([
            'akademi' => ['Akademi', $academies->mapWithKeys(fn ($academy) => [$academy->id => $academy->code])],
            'wilayah' => ['Wilayah', collect($regions)->mapWithKeys(fn ($option) => [$option->value => $option->label()])],
            'mode' => ['Mode', collect($modes)->mapWithKeys(fn ($option) => [$option->value => $option->label()])],
            'status' => ['Status', collect($statuses)->mapWithKeys(fn ($option) => [$option->value => $option->label()])],
        ] as $name => [$label, $options])
            <div class="field">
                <label for="{{ $name }}">{{ $label }}</label>
                <select id="{{ $name }}" name="{{ $name }}">
                    <option value="">Semua</option>
                    @foreach ($options as $value => $text)
                        <option value="{{ $value }}" @selected((string) ($filters[$name] ?? '') === (string) $value)>{{ $text }}</option>
                    @endforeach
                </select>
            </div>
        @endforeach
        <button type="submit" class="btn btn-outline">Terapkan</button>
    </form>

    @if ($trainings->isEmpty())
        <section class="card empty">
            <p>Tidak ada pelatihan yang cocok dengan penyaring ini.</p>
            <a class="btn btn-outline" href="{{ route('trainings.index') }}">Hapus penyaring</a>
        </section>
    @else
        <section class="card table-card" aria-label="Daftar pelatihan">
            <p class="table-meta">Menampilkan {{ $trainings->firstItem() }} sampai {{ $trainings->lastItem() }} dari {{ $trainings->total() }} pelatihan, urut dari tanggal terbaru</p>
            <div class="table-wrap">
                <table>
                    <thead><tr><th scope="col">Pelatihan</th><th scope="col">Status</th><th scope="col">Kelengkapan</th><th scope="col">Lokasi</th><th scope="col">Tanggal pelaksanaan</th><th scope="col">Mode</th></tr></thead>
                    <tbody>
                        @foreach ($trainings as $training)
                            <tr>
                                <td><a href="{{ route('executions.show', [$training->execution_id, 'pelatihan' => $training->id]) }}">{{ $training->title() }}</a></td>
                                <td>
                                    <x-status-badge :status="$training->status()" />
                                    @if ($training->nextWaveNote())<div class="muted">{{ $training->nextWaveNote() }}</div>@endif
                                    @if ($training->execution->plan_status !== \App\Domain\Execution\PlanStatus::Approved)
                                        <span class="muted">Rencana: {{ $training->execution->plan_status->label() }}</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($training->cancelled_at)
                                        <span class="muted">Tidak dihitung</span>
                                    @else
                                        @php($completeness = $training->completeness())
                                        {{ $completeness->label() }}
                                        @if (count($completeness->missing) === 1)<div class="muted">Belum ada: {{ $completeness->missing[0] }}</div>@endif
                                    @endif
                                </td>
                                <td>{{ $training->execution->location }}</td>
                                <td>{{ \App\View\PeriodText::of($training->dates()) }}</td>
                                <td>{{ $training->execution->delivery_mode->label() }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            {{ $trainings->links('partials.pagination') }}
        </section>
    @endif
@endif
@endsection
