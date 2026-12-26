@extends('layouts.app')

@section('title', 'Dasbor')

@section('content')
<div class="page-head">
    <div>
        <h1>Dasbor</h1>
        <p>Pencatatan pelaksanaan dan pelatihan belum tersedia pada versi ini.</p>
    </div>
</div>

@can('manage-organization')
    <section class="card card-narrow" aria-labelledby="mulai-heading">
        <h2 id="mulai-heading">Siapkan data dasar</h2>
        <ol class="steps">
            @foreach ([
                ['url' => route('partners.index'), 'label' => 'Tambah mitra', 'note' => 'Diperlukan sebagai penerima SPF.', 'done' => $hasPartners],
                ['url' => route('employees.index'), 'label' => 'Tambah pegawai untuk panitia', 'note' => 'Pegawai dipilih saat menyusun panitia.', 'done' => $hasEmployees],
            ] as $step)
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
