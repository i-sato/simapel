<?php

namespace Tests\Unit\Domain\Execution;

use App\Domain\Execution\Certification;
use App\Domain\Execution\DeliveryMode;
use App\Domain\Execution\InvalidExecution;
use App\Domain\Execution\PlanStatus;
use App\Domain\Execution\SelectionFlow;
use App\Domain\Execution\Training;
use App\Domain\Execution\TrainingAudience;
use App\Domain\Execution\TrainingLevel;
use App\Domain\Execution\TrainingMethod;
use App\Domain\Execution\TrainingStatus;
use App\Domain\Execution\TrainingTerms;
use App\Domain\Execution\TrainingZoning;
use App\Domain\Shared\DateRange;
use DateTimeImmutable;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class TrainingTest extends TestCase
{
    #[DataProvider('statuses')]
    public function test_status_follows_the_dates(string $today, bool $cancelled, TrainingStatus $expected): void
    {
        $dates = new DateRange(new DateTimeImmutable('2026-05-04'), new DateTimeImmutable('2026-05-07'));

        $this->assertSame($expected, Training::statusOn(new DateTimeImmutable($today), $dates, $cancelled));
    }

    /**
     * @return array<string, array{string, bool, TrainingStatus}>
     */
    public static function statuses(): array
    {
        return [
            'sehari sebelum mulai' => ['2026-05-03 23:59', false, TrainingStatus::Upcoming],
            'hari pertama' => ['2026-05-04 00:00', false, TrainingStatus::Ongoing],
            'hari terakhir' => ['2026-05-07 23:59', false, TrainingStatus::Ongoing],
            'sehari sesudahnya' => ['2026-05-08 00:00', false, TrainingStatus::Finished],
            'dibatalkan' => ['2026-05-05', true, TrainingStatus::Cancelled],
        ];
    }

    public function test_training_without_dates_is_upcoming(): void
    {
        $this->assertSame(TrainingStatus::Upcoming, Training::statusOn(new DateTimeImmutable, null, false));
    }

    /**
     * @param  array<string, mixed>  $values
     */
    #[DataProvider('invalidValues')]
    public function test_rejects_invalid_values_on_their_field(array $values, string $field): void
    {
        try {
            new Training(...['id' => null, 'academyId' => 1, 'theme' => 'VD', 'level' => TrainingLevel::Basic, ...$values]);
            $this->fail('Isian tidak valid seharusnya ditolak.');
        } catch (InvalidExecution $exception) {
            $this->assertSame($field, $exception->field());
        }
    }

    /**
     * @return array<string, array{array<string, mixed>, string}>
     */
    public static function invalidValues(): array
    {
        return [
            'tema kosong' => [['theme' => '  '], 'theme'],
            'batch nol' => [['batch' => 0], 'batch'],
            'target nol' => [['targetParticipants' => 0], 'target_participants'],
            'JP nol' => [['hours' => 0], 'training_hours'],
            'tautan tanpa https' => [['syllabusUrl' => 'http://contoh.test/silabus'], 'syllabus_url'],
            'tautan rusak' => [['syllabusUrl' => 'https://'], 'syllabus_url'],
            'tautan terlalu panjang' => [['syllabusUrl' => 'https://contoh.test/'.str_repeat('a', 500)], 'syllabus_url'],
        ];
    }

    public function test_certification_body_is_kept_only_with_a_certification(): void
    {
        $this->assertNull((new TrainingTerms(certificationBody: 'LSP Uji'))->certificationBody);
        $this->assertSame('LSP Uji', (new TrainingTerms(certification: Certification::Skkni, certificationBody: ' LSP Uji '))->certificationBody);

        $this->expectException(InvalidExecution::class);
        new TrainingTerms(certification: Certification::Skkni, certificationBody: str_repeat('a', 151));
    }

    public function test_every_option_has_a_label(): void
    {
        $options = [
            ...DeliveryMode::cases(), ...PlanStatus::cases(), ...TrainingStatus::cases(), ...TrainingLevel::cases(),
            ...TrainingMethod::cases(), ...TrainingAudience::cases(), ...TrainingZoning::cases(), ...SelectionFlow::cases(), ...Certification::cases(),
        ];

        foreach ($options as $option) {
            $this->assertNotSame('', $option->label());
        }
    }
}
