<?php

namespace App\Models;

use App\Concerns\BelongsToFacility;
use App\Enums\NursingCareStatus;
use Database\Factories\NursingCareFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $facility_id
 * @property int $patient_id
 * @property int|null $consultation_id
 * @property int|null $admission_id
 * @property int|null $prescription_id
 * @property string $reference
 * @property string $description
 * @property NursingCareStatus|string $status
 * @property Carbon|null $planned_at
 * @property Carbon|null $performed_at
 * @property Carbon|null $deleted_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['facility_id', 'patient_id', 'consultation_id', 'admission_id', 'prescription_id', 'reference', 'description', 'status', 'planned_at', 'performed_at'])]
class NursingCare extends Model
{
    use BelongsToFacility;
    use HasFactory;

    /** @use HasFactory<NursingCareFactory> */
    protected function casts(): array
    {
        return [
            'planned_at' => 'datetime',
            'performed_at' => 'datetime',
            'status' => NursingCareStatus::class,
            'deleted_at' => 'datetime',
        ];
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function consultation(): BelongsTo
    {
        return $this->belongsTo(Consultation::class);
    }

    public function admission(): BelongsTo
    {
        return $this->belongsTo(Admission::class);
    }

    public function prescription(): BelongsTo
    {
        return $this->belongsTo(Prescription::class);
    }
}
