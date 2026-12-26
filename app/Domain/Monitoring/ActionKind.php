<?php

declare(strict_types=1);

namespace App\Domain\Monitoring;

/**
 * Jenis tindakan. Menentukan kelompok dan isian yang dibuka.
 */
enum ActionKind
{
    case ReviewPlan;
    case RevisePlan;
    case CompleteParticipantLetters;
    case SendFacilitationLetter;
    case CompleteEvidence;
    case FillSyllabus;
    case FillReport;
    case RecordResult;

    public function group(): ActionGroup
    {
        return match ($this) {
            self::ReviewPlan, self::RevisePlan => ActionGroup::Plan,
            self::CompleteParticipantLetters => ActionGroup::ParticipantLetters,
            self::SendFacilitationLetter => ActionGroup::FacilitationLetter,
            self::CompleteEvidence, self::FillSyllabus, self::FillReport => ActionGroup::OtherEvidence,
            self::RecordResult => ActionGroup::Result,
        };
    }
}
