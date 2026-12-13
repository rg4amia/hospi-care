<?php

namespace App\Models;

use App\Concerns\BelongsToFacility;
use App\Enums\HomeVisitStatus;
use Database\Factories\HomeVisitFactory;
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
 * @property string $address
 * @property Carbon $scheduled_at
 * @property string|null $reason
 * @property string|null $instructions
 * @property HomeVisitStatus|string $status
 * @property Carbon|null $deleted_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['facility_id', 'patient_id', 'doctor_id', 'address', 'scheduled_at', 'reason', 'instructions', 'status'])]
class HomeVisit extends Model
{
    use BelongsToFacility;
    use HasFactory;

    /** @use HasFactory<HomeVisitFactory> */
    protected function casts(): array
    {
        return [
            'scheduled_at' => 'datetime',
            'status' => HomeVisitStatus::class,
            'deleted_at' => 'datetime',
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
