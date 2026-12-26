@extends('layouts.app')

@section('title', $employee->name)

@use(App\Domain\Execution\PlanStatus)
@use(App\View\PeriodText)

@section('content')
<a class="back-link" href="{{ route('employees.index') }}"><x-icon name="arrow-back" />Kembali ke Pegawai</a>
<div class="page-head">
    <div>
        <h1>{{ $employee->name }}</h1>
        <p>NIP: {{ $employee->maskedNip() }}@if ($employee->jabatan) · {{ $employee->jabatan }}@endif</p>
        <span @class(['badge', 'success' => $employee->is_active])>{{ $employee->is_active ? 'Aktif' : 'Tidak aktif' }}</span>
    </div>
    <a class="btn btn-outline" href="{{ route('employees.edit', $employee) }}">Ubah data pegawai</a>
</div>

<section class="card" aria-labelledby="kepanitiaan-heading">
    <h2 id="kepanitiaan-heading">Kepanitiaan{{ $year ? ' '.$year->label() : '' }}</h2>
    @foreach ($groups as $group)
        @php($executions = $assignments->get($group->value, collect()))
        <div class="assignment-group">
            <h3 id="kelompok-{{ $group->value }}">{{ $group->label() }}</h3>
            @if ($executions->isEmpty())
                <p class="muted">Belum ada penugasan</p>
            @else
                <div class="table-wrap">
                    <table aria-labelledby="kelompok-{{ $group->value }}">
                        <thead><tr><th scope="col">Tanggal periode</th><th scope="col">Lokasi</th><th scope="col">Mode</th><th scope="col">Pelatihan</th><th scope="col">Status</th></tr></thead>
                        <tbody>
                            @foreach ($executions as $execution)
                                <tr>
                                    <td>{{ PeriodText::of($execution->period()) }}</td>
                                    <td><a href="{{ route('executions.show', $execution) }}">{{ $execution->location }}</a></td>
                                    <td>{{ $execution->delivery_mode->label() }}</td>
                                    <td>{{ $execution->trainings->map->title()->implode(', ') }}</td>
                                    <td>
                                        @if ($execution->trainings->every(fn ($training) => $training->cancelled_at !== null))
                                            <span class="badge">Dibatalkan</span>
                                        @else
                                            <x-status-badge :status="$group" />
                                        @endif
                                        @if ($execution->plan_status !== PlanStatus::Approved)
                                            <span class="muted">Rencana: {{ $execution->plan_status->label() }}</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    @endforeach
</section>
@endsection
