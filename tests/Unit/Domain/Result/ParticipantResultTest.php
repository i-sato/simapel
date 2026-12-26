<?php

namespace Tests\Unit\Domain\Result;

use App\Domain\Result\HeadCount;
use App\Domain\Result\InvalidResult;
use App\Domain\Result\ParticipantResult;
use App\Domain\Result\ResultStage;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class ParticipantResultTest extends TestCase
{
    /**
     * @param  array{int|null, int|null}  $registered
     * @param  array{int|null, int|null}  $accepted
     * @param  array{int|null, int|null}  $onboarded
     * @param  array{int|null, int|null}  $passed
     */
    private function split(array $registered, array $accepted, array $onboarded, array $passed, ?int $certified = null, ?int $competent = null): ParticipantResult
    {
        return new ParticipantResult(
            false,
            HeadCount::split($registered[0], $registered[1], ResultStage::Registered),
            HeadCount::split($accepted[0], $accepted[1], ResultStage::Accepted),
            HeadCount::split($onboarded[0], $onboarded[1], ResultStage::Onboarded),
            HeadCount::split($passed[0], $passed[1], ResultStage::Passed),
            $certified,
            $competent,
        );
    }

    public function test_totals_and_percentages_are_calculated(): void
    {
        $result = $this->split([40, 11], [39, 11], [39, 11], [39, 11], 40, 36);

        $this->assertSame([51, 50, 50, 50], array_map(fn (ResultStage $stage): ?int => $result->count($stage)->total, ResultStage::cases()));
        $this->assertSame([100.0, 80.0, 90.0], [$result->passRate(), $result->certificationRate(), $result->competenceRate()]);
        $this->assertSame(4, $result->notCompetent());
        $this->assertTrue($result->isComplete(true));
        $this->assertFalse($result->withoutCertification()->isComplete(true));
        $this->assertTrue($result->withoutCertification()->isComplete(false));
    }

    public function test_zero_differs_from_not_filled(): void
    {
        $empty = ParticipantResult::empty();
        $zero = $this->split([0, 0], [0, 0], [0, 0], [0, 0]);

        $this->assertTrue($empty->isEmpty());
        $this->assertFalse($zero->isEmpty());
        $this->assertTrue($zero->isComplete(false));
        $this->assertFalse($zero->isSameAs($empty));
        $this->assertNull($zero->passRate());
        $this->assertNull($empty->passRate());
        $this->assertNull($empty->notCompetent());
    }

    public function test_more_certified_than_passed_is_only_flagged(): void
    {
        $this->assertTrue($this->split([10, 0], [10, 0], [10, 0], [8, 0], 9)->hasMoreCertifiedThanPassed());
        $this->assertFalse($this->split([10, 0], [10, 0], [10, 0], [8, 0], 8)->hasMoreCertifiedThanPassed());
    }

    /**
     * @return array<string, array{callable(self): mixed, string, string}>
     */
    public static function invalidResults(): array
    {
        return [
            'total lulus melebihi onboarding' => [fn (self $test) => $test->split([40, 11], [39, 11], [39, 11], [41, 11]), 'Jumlah lulus tidak boleh melebihi onboarding (50).', 'passed'],
            'L melebihi walau total cukup' => [fn (self $test) => $test->split([20, 20], [21, 10], [null, null], [null, null]), 'Jumlah diterima L tidak boleh melebihi pendaftar L (20).', 'accepted'],
            'pembanding melewati tahapan kosong' => [fn (self $test) => $test->split([10, 10], [null, null], [null, null], [11, 10]), 'Jumlah lulus tidak boleh melebihi pendaftar (20).', 'passed'],
            'hanya L' => [fn (self $test) => $test->split([10, null], [null, null], [null, null], [null, null]), 'Pendaftar: isi jumlah L dan P. Isi 0 bila tidak ada.', 'registered'],
            'negatif' => [fn () => HeadCount::totalOnly(-1, ResultStage::Passed), 'Lulus: isi dengan angka 0 sampai 1.000.000.', 'passed'],
            'kompeten melebihi peserta' => [fn (self $test) => $test->split([9, 0], [9, 0], [9, 0], [9, 0], 5, 6), 'Jumlah kompeten tidak boleh melebihi peserta sertifikasi (5).', 'competent'],
            'kompeten tanpa peserta' => [fn (self $test) => $test->split([9, 0], [9, 0], [9, 0], [9, 0], null, 0), 'Isi jumlah peserta sertifikasi lebih dahulu.', 'certified'],
        ];
    }

    /**
     * @param  callable(self): mixed  $create
     */
    #[DataProvider('invalidResults')]
    public function test_invalid_numbers_are_rejected_with_the_field(callable $create, string $message, string $field): void
    {
        try {
            $create($this);
            $this->fail('Jumlah yang salah seharusnya ditolak.');
        } catch (InvalidResult $invalid) {
            $this->assertSame([$message, $field], [$invalid->getMessage(), $invalid->field()]);
        }
    }

    public function test_totals_can_be_recorded_without_gender(): void
    {
        $total = HeadCount::totalOnly(50, ResultStage::Registered);

        $this->assertSame([null, null, 50], [$total->male, $total->female, $total->total]);
        $this->assertFalse(HeadCount::totalOnly(null, ResultStage::Registered)->isFilled());
    }
}
