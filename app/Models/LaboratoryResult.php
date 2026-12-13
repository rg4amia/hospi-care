<?php

namespace App\Models;

use App\Concerns\BelongsToFacility;
use Database\Factories\LaboratoryResultFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $facility_id
 * @property int $laboratory_request_id
 * @property int $recorded_by_id
 * @property string|null $result_text
 * @property string|null $interpretation
 * @property string $status
 * @property Carbon|null $recorded_at
 * @property Carbon|null $validated_at
 * @property Carbon|null $deleted_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['facility_id', 'laboratory_request_id', 'recorded_by_id', 'result_text', 'interpretation', 'status', 'recorded_at', 'validated_at'])]
class LaboratoryResult extends Model
{
    use BelongsToFacility;
    use HasFactory;

    /** @use HasFactory<LaboratoryResultFactory> */
    protected function casts(): array
    {
        return [
            'recorded_at' => 'datetime',
            'validated_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }

    public function facility(): BelongsTo
    {
        return $this->belongsTo(Facility::class);
    }

    public function laboratoryRequest(): BelongsTo
    {
        return $this->belongsTo(LaboratoryRequest::class);
    }

    public function recordedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by_id');
    }
}
