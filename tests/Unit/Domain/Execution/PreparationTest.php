<?php

namespace Tests\Unit\Domain\Execution;

use App\Domain\Execution\DeliveryMode;
use App\Domain\Execution\Enrolment;
use App\Domain\Execution\Execution;
use App\Domain\Execution\FacilitationLetter;
use App\Domain\Execution\Instructor;
use App\Domain\Execution\InvalidExecution;
use App\Domain\Execution\LetterStatus;
use App\Domain\Execution\Logistics;
use App\Domain\Execution\RegionTarget;
use App\Domain\Execution\RegistrationWave;
use App\Domain\Execution\Training;
use App\Domain\Execution\TrainingLevel;
use App\Domain\Execution\TrainingStatus;
use App\Domain\Shared\DateRange;
use App\Domain\Shared\WorkRegion;
use DateTimeImmutable;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class PreparationTest extends TestCase
{
    #[DataProvider('statuses')]
    public function test_status_shows_registration_until_the_training_starts(string $today, TrainingStatus $expected, bool $open): void
    {
        $dates = $this->range('2026-06-08', '2026-06-12');
        $waves = [$this->range('2026-05-04', '2026-05-15'), $this->range('2026-06-01', '2026-06-09')];
        $day = new DateTimeImmutable($today);

        $this->assertSame($expected, Training::statusOn($day, $dates, false, $waves));
        $this->assertSame($open, Training::isRegistrationOpen($day, $waves));
        $this->assertSame(TrainingStatus::Cancelled, Training::statusOn($day, $dates, true, $waves));
    }

    /**
     * @return array<string, array{string, TrainingStatus, bool}>
     */
    public static function statuses(): array
    {
        return [
            'sebelum gelombang pertama' => ['2026-05-03', TrainingStatus::Upcoming, false],
            'hari pertama gelombang' => ['2026-05-04', TrainingStatus::Registration, true],
            'hari terakhir gelombang' => ['2026-05-15 23:59', TrainingStatus::Registration, true],
            'di antara dua gelombang' => ['2026-05-20', TrainingStatus::Upcoming, false],
            'gelombang melewati tanggal mulai' => ['2026-06-09', TrainingStatus::Ongoing, true],
            'gelombang sudah tutup' => ['2026-06-10', TrainingStatus::Ongoing, false],
            'selesai' => ['2026-06-13', TrainingStatus::Finished, false],
        ];
    }

    public function test_undated_training_can_already_open_registration(): void
    {
        $this->assertSame(TrainingStatus::Registration, Training::statusOn(new DateTimeImmutable('2026-05-05'), null, false, [$this->range('2026-05-04', '2026-05-15')]));
    }

    public function test_waves_are_ordered_and_admins_are_unique(): void
    {
        $later = new RegistrationWave($this->range('2026-06-01', '2026-06-05'));
        $first = new RegistrationWave($this->range('2026-05-04', '2026-05-15'), ' https://contoh.test/daftar ');
        $training = new Training(null, 1, 1, 'VD', TrainingLevel::Basic, enrolment: new Enrolment(waves: [$later, $first]), adminIds: [7, 3, 7]);

        $this->assertSame([$first, $later], $training->enrolment->waves);
        $this->assertSame('https://contoh.test/daftar', $first->url);
        $this->assertSame([3, 7], $training->adminIds);
        $this->assertSame([3, 7], $training->withCancelled(true)->adminIds);
        $this->assertSame($training->enrolment, $training->withCancelled(true)->enrolment);
    }

    #[DataProvider('invalidValues')]
    public function test_invalid_values_point_to_their_field(callable $make, string $field): void
    {
        try {
            $make();
            $this->fail('Isian tidak valid seharusnya ditolak.');
        } catch (InvalidExecution $exception) {
            $this->assertSame($field, $exception->field());
        }
    }

    /**
     * @return array<string, array{callable(): object, string}>
     */
    public static function invalidValues(): array
    {
        $day = new DateTimeImmutable('2026-05-04');

        return [
            'gelombang tanpa tanggal buka' => [fn () => RegistrationWave::between(null, $day, null), 'opens_on'],
            'gelombang tanpa tanggal tutup' => [fn () => RegistrationWave::between($day, null, null), 'closes_on'],
            'gelombang terbalik' => [fn () => RegistrationWave::between($day, $day->modify('-1 day'), null), 'closes_on'],
            'tautan gelombang tanpa https' => [fn () => RegistrationWave::between($day, $day, 'http://contoh.test'), 'url'],
            'kuota nol' => [fn () => new Enrolment(quota: 0), 'registration_quota'],
            'tautan peserta javascript' => [fn () => new Enrolment(participantListUrl: 'javascript:alert(1)'), 'participant_list_url'],
            'wilayah kosong' => [fn () => new RegionTarget(' ', 5), 'area'],
            'target wilayah kosong' => [fn () => new RegionTarget('DIY', null), 'participants'],
            'target wilayah nol' => [fn () => new RegionTarget('DIY', 0), 'participants'],
            'pengajar tanpa nama' => [fn () => new Instructor(null, 'Kampus Uji'), 'name'],
            'institusi terlalu panjang' => [fn () => new Instructor('Pengajar Uji', str_repeat('a', 151)), 'institution'],
            'panitia daerah negatif' => [fn () => new Logistics(localCommitteeCount: -1), 'local_committee_count'],
            'tempat terlalu panjang' => [fn () => new Logistics(trainingVenue: str_repeat('a', 151)), 'training_venue'],
            'tautan SPF rusak' => [fn () => new FacilitationLetter(1, url: 'https://'), 'letter_url'],
        ];
    }

    public function test_logistics_are_kept_only_for_onsite_executions(): void
    {
        $logistics = new Logistics('Gedung  Uji', '', 0, 'Katering Uji', null);
        $this->assertSame('Gedung Uji', $logistics->trainingVenue);
        $this->assertNull($logistics->openingVenue);

        $this->assertSame($logistics, $this->execution(DeliveryMode::Onsite, $logistics)->logistics);
        $this->assertEquals(new Logistics, $this->execution(DeliveryMode::Online, $logistics)->logistics);
    }

    public function test_replacing_partners_keeps_letters_and_protects_the_started_ones(): void
    {
        $execution = $this->execution(letters: [new FacilitationLetter(1), new FacilitationLetter(2, LetterStatus::Draft)]);

        $revised = $this->revise($execution, [3, 2, 3]);
        $this->assertSame([2, 3], array_column($revised->letters, 'partnerId'));
        $this->assertSame(LetterStatus::Draft, $revised->letter(2)->status);
        $this->assertFalse($revised->hasSameContentAs($execution));

        $this->expectExceptionMessage('Mitra yang SPF-nya sudah dikerjakan tidak dapat dilepas.');
        $this->revise($execution, [1]);
    }

    public function test_letter_with_only_a_link_counts_as_started(): void
    {
        $this->assertTrue(new FacilitationLetter(1, url: 'https://contoh.test/spf')->isStarted());
        $this->assertFalse(new FacilitationLetter(1, creatorId: 4)->isStarted());
        $this->assertFalse(new FacilitationLetter(1, LetterStatus::NotRequired)->isStarted());
        $this->assertTrue(new FacilitationLetter(1, LetterStatus::NotRequired, url: 'https://contoh.test/spf')->isStarted());
    }

    public function test_submission_keeps_letters_committee_and_logistics(): void
    {
        $day = $this->range('2026-06-08', '2026-06-08');
        $draft = new Execution(
            1, 1, 'Kab. Uji', DeliveryMode::Onsite, [new Training(1, 1, 1, 'VD', TrainingLevel::Basic, dates: $day)],
            region: WorkRegion::Diy, period: $day, letters: [new FacilitationLetter(1)], committeeIds: [5], logistics: new Logistics('Gedung Uji'),
        );

        $approved = $draft->submit()->approve();
        $this->assertTrue($approved->hasSameContentAs($draft));

        $sent = $approved->updateLetter(new FacilitationLetter(1, LetterStatus::Sent));
        $this->assertSame(LetterStatus::Sent, $sent->letter(1)->status);
        $this->assertSame([5], $sent->committeeIds);
    }

    public function test_every_letter_status_has_a_label(): void
    {
        $this->assertSame(['Belum dibuat', 'Draft', 'Selesai', 'Terkirim', 'Tidak diperlukan'], array_map(fn (LetterStatus $status): string => $status->label(), LetterStatus::cases()));
    }

    /**
     * @param  list<FacilitationLetter>  $letters
     */
    private function execution(DeliveryMode $mode = DeliveryMode::Onsite, Logistics $logistics = new Logistics, array $letters = []): Execution
    {
        return new Execution(1, 1, 'Kab. Uji', $mode, [new Training(1, 1, 1, 'VD', TrainingLevel::Basic)], letters: $letters, logistics: $logistics);
    }

    /**
     * @param  array<int, int>  $partnerIds
     */
    private function revise(Execution $execution, array $partnerIds): Execution
    {
        return $execution->revise(1, 'Kab. Uji', DeliveryMode::Onsite, $execution->trainings, null, null, null, $partnerIds);
    }

    private function range(string $start, string $end): DateRange
    {
        return new DateRange(new DateTimeImmutable($start), new DateTimeImmutable($end));
    }
}
