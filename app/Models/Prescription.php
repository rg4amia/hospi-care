<?php

namespace App\Models;

use App\Concerns\BelongsToFacility;
use App\Enums\PrescriptionStatus;
use Database\Factories\PrescriptionFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $facility_id
 * @property int $patient_id
 * @property int $prescriber_id
 * @property string $reference
 * @property string|null $diagnosis
 * @property PrescriptionStatus|string $status
 * @property Carbon|null $prescribed_at
 * @property Carbon|null $validated_at
 * @property Carbon|null $ready_at
 * @property Carbon|null $delivered_at
 * @property Carbon|null $deleted_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['facility_id', 'patient_id', 'prescriber_id', 'reference', 'diagnosis', 'status', 'prescribed_at', 'validated_at', 'ready_at', 'delivered_at'])]
class Prescription extends Model
{
    use BelongsToFacility;
    use HasFactory;

    /** @use HasFactory<PrescriptionFactory> */
    protected function casts(): array
    {
        return [
            'prescribed_at' => 'datetime',
            'validated_at' => 'datetime',
            'ready_at' => 'datetime',
            'delivered_at' => 'datetime',
            'status' => PrescriptionStatus::class,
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

    public function prescriber(): BelongsTo
    {
        return $this->belongsTo(User::class, 'prescriber_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(PrescriptionItem::class);
    }
}
