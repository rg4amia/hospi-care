<?php

namespace App\Models;

use App\Concerns\BelongsToFacility;
use App\Enums\QueueTicketStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $facility_id
 * @property int $patient_id
 * @property int $issued_by_id
 * @property string $reference
 * @property string $service
 * @property Carbon $arrived_at
 * @property int $waiting_minutes
 * @property QueueTicketStatus|string $status
 * @property Carbon|null $deleted_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['facility_id', 'patient_id', 'issued_by_id', 'reference', 'service', 'arrived_at', 'waiting_minutes', 'status'])]
class QueueTicket extends Model
{
    use BelongsToFacility;
    use HasFactory;

    protected function casts(): array
    {
        return [
            'arrived_at' => 'datetime',
            'status' => QueueTicketStatus::class,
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

    public function issuedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'issued_by_id');
    }
}
