<?php

namespace App\Models;

use App\Concerns\BelongsToFacility;
use Database\Factories\LaboratoryRequestFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $facility_id
 * @property int $patient_id
 * @property int $requested_by_id
 * @property string $reference
 * @property string $exam_type
 * @property string|null $priority
 * @property string $status
 * @property string|null $notes
 * @property Carbon|null $requested_at
 * @property Carbon|null $validated_at
 * @property Carbon|null $deleted_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['facility_id', 'patient_id', 'requested_by_id', 'reference', 'exam_type', 'priority', 'status', 'notes', 'requested_at', 'validated_at'])]
class LaboratoryRequest extends Model
{
    use BelongsToFacility;
    use HasFactory;

    /** @use HasFactory<LaboratoryRequestFactory> */
    protected function casts(): array
    {
        return [
            'requested_at' => 'datetime',
            'validated_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }

    public function facility(): BelongsTo
    {
        return $this->belongsTo(Facility::class);
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function requestedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requested_by_id');
    }

    public function result(): HasOne
    {
        return $this->hasOne(LaboratoryResult::class);
    }
}
