<?php

namespace App\Http\Support;

use App\Models\FiscalYearRecord;
use Carbon\CarbonImmutable;
use Illuminate\Contracts\Session\Session;
use Illuminate\Database\Eloquent\Collection;

/**
 * Tahun anggaran yang sedang dilihat pengguna, disimpan di sesi. Pilihan awalnya
 * tahun berjalan yang aktif, lalu tahun aktif terbaru, lalu tahun terbaru.
 */
final readonly class SelectedFiscalYear
{
    private const SESSION_KEY = 'fiscal_year_id';

    public function __construct(private Session $session) {}

    /**
     * @return Collection<int, FiscalYearRecord> Terbaru lebih dulu
     */
    public function all(): Collection
    {
        return FiscalYearRecord::query()->orderByDesc('year')->get();
    }

    public function current(): ?FiscalYearRecord
    {
        $years = $this->all();
        $active = $years->filter(fn (FiscalYearRecord $year): bool => $year->isActive());

        return $years->firstWhere('id', $this->session->get(self::SESSION_KEY))
            ?? $active->firstWhere('year', CarbonImmutable::now()->year)
            ?? $active->first()
            ?? $years->first();
    }

    public function select(FiscalYearRecord $fiscalYear): void
    {
        $this->session->put(self::SESSION_KEY, $fiscalYear->id);
    }
}
