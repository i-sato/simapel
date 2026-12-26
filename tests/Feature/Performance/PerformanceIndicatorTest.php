<?php

namespace Tests\Feature\Performance;

use App\Domain\Execution\Certification;
use App\Domain\Execution\DeliveryMode;
use App\Domain\Execution\PlanStatus;
use App\Domain\Execution\SelectionFlow;
use App\Domain\Execution\TrainingAudience;
use App\Domain\Execution\TrainingLevel;
use App\Domain\Execution\TrainingMethod;
use App\Domain\Execution\TrainingZoning;
use App\Domain\FiscalYear\FiscalYearStatus;
use App\Models\AcademyRecord;
use App\Models\ExecutionRecord;
use App\Models\FiscalYearRecord;
use App\Models\PerformanceIndicatorRecord;
use App\Models\TrainingRecord;
use App\Models\TrainingResultRecord;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Support\Themes;
use Tests\TestCase;

final class PerformanceIndicatorTest extends TestCase
{
    use RefreshDatabase;

    private const FORM = ['name' => 'Indikator uji', 'academy_id' => '', 'unit' => 'orang', 'target' => '200', 'realization' => '50', 'data_date' => '2026-06-30'];

    private FiscalYearRecord $year;

    private AcademyRecord $dta;

    private AcademyRecord $gta;

    protected function setUp(): void
    {
        parent::setUp();
        $this->travelTo('2026-07-01 09:00');
        $this->year = FiscalYearRecord::query()->create(['year' => 2026, 'status' => FiscalYearStatus::Active]);
        $this->dta = AcademyRecord::query()->create(['fiscal_year_id' => $this->year->id, 'code' => 'DTA']);
        $this->gta = AcademyRecord::query()->create(['fiscal_year_id' => $this->year->id, 'code' => 'GTA']);
        $this->actingAs(User::factory()->superAdmin()->create());
    }

    private function recordResult(AcademyRecord $academy, int $onboarded, int $passed, bool $cancelled = false): void
    {
        $execution = ExecutionRecord::query()->create([
            'fiscal_year_id' => $this->year->id, 'location' => 'Kab. Uji', 'delivery_mode' => DeliveryMode::Onsite, 'plan_status' => PlanStatus::Approved,
        ]);
        $training = TrainingRecord::query()->create([
            'execution_id' => $execution->id, 'academy_id' => $academy->id, 'theme_id' => Themes::id('Tema'), 'level' => TrainingLevel::Basic,
            'method' => TrainingMethod::SelfManaged, 'audience' => TrainingAudience::General, 'zoning' => TrainingZoning::WorkRegion,
            'selection_flow' => SelectionFlow::Administration, 'certification' => Certification::None,
            'starts_on' => '2026-05-11', 'ends_on' => '2026-05-15', 'cancelled_at' => $cancelled ? now() : null,
        ]);
        TrainingResultRecord::query()->create(['training_id' => $training->id, 'totals_only' => true, 'onboarded_total' => $onboarded, 'passed_total' => $passed]);
    }

    public function test_indicator_is_added_changed_and_deleted(): void
    {
        $this->get('/performance-indicators')->assertOk()->assertSeeText('Target PK 2026 belum diisi.');
        $this->post('/performance-indicators', self::FORM)->assertRedirect('/performance-indicators');
        $this->get('/performance-indicators')->assertSeeText('200 orang')->assertSeeText('50 orang')->assertSeeText('25%')->assertSeeText('30 Juni 2026');

        $indicator = PerformanceIndicatorRecord::query()->sole();
        $this->get("/performance-indicators?ubah={$indicator->id}")->assertSee('Ubah indikator')->assertSee('value="200"', false);
        $this->put("/performance-indicators/{$indicator->id}", [...self::FORM, 'academy_id' => $this->gta->id, 'unit' => 'persen', 'target' => '87.5', 'realization' => '', 'data_date' => ''])->assertRedirect('/performance-indicators');
        $this->get('/performance-indicators')->assertSeeText('87,5%')->assertSeeText('GTA')->assertSeeText('Belum dapat dihitung');

        $this->delete("/performance-indicators/{$indicator->id}")->assertRedirect('/performance-indicators');
        $this->assertModelMissing($indicator);
    }

    public function test_panel_compares_with_recorded_results_without_changing_the_realization(): void
    {
        $this->get('/performance-indicators?tambah=1')->assertSeeText('Belum ada jumlah lulus yang tercatat di SIMAPEL.');
        $this->recordResult($this->dta, 10, 10);
        $this->recordResult($this->gta, 90, 60);
        $this->recordResult($this->gta, 500, 500, cancelled: true);

        $page = $this->get('/performance-indicators?tambah=1')->assertSeeText('Jumlah lulus tercatat di SIMAPEL: 70 orang dari 2 pelatihan');
        /** @var array<int|string, array<string, string>> $comparisons */
        $comparisons = $page->viewData('comparisons');
        $this->assertSame('Persentase lulus tercatat di SIMAPEL: 70% dari 2 pelatihan', $comparisons['']['persen']);
        $this->assertSame('Persentase lulus tercatat di SIMAPEL: 66,7% dari 1 pelatihan', $comparisons[$this->gta->id]['persen']);

        $this->post('/performance-indicators', self::FORM);
        $this->assertSame(50.0, PerformanceIndicatorRecord::query()->sole()->realization);
    }

    public function test_invalid_input_is_rejected(): void
    {
        $this->post('/performance-indicators', [...self::FORM, 'name' => '', 'unit' => 'rupiah', 'target' => 'banyak'])->assertSessionHasErrors(['name', 'unit', 'target']);
        $this->post('/performance-indicators', [...self::FORM, 'data_date' => ''])->assertSessionHasErrors('data_date');
        $this->post('/performance-indicators', self::FORM);
        $this->post('/performance-indicators', self::FORM)->assertSessionHasErrors('name');
        $this->assertSame(1, PerformanceIndicatorRecord::query()->count());
    }

    public function test_academy_used_by_an_indicator_cannot_be_deleted(): void
    {
        $this->post('/performance-indicators', [...self::FORM, 'academy_id' => $this->gta->id])->assertSessionHasNoErrors();

        $this->get('/fiscal-years')->assertSee('Hapus akademi DTA')->assertDontSee('Hapus akademi GTA');
        $this->delete("/academies/{$this->gta->id}")->assertSessionHasErrors('academy');
        $this->assertModelExists($this->gta);
    }

    public function test_page_without_a_fiscal_year_rejects_new_indicators(): void
    {
        AcademyRecord::query()->delete();
        FiscalYearRecord::query()->delete();

        $this->get('/performance-indicators?tambah=1')->assertOk()->assertSeeText('Belum ada tahun anggaran.');
        $this->post('/performance-indicators', self::FORM)->assertSessionHasErrors('general');
    }

    public function test_employees_only_see_the_list(): void
    {
        $this->post('/performance-indicators', self::FORM);
        $indicator = PerformanceIndicatorRecord::query()->sole();
        $this->actingAs(User::factory()->create());

        $this->get('/performance-indicators?tambah=1')->assertOk()->assertSeeText('Indikator uji')->assertDontSeeText('Tambah indikator');
        $this->post('/performance-indicators', self::FORM)->assertForbidden();
        $this->put("/performance-indicators/{$indicator->id}", self::FORM)->assertForbidden();
        $this->delete("/performance-indicators/{$indicator->id}")->assertForbidden();
    }
}
