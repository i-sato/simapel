@props(['status'])
@php
    $tone = match ($status) {
        \App\Domain\Execution\PlanStatus::Approved, \App\Domain\Execution\TrainingStatus::Finished, \App\Domain\FiscalYear\FiscalYearStatus::Active => 'success',
        \App\Domain\Execution\PlanStatus::Submitted, \App\Domain\Execution\TrainingStatus::Ongoing => 'primary',
        \App\Domain\Execution\PlanStatus::Returned => 'warning',
        default => null,
    };
@endphp
<span @class(['badge', $tone])>{{ $status->label() }}</span>
