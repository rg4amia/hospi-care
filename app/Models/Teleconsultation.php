<?php

namespace App\Models;

use App\Concerns\BelongsToFacility;
use App\Enums\TeleconsultationStatus;
use Database\Factories\TeleconsultationFactory;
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
 * @property Carbon $scheduled_at
 * @property int $duration_minutes
 * @property string $channel
 * @property string|null $meeting_url
 * @property string|null $reason
 * @property TeleconsultationStatus|string $status
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['facility_id', 'patient_id', 'doctor_id', 'scheduled_at', 'duration_minutes', 'channel', 'meeting_url', 'reason', 'status'])]
class Teleconsultation extends Model
{
    use BelongsToFacility;
    use HasFactory;

    /** @use HasFactory<TeleconsultationFactory> */
    protected function casts(): array
    {
        return [
            'scheduled_at' => 'datetime',
            'status' => TeleconsultationStatus::class,
        ];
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
