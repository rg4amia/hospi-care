<?php

namespace App\Models;

use App\Concerns\BelongsToFacility;
use App\Enums\ConsultationStatus;
use Database\Factories\ConsultationFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $facility_id
 * @property int $patient_id
 * @property int $doctor_id
 * @property int|null $appointment_id
 * @property string $reference
 * @property string $reason
 * @property string|null $vital_signs
 * @property string|null $diagnosis
 * @property ConsultationStatus|string $status
 * @property Carbon|null $consulted_at
 * @property Carbon|null $deleted_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['facility_id', 'patient_id', 'doctor_id', 'appointment_id', 'reference', 'reason', 'vital_signs', 'diagnosis', 'status', 'consulted_at'])]
class Consultation extends Model
{
    use BelongsToFacility;
    use HasFactory;

    /** @use HasFactory<ConsultationFactory> */
    protected function casts(): array
    {
        return [
            'consulted_at' => 'datetime',
            'status' => ConsultationStatus::class,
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

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'doctor_id');
    }

    public function appointment(): BelongsTo
    {
        return $this->belongsTo(Appointment::class);
    }
}
