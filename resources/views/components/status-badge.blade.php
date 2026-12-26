@props(['status'])
@php
    $tone = match ($status) {
        \App\Domain\Execution\PlanStatus::Approved, \App\Domain\Execution\TrainingStatus::Finished, \App\Domain\FiscalYear\FiscalYearStatus::Active,
        \App\Domain\Execution\LetterStatus::Sent, \App\Domain\Accountability\EvidenceStatus::Available => 'success',
        \App\Domain\Execution\PlanStatus::Submitted, \App\Domain\Execution\TrainingStatus::Ongoing,
        \App\Domain\Execution\TrainingStatus::Registration, \App\Domain\Execution\LetterStatus::Completed => 'primary',
        \App\Domain\Execution\PlanStatus::Returned, \App\Domain\Accountability\EvidenceStatus::Missing => 'warning',
        default => null,
    };
@endphp
<span @class(['badge', $tone])>{{ $status->label() }}</span>
