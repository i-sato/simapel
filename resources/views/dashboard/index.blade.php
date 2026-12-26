@extends('layouts.app')

@section('title', 'Dasbor')

@section('content')
<div class="page-head">
    <div>
        <h1>Dasbor</h1>
        <p>Ringkasan jadwal dan tindakan belum tersedia pada versi ini.</p>
    </div>
</div>

@can('manage-organization')
    @if ($inactiveYear)
        <div class="notice warning"><x-icon name="warning" /><div>{{ $inactiveYear->label() }} belum aktif. Periksa akademinya, lalu aktifkan. <a href="{{ route('fiscal-years.index', ['ta' => $inactiveYear->id]) }}">Periksa {{ $inactiveYear->label() }}</a></div></div>
    @endif

    @php($steps = [
        ['url' => route('fiscal-years.index'), 'label' => 'Siapkan tahun anggaran dan akademi', 'note' => 'Pilihan akademi mengikuti tahun anggarannya.', 'done' => $hasAcademies],
        ['url' => route('partners.index'), 'label' => 'Tambah mitra', 'note' => 'Diperlukan sebagai penerima SPF.', 'done' => $hasPartners],
        ['url' => route('employees.index'), 'label' => 'Tambah pegawai untuk panitia', 'note' => 'Pegawai dipilih saat menyusun panitia.', 'done' => $hasEmployees],
        ['url' => route('executions.create'), 'label' => 'Tambah pelaksanaan', 'note' => 'Buat periode dan lokasi beserta daftar pelatihan di dalamnya.', 'done' => $hasExecutions],
    ])
    @unless (collect($steps)->every('done'))
        <section class="card card-narrow" aria-labelledby="mulai-heading">
            <h2 id="mulai-heading">Mulai dari pelaksanaan pertama</h2>
            <ol class="steps">
                @foreach ($steps as $step)
                    <li>
                        <a class="step" href="{{ $step['url'] }}">
                            <span @class(['step-mark', 'done' => $step['done']]) aria-hidden="true">@if ($step['done'])<x-icon name="check-circle" />@else{{ $loop->iteration }}@endif</span>
                            <span class="step-body">{{ $step['label'] }}<span class="muted">{{ $step['note'] }}</span></span>
                            @if ($step['done'])<span class="badge success">Selesai</span>@endif
                            <x-icon name="chevron-right" />
                        </a>
                    </li>
                @endforeach
            </ol>
        </section>
    @endunless
@endcan

<section class="card card-narrow" aria-labelledby="akun-heading">
    <h2 id="akun-heading">Akun Anda</h2>
    <dl class="facts">
        <dt>Nama</dt><dd>{{ $user->name }}</dd>
        <dt>NIP</dt><dd>{{ $user->maskedNip() }}</dd>
        <dt>Peran</dt><dd>{{ $user->role->label() }}</dd>
        <dt>Kata sandi terakhir diganti</dt><dd>{{ $user->password_changed_at?->translatedFormat('j F Y, H:i') ?? 'Belum pernah diganti' }}</dd>
    </dl>
    <a class="btn btn-outline" href="{{ route('account.password.edit') }}">Ganti kata sandi</a>
</section>
@endsection
