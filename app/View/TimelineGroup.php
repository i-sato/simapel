<?php

namespace App\View;

use App\Domain\Monitoring\OverlapGroups;

/**
 * Pelaksanaan yang tampil bersama pada linimasa karena lokasinya sama dan periodenya beririsan.
 */
final readonly class TimelineGroup
{
    /**
     * @param  non-empty-list<TimelineRow>  $rows
     */
    private function __construct(public string $location, public array $rows) {}

    /**
     * @param  list<TimelineRow>  $rows
     * @return list<self>
     */
    public static function build(array $rows): array
    {
        $groups = OverlapGroups::of(array_map(
            fn (TimelineRow $row): array => ['location' => $row->execution->location, 'period' => $row->execution->period()],
            $rows,
        ));

        return array_map(
            fn (array $keys): self => new self($rows[$keys[0]]->execution->location, array_map(fn (int $key): TimelineRow => $rows[$key], $keys)),
            $groups,
        );
    }

    public function isShared(): bool
    {
        return count($this->rows) > 1;
    }

    /**
     * Judul satu baris: lokasinya, atau pembedanya bila lokasi sudah menjadi judul kelompok.
     */
    public function titleOf(TimelineRow $row): string
    {
        return $this->isShared() ? $row->partnerText() : $this->location;
    }

    /**
     * Nama baris yang tetap jelas saat dibaca terpisah dari judul kelompoknya.
     */
    public function nameOf(TimelineRow $row): string
    {
        return $this->isShared() ? $this->location.', '.$row->partnerText() : $this->location;
    }
}
