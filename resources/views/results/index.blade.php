@extends('layouts.app')

@section('title', 'Hasil peserta')

@use(App\Domain\Result\ResultStage)
@use(App\View\NumberText)
@use(App\View\PeriodText)

@section('content')
<div class="page-head">
    <div>
        <h1>Hasil peserta</h1>
        @if ($year)<p>{{ $year->label() }}</p>@endif
    </div>
</div>

@if (! $year)
    @include('partials.no-fiscal-year')
@elseif (! $filters && $pendingCount + $filledCount === 0)
    <section class="card card-narrow empty">
        <p>Belum ada pelatihan yang dapat diisi hasilnya. Hasil peserta diisi setelah pelatihan selesai.</p>
        <a class="btn btn-outline" href="{{ route('calendar.index') }}">Buka kalender pelaksanaan</a>
    </section>
@else
    <nav class="tabs" aria-label="Status pengisian">
        <a href="{{ route('results.index', $filters) }}" @unless ($showFilled) aria-current="page" @endunless>Perlu diisi ({{ $pendingCount }})</a>
        <a href="{{ route('results.index', [...$filters, 'tab' => 'sudah']) }}" @if ($showFilled) aria-current="page" @endif>Sudah diisi ({{ $filledCount }})</a>
    </nav>

    <form method="GET" action="{{ route('results.index') }}" class="card filters filters-results">
        @if ($showFilled)<input type="hidden" name="tab" value="sudah">@endif
        <div class="field"><label for="q">Cari pelatihan</label><input id="q" name="q" value="{{ $filters['q'] ?? '' }}" maxlength="200" placeholder="Tema atau lokasi"></div>
        @foreach ([
            'akademi' => ['Akademi', $academies->mapWithKeys(fn ($academy) => [$academy->id => $academy->code])],
            'wilayah' => ['Wilayah', collect($regions)->mapWithKeys(fn ($option) => [$option->value => $option->label()])],
        ] as $name => [$label, $options])
            <x-select-field :name="$name" :label="$label" :value="(string) ($filters[$name] ?? '')" :options="$options" placeholder="Semua" />
        @endforeach
        <button type="submit" class="btn btn-outline">Terapkan</button>
    </form>

    @if ($trainings->isEmpty())
        <section class="card empty">
            @if ($filters)
                <p>Tidak ada pelatihan yang cocok dengan penyaring ini.</p>
                <a class="btn btn-outline" href="{{ route('results.index', $showFilled ? ['tab' => 'sudah'] : []) }}">Hapus penyaring</a>
            @else
                <p>{{ $showFilled ? 'Belum ada pelatihan yang seluruh jumlahnya terisi.' : 'Hasil semua pelatihan yang selesai sudah diisi.' }}</p>
            @endif
        </section>
    @else
        <section class="card table-card" aria-label="Daftar hasil peserta">
            <p class="table-meta">Menampilkan {{ $trainings->firstItem() }} sampai {{ $trainings->lastItem() }} dari {{ $trainings->total() }} pelatihan</p>
            <div class="table-wrap">
                <table class="table-actions">
                    <thead>
                        <tr>
                            <th scope="col">Pelatihan</th><th scope="col">Lokasi</th><th scope="col">Tanggal pelaksanaan</th>
                            @foreach (ResultStage::cases() as $stage)<th scope="col" class="numeric">{{ $stage->label() }}</th>@endforeach
                            <th scope="col" class="numeric">Persentase lulus</th>
                            @can('manage-organization')<th scope="col">Aksi</th>@endcan
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($trainings as $training)
                            @php($result = $training->participantResult())
                            <tr>
                                <td><a href="{{ route('executions.show', [$training->execution_id, 'pelatihan' => $training->id]) }}">{{ $training->title() }}</a></td>
                                <td>{{ $training->execution->location }}</td>
                                <td>{{ PeriodText::of($training->dates()) }}</td>
                                @foreach (ResultStage::cases() as $stage)
                                    <td @class(['numeric', 'muted' => ! $result->count($stage)->isFilled()])>{{ NumberText::count($result->count($stage)->total) }}</td>
                                @endforeach
                                <td @class(['numeric', 'muted' => $result->passRate() === null])>{{ NumberText::percent($result->passRate()) }}</td>
                                @can('manage-organization')
                                    <td><a class="btn btn-outline" href="{{ route('results.edit', $training) }}">{{ $result->isEmpty() ? 'Isi hasil' : 'Ubah hasil' }}<span class="sr-only"> {{ $training->title() }}</span></a></td>
                                @endcan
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
