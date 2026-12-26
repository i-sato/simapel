<?php

namespace Tests\Unit\Domain\Accountability;

use App\Domain\Accountability\Completeness;
use App\Domain\Accountability\Evidence;
use App\Domain\Accountability\EvidenceKind;
use App\Domain\Accountability\EvidenceRequirement;
use App\Domain\Accountability\EvidenceScope;
use App\Domain\Accountability\EvidenceStatus;
use App\Domain\Accountability\InvalidEvidence;
use App\Domain\Accountability\ParticipantLetters;
use App\Domain\Accountability\StandardEvidence;
use App\Domain\Execution\DeliveryMode;
use App\Domain\Execution\LetterStatus;
use DateTimeImmutable;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class AccountabilityTest extends TestCase
{
    private const LINK = 'https://contoh.test/berkas';

    private function evidence(string $name, EvidenceKind $kind, ?string $url = null, ?int $trainingId = 7, EvidenceRequirement $requirement = EvidenceRequirement::Required, ?int $standardId = null): Evidence
    {
        return new Evidence(1, 3, $trainingId, $kind, $name, $requirement, 1, $url, standardId: $standardId);
    }

    /**
     * @return list<Evidence>
     */
    private function jepara(): array
    {
        return [
            $this->evidence('ST Panitia', EvidenceKind::Assignment, self::LINK, null),
            $this->evidence('Bukti katering', EvidenceKind::Catering, self::LINK, null),
            $this->evidence('Bukti penginapan', EvidenceKind::Lodging, null, null),
            $this->evidence('BA Peserta', EvidenceKind::Minutes, self::LINK),
            $this->evidence('SK Peserta', EvidenceKind::Decree),
            $this->evidence('ST Peserta', EvidenceKind::Assignment),
            $this->evidence('Laporan', EvidenceKind::Report, requirement: EvidenceRequirement::RequiredAfterFinish),
        ];
    }

    public function test_completeness_names_what_is_missing_and_counts_the_report_only_after_the_training(): void
    {
        $ongoing = Completeness::of(['Dinas Kominfo' => LetterStatus::Sent], self::LINK, $this->jepara(), trainingFinished: false);
        $finished = Completeness::of(['Dinas Kominfo' => LetterStatus::Sent], self::LINK, $this->jepara(), trainingFinished: true);

        $this->assertSame('5 dari 8 lengkap', $ongoing->label());
        $this->assertSame(['Bukti penginapan', 'SK Peserta', 'ST Peserta'], $ongoing->missing);
        $this->assertFalse($ongoing->isComplete());
        $this->assertSame('5 dari 9 lengkap', $finished->label());
        $this->assertSame('Laporan', $finished->missing[3]);
    }

    public function test_letter_is_only_counted_when_a_partner_receives_one(): void
    {
        $this->assertSame(['Silabus'], Completeness::of([], null, [], false)->missing);
        $this->assertTrue(Completeness::of([], self::LINK, [], false)->isComplete());
        $this->assertSame(['SPF'], Completeness::of(['Mitra A' => LetterStatus::Completed], self::LINK, [], false)->missing);
        $this->assertSame(['SPF Mitra B'], Completeness::of(['Mitra A' => LetterStatus::Sent, 'Mitra B' => LetterStatus::Draft], self::LINK, [], false)->missing);
        $this->assertSame('1 dari 1 lengkap', Completeness::of(['Mitra A' => LetterStatus::NotRequired], self::LINK, [], false)->label());
        $this->assertSame('2 dari 2 lengkap', Completeness::of(['Mitra A' => LetterStatus::NotRequired, 'Mitra B' => LetterStatus::Sent], self::LINK, [], false)->label());
    }

    public function test_waived_and_optional_evidence_is_not_counted(): void
    {
        $waived = $this->evidence('Bukti penginapan', EvidenceKind::Lodging, null, null)->waive(' Peserta tidak menginap ');
        $optional = $this->evidence('Foto', EvidenceKind::Other, requirement: EvidenceRequirement::Optional);

        $this->assertSame(EvidenceStatus::NotApplicable, $waived->status());
        $this->assertSame('Peserta tidak menginap', $waived->waiverReason);
        $this->assertFalse($waived->isBlank());
        $this->assertSame(1, Completeness::of([], self::LINK, [$waived, $optional], true)->total);
        $this->assertSame(EvidenceStatus::Missing, $waived->restore()->status());
    }

    public function test_out_of_order_participant_letters_are_only_noticed(): void
    {
        [, , , $minutes, $decree, $assignment] = $this->jepara();
        $filled = fn (Evidence $evidence): Evidence => $evidence->describe($evidence->name, $evidence->kind, true, self::LINK, null);
        $blankMinutes = $this->evidence('BA Peserta', EvidenceKind::Minutes);

        $this->assertNull(ParticipantLetters::notice([$minutes, $decree, $assignment]));
        $this->assertNull(ParticipantLetters::notice([$blankMinutes, $decree, $assignment]));
        $this->assertSame('SK Peserta sudah ada, BA Peserta belum ada.', ParticipantLetters::notice([$blankMinutes, $filled($decree), $assignment]));
        $this->assertSame('ST Peserta sudah ada, BA Peserta dan SK Peserta belum ada.', ParticipantLetters::notice([$blankMinutes, $decree, $filled($assignment)]));
        $this->assertNull(ParticipantLetters::notice([$blankMinutes->waive('Tidak perlu'), $filled($decree)]));
        $this->assertSame([1, 2, 3], array_keys(ParticipantLetters::steps($this->jepara())));
        $this->assertSame('ST Peserta', ParticipantLetters::steps($this->jepara())[3]->name);
    }

    public function test_standard_evidence_keeps_its_kind_and_requirement_and_cannot_be_removed(): void
    {
        $standard = $this->evidence('BA Peserta', EvidenceKind::Minutes, standardId: 4)->describe('BA  Peserta DTA', EvidenceKind::Other, false, self::LINK, new DateTimeImmutable('2026-05-04'));
        $custom = $this->evidence('Foto', EvidenceKind::Other)->describe('Laporan foto', EvidenceKind::Report, true, null, null);

        $this->assertSame(['BA Peserta DTA', EvidenceKind::Minutes, EvidenceRequirement::Required], [$standard->name, $standard->kind, $standard->requirement]);
        $this->assertSame(EvidenceRequirement::RequiredAfterFinish, $custom->requirement);
        $custom->ensureRemovable();
        $this->assertInvalid('evidence', $standard->ensureRemovable(...));
    }

    public function test_standard_list_decides_what_each_mode_gets(): void
    {
        $catering = new StandardEvidence(2, 'Bukti katering', EvidenceKind::Catering, EvidenceScope::Execution, EvidenceRequirement::Required, null, 2);

        $this->assertSame(2, $catering->copyFor(DeliveryMode::Onsite, 9, null)?->standardId);
        $this->assertNull($catering->copyFor(DeliveryMode::Online, 9, null));
        $this->assertNull($catering->copyFor(DeliveryMode::SelfPaced, 9, null));
    }

    public function test_invalid_input_names_its_field(): void
    {
        $evidence = $this->evidence('Foto', EvidenceKind::Other);

        $this->assertInvalid('name', fn () => $evidence->describe(' ', EvidenceKind::Other, true, null, null));
        $this->assertInvalid('url', fn () => $evidence->describe('Foto', EvidenceKind::Other, true, 'http://contoh.test', null));
        $this->assertInvalid('reason', fn () => $evidence->waive('  '));
        $this->assertInvalid('position', fn () => new StandardEvidence(null, 'Foto', EvidenceKind::Other, EvidenceScope::Training, null, null, 0));
    }

    /**
     * @return iterable<string, array{list<\BackedEnum>, list<string>}>
     */
    public static function labels(): iterable
    {
        yield 'jenis' => [EvidenceKind::cases(), ['ST', 'SK', 'BA', 'Katering', 'Penginapan', 'Laporan', 'Lainnya']];
        yield 'cakupan' => [EvidenceScope::cases(), ['Pelaksanaan', 'Pelatihan']];
        yield 'sifat' => [EvidenceRequirement::cases(), ['Wajib', 'Wajib setelah selesai', 'Opsional']];
        yield 'status' => [EvidenceStatus::cases(), ['Ada', 'Belum ada', 'Tidak berlaku']];
    }

    /**
     * @param  list<EvidenceKind|EvidenceScope|EvidenceRequirement|EvidenceStatus>  $cases
     * @param  list<string>  $expected
     */
    #[DataProvider('labels')]
    public function test_labels(array $cases, array $expected): void
    {
        $this->assertSame($expected, array_map(fn ($case): string => $case->label(), $cases));
    }

    private function assertInvalid(string $field, callable $action): void
    {
        try {
            $action();
        } catch (InvalidEvidence $invalid) {
            $this->assertSame($field, $invalid->field());

            return;
        }

        $this->fail("Seharusnya ditolak pada {$field}.");
    }
}
