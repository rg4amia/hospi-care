<?php

namespace App\Models;

use App\Enums\PatientStatus;
use Database\Factories\PatientFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $facility_id
 * @property string $patient_number
 * @property string $first_name
 * @property string $last_name
 * @property string|null $phone
 * @property Carbon|null $birth_date
 * @property string|null $sex
 * @property PatientStatus|string $status
 * @property Carbon|null $deleted_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['facility_id', 'patient_number', 'first_name', 'last_name', 'phone', 'birth_date', 'sex', 'status'])]
class Patient extends Model
{
    use HasFactory;

    /** @use HasFactory<PatientFactory> */
    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
            'status' => PatientStatus::class,
            'deleted_at' => 'datetime',
        ];
    }

    public function facility(): BelongsTo
    {
        return $this->belongsTo(Facility::class);
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }

    public function queueTickets(): HasMany
    {
        return $this->hasMany(QueueTicket::class);
    }

    public function consultations(): HasMany
    {
        return $this->hasMany(Consultation::class);
    }

    public function cardToken(): HasOne
    {
        return $this->hasOne(PatientCardToken::class);
    }
}
