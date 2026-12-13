<?php

namespace App\Models;

use App\Concerns\BelongsToFacility;
use App\Enums\HospitalizationStatus;
use Database\Factories\HospitalizationFactory;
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
 * @property string $service
 * @property HospitalizationStatus|string $status
 * @property Carbon|null $admitted_at
 * @property Carbon|null $discharged_at
 * @property Carbon|null $deleted_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['facility_id', 'patient_id', 'doctor_id', 'service', 'status', 'admitted_at', 'discharged_at'])]
class Hospitalization extends Model
{
    use BelongsToFacility;
    use HasFactory;

    /** @use HasFactory<HospitalizationFactory> */
    protected function casts(): array
    {
        return [
            'admitted_at' => 'datetime',
            'discharged_at' => 'datetime',
            'status' => HospitalizationStatus::class,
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
}
