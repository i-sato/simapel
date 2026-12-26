<?php

namespace Tests\Unit\Domain\Result;

use App\Domain\Result\HeadCount;
use App\Domain\Result\ParticipantResult;
use App\Domain\Result\ResultStage;
use App\Domain\Result\ResultTotals;
use PHPUnit\Framework\TestCase;

final class ResultTotalsTest extends TestCase
{
    private function split(int $male, int $female, int $passedMale): ParticipantResult
    {
        $count = fn (ResultStage $stage, int $men): HeadCount => HeadCount::split($men, $female, $stage);

        return new ParticipantResult(false, $count(ResultStage::Registered, $male), $count(ResultStage::Accepted, $male), $count(ResultStage::Onboarded, $male), $count(ResultStage::Passed, $passedMale));
    }

    public function test_rate_comes_from_the_totals_not_the_average(): void
    {
        $totals = new ResultTotals([$this->split(90, 0, 90), $this->split(10, 0, 0)]);

        $this->assertSame(90.0, $totals->passRate());
        $this->assertSame(100, $totals->count(ResultStage::Onboarded));
        $this->assertSame([90, 0], $totals->genders(ResultStage::Passed));
    }

    public function test_gender_detail_is_hidden_when_one_result_only_has_totals(): void
    {
        $totalOnly = new ParticipantResult(true, ...array_map(fn (ResultStage $stage): HeadCount => HeadCount::totalOnly(20, $stage), ResultStage::cases()));
        $totals = new ResultTotals([$this->split(5, 5, 5), $totalOnly]);

        $this->assertNull($totals->genders(ResultStage::Registered));
        $this->assertSame(30, $totals->count(ResultStage::Registered));
    }

    public function test_no_result_is_not_zero(): void
    {
        $totals = new ResultTotals([]);

        $this->assertTrue($totals->isEmpty());
        $this->assertNull($totals->count(ResultStage::Passed));
        $this->assertNull($totals->genders(ResultStage::Passed));
        $this->assertNull($totals->passRate());
    }
}
