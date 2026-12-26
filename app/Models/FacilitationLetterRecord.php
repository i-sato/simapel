<?php

namespace App\Models;

use App\Domain\Execution\LetterStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Persistensi SPF satu mitra. Aturan ada di App\Domain\Execution.
 *
 * @property int $id
 * @property int $execution_id
 * @property int $partner_id
 * @property LetterStatus $status
 * @property int|null $creator_id
 * @property string|null $url
 * @property-read PartnerRecord $partner
 * @property-read User|null $creator
 */
#[Fillable(['partner_id', 'status', 'creator_id', 'url'])]
class FacilitationLetterRecord extends Model
{
    protected $table = 'facilitation_letters';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['status' => LetterStatus::class];
    }

    /**
     * @return BelongsTo<ExecutionRecord, $this>
     */
    public function execution(): BelongsTo
    {
        return $this->belongsTo(ExecutionRecord::class, 'execution_id');
    }

    /**
     * @return BelongsTo<PartnerRecord, $this>
     */
    public function partner(): BelongsTo
    {
        return $this->belongsTo(PartnerRecord::class, 'partner_id');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creator_id');
    }
}
