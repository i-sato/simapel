@extends('layouts.app')

@section('title', 'Isi hasil peserta')

@use(App\Domain\Result\ResultStage)

@push('scripts')
<script src="{{ \App\View\Asset::url('js/result-form.js') }}" defer></script>
@endpush

@php
    $totalsOnly = $errors->any() ? (bool) old('totals_only') : $result->totalsOnly;
    $threshold = $training->execution->fiscalYear->onboarding_threshold;
    $hints = [
        ResultStage::Onboarded->value => "Menyelesaikan minimal {$threshold}% modul",
        ResultStage::Passed->value => 'Menyelesaikan seluruh modul',
    ];
@endphp

@section('content')
<a class="back-link" href="{{ route('results.index') }}"><x-icon name="arrow-back" />Kembali ke hasil peserta</a>
<div class="page-head">
    <div>
        <h1>Isi hasil peserta</h1>
        <p><strong>{{ $training->title() }}</strong> · {{ $training->level->label() }} · {{ $training->execution->location }}</p>
    </div>
</div>

<form method="POST" action="{{ route('results.update', $training) }}" id="result-form" class="result-layout">
    @csrf
    @method('PUT')
    <div>
        <section class="card" aria-labelledby="rekap-heading">
            <div class="section-head">
                <h2 id="rekap-heading">Rekap jumlah peserta</h2>
                <label class="check-inline"><input type="checkbox" name="totals_only" id="totals_only" value="1" @checked($totalsOnly)>Rincian L dan P tidak tersedia, isi total saja</label>
            </div>
            <div class="counts">
                <div class="count-row count-head" aria-hidden="true"><span>Tahapan</span><span>L</span><span>P</span><span>Total</span></div>
                @foreach (ResultStage::cases() as $stage)
                    @php
                        $key = $stage->value;
                        $count = $result->count($stage);
                        $error = $errors->first($key) ?: $errors->first("{$key}_male") ?: $errors->first("{$key}_female") ?: $errors->first("{$key}_total");
                    @endphp
                    <div @class(['count-row', 'invalid' => $error]) role="group" aria-labelledby="{{ $key }}-label" data-stage="{{ $key }}" data-name="{{ mb_strtolower($stage->label()) }}">
                        <div class="count-name">
                            <strong id="{{ $key }}-label">{{ $stage->label() }}</strong>
                            @isset($hints[$key])<span class="muted">{{ $hints[$key] }}</span>@endisset
                        </div>
                        @foreach (['male' => ['L', $count->male], 'female' => ['P', $count->female], 'total' => ['Total', $count->total]] as $column => [$label, $value])
                            <div>
                                <label for="{{ $key }}_{{ $column }}">{{ $label }}</label>
                                <input type="number" min="0" step="1" inputmode="numeric" id="{{ $key }}_{{ $column }}" name="{{ $key }}_{{ $column }}" value="{{ old("{$key}_{$column}", $value) }}"
                                       aria-describedby="{{ $key }}-error" @if ($error) aria-invalid="true" @endif
                                       @if ($column === 'total') @readonly(! $totalsOnly) @else @disabled($totalsOnly) @endif>
                            </div>
                        @endforeach
                        <p class="field-error" id="{{ $key }}-error" aria-live="polite">{{ $error }}</p>
                    </div>
                @endforeach
            </div>
            <p class="muted">Kolom Total dihitung otomatis dari jumlah L dan P, kecuali pilihan isi total saja diaktifkan. Kosongkan tahapan yang jumlahnya belum diketahui.</p>
        </section>

        <section class="card" aria-labelledby="sertifikasi-heading">
            @if ($training->hasCertification())
                <div class="section-head">
                    <div class="row"><h2 id="sertifikasi-heading">Sertifikasi</h2><span class="badge">{{ $training->certification->label() }}</span></div>
                    <span class="muted">Jumlah total tanpa rincian L dan P</span>
                </div>
                <div class="counts counts-single">
                    @foreach (['certified' => ['Sertifikasi', 'Jumlah peserta yang mengikuti sertifikasi', $result->certified], 'competent' => ['Kompeten', null, $result->competent]] as $key => [$label, $hint, $value])
                        <div @class(['count-row', 'invalid' => $errors->has($key)])>
                            <div class="count-name"><label for="{{ $key }}">{{ $label }}</label>@if ($hint)<span class="muted">{{ $hint }}</span>@endif</div>
                            <input type="number" min="0" step="1" inputmode="numeric" id="{{ $key }}" name="{{ $key }}" value="{{ old($key, $value) }}" aria-describedby="{{ $key }}-error" @error($key) aria-invalid="true" @enderror>
                            <p class="field-error" id="{{ $key }}-error" aria-live="polite">{{ $errors->first($key) }}</p>
                        </div>
                    @endforeach
                    <div class="count-row">
                        <div class="count-name"><label for="not_competent">Belum kompeten</label></div>
                        <input type="number" id="not_competent" value="{{ $result->notCompetent() }}" readonly>
                    </div>
                </div>
                <div class="notice info" id="certified-notice" role="status" @if (! $result->hasMoreCertifiedThanPassed()) hidden @endif><x-icon name="info" />Peserta sertifikasi lebih banyak daripada yang lulus. Hasil tetap dapat disimpan.</div>
                <p class="muted">Belum kompeten dihitung otomatis dari peserta sertifikasi dikurangi kompeten.</p>
            @else
                <h2 id="sertifikasi-heading">Sertifikasi</h2>
                <p class="muted">Pelatihan ini tanpa sertifikasi.</p>
            @endif
        </section>
    </div>

    <div class="rates">
        @include('results.partials.rate', ['id' => 'pass-rate', 'title' => 'Persentase lulus', 'rate' => $result->passRate(), 'part' => $result->passed->total, 'whole' => $result->onboarded->total, 'text' => ':part lulus dari :whole onboarding'])
        @if ($training->hasCertification())
            @include('results.partials.rate', ['id' => 'certification-rate', 'title' => '% Sertifikasi', 'rate' => $result->certificationRate(), 'part' => $result->certified, 'whole' => $result->passed->total, 'text' => ':part peserta sertifikasi dari :whole lulus'])
            @include('results.partials.rate', ['id' => 'competence-rate', 'title' => '% Kompeten', 'rate' => $result->competenceRate(), 'part' => $result->competent, 'whole' => $result->certified, 'text' => ':part kompeten dari :whole peserta sertifikasi'])
        @endif
    </div>

    <div class="form-actions form-actions-sticky">
        <a class="btn btn-outline" href="{{ route('results.index') }}">Batal</a>
        <button type="submit" class="btn">Simpan hasil</button>
    </div>
</form>

<dialog class="modal" id="leave-dialog" aria-labelledby="leave-heading">
    <h2 id="leave-heading">Tinggalkan halaman tanpa menyimpan?</h2>
    <p>Perubahan yang sudah Anda isi akan hilang.</p>
    <div class="drawer-actions">
        <a class="btn btn-outline" id="leave-confirm" href="{{ route('results.index') }}">Tinggalkan</a>
        <button type="button" class="btn" id="leave-cancel">Tetap di halaman</button>
    </div>
</dialog>
@endsection
