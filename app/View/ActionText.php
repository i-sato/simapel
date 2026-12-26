<?php

namespace App\View;

use App\Domain\Monitoring\Action;
use App\Domain\Monitoring\ActionKind;
use App\Domain\Monitoring\Urgency;
use App\Domain\Monitoring\WorkingDays;
use App\Models\ExecutionRecord;
use App\Models\TrainingRecord;
use Carbon\CarbonImmutable;

/**
 * Teks dan tautan satu tindakan pada panel lonceng dan dasbor.
 */
final readonly class ActionText
{
    private function __construct(
        public string $title,
        public string $detail,
        public string $button,
        public string $url,
        public ?string $label,
    ) {}

    public static function of(Action $action, ExecutionRecord $execution): self
    {
        $training = $action->trainingId === null ? null : $execution->trainings->find($action->trainingId);

        return new self(
            self::title($action),
            implode(' · ', array_filter([self::subject($action, $execution, $training), self::timing($action, $training)])),
            self::button($action),
            self::url($action),
            $action->urgency?->label(),
        );
    }

    private static function title(Action $action): string
    {
        return match ($action->kind) {
            ActionKind::ReviewPlan => 'Rencana menunggu penetapan',
            ActionKind::RevisePlan => 'Rencana dikembalikan',
            ActionKind::SendFacilitationLetter => 'SPF belum terkirim',
            ActionKind::FillReport => 'Tautan laporan pelatihan belum diisi',
            ActionKind::RecordResult => 'Hasil peserta belum diisi',
            ActionKind::CompleteParticipantLetters, ActionKind::CompleteEvidence, ActionKind::FillSyllabus => ListText::joinSharingLastWord($action->missing).' belum ada',
        };
    }

    private static function subject(Action $action, ExecutionRecord $execution, ?TrainingRecord $training): string
    {
        return match (true) {
            $training !== null => $training->title().', '.$execution->location,
            $action->kind === ActionKind::CompleteEvidence, $action->kind === ActionKind::FillReport => $execution->location.', seluruh pelaksanaan',
            default => $execution->location,
        };
    }

    /**
     * Bukti berlabel menyebut hari mulainya; tindakan lain menyebut periode atau tanggal selesainya.
     */
    private static function timing(Action $action, ?TrainingRecord $training): string
    {
        if ($action->urgency === null || $action->startsOn === null) {
            return match (true) {
                $training?->ends_on !== null && in_array($action->kind, [ActionKind::RecordResult, ActionKind::FillReport], true) => 'Selesai '.$training->ends_on->translatedFormat('j F Y'),
                $training === null && $action->startsOn !== null => 'Mulai '.CarbonImmutable::instance($action->startsOn)->translatedFormat('j F Y'),
                default => '',
            };
        }

        $today = CarbonImmutable::today();
        $start = CarbonImmutable::instance($action->startsOn);

        if ($action->urgency === Urgency::Started) {
            $text = $start->isSameDay($today) ? 'Dimulai hari ini' : 'Dimulai '.$start->translatedFormat('j F Y');
        } else {
            $days = WorkingDays::until($today, $start);
            // Pelatihan pada akhir pekan dapat dimulai sebelum hari kerja berikutnya.
            $text = 'Mulai '.$start->translatedFormat('l, j F Y').($days === 0 ? '' : ", {$days} hari kerja lagi");
        }

        return $action->registrationClosesOn === null ? $text : $text.'. Pendaftaran tutup '
            .($today->isSameDay($action->registrationClosesOn) ? 'hari ini' : CarbonImmutable::instance($action->registrationClosesOn)->translatedFormat('j F Y')).'.';
    }

    private static function button(Action $action): string
    {
        return match ($action->kind) {
            ActionKind::ReviewPlan => 'Tinjau rencana',
            ActionKind::RevisePlan => 'Perbaiki rencana',
            ActionKind::SendFacilitationLetter => 'Perbarui SPF',
            ActionKind::RecordResult => 'Isi hasil',
            ActionKind::FillReport, ActionKind::FillSyllabus => 'Isi tautan',
            ActionKind::CompleteParticipantLetters, ActionKind::CompleteEvidence => 'Lengkapi bukti',
        };
    }

    /**
     * Membuka isian pertama yang kurang.
     */
    private static function url(Action $action): string
    {
        $detail = fn (array $query = []): string => route('executions.show', array_filter([$action->executionId, 'pelatihan' => $action->trainingId, ...$query]));

        return match ($action->kind) {
            ActionKind::ReviewPlan => $detail(),
            ActionKind::RevisePlan => route('executions.edit', $action->executionId),
            ActionKind::SendFacilitationLetter => $detail(['spf' => $action->subjectId]),
            ActionKind::FillSyllabus => $detail(['panel' => 'silabus']),
            ActionKind::RecordResult => route('results.edit', (int) $action->trainingId),
            ActionKind::CompleteParticipantLetters, ActionKind::CompleteEvidence, ActionKind::FillReport => $detail(['panel' => 'ubah-bukti', 'bukti' => $action->subjectId]),
        };
    }
}
