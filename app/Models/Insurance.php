<?php

namespace App\Models;

use App\Concerns\BelongsToFacility;
use App\Enums\InsuranceStatus;
use Database\Factories\InsuranceFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $facility_id
 * @property int $patient_id
 * @property string $provider_name
 * @property string $policy_number
 * @property float $coverage_rate
 * @property float|null $estimated_amount
 * @property InsuranceStatus|string $status
 * @property Carbon|null $valid_from
 * @property Carbon|null $valid_until
 * @property Carbon|null $deleted_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['facility_id', 'patient_id', 'provider_name', 'policy_number', 'coverage_rate', 'estimated_amount', 'status', 'valid_from', 'valid_until'])]
class Insurance extends Model
{
    use BelongsToFacility;
    use HasFactory;

    /** @use HasFactory<InsuranceFactory> */
    protected function casts(): array
    {
        return [
            'coverage_rate' => 'decimal:2',
            'estimated_amount' => 'decimal:2',
            'valid_from' => 'date',
            'valid_until' => 'date',
            'status' => InsuranceStatus::class,
            'deleted_at' => 'datetime',
        ];
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }
}
