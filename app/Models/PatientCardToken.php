<?php

namespace App\Models;

use App\Concerns\BelongsToFacility;
use Database\Factories\PatientCardTokenFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * @property int $id
 * @property int $facility_id
 * @property int $patient_id
 * @property string $token_hash
 * @property Carbon|null $revoked_at
 * @property Carbon|null $expires_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['facility_id', 'patient_id', 'token_hash', 'revoked_at', 'expires_at'])]
class PatientCardToken extends Model
{
    use BelongsToFacility;
    use HasFactory;

    protected function casts(): array
    {
        return [
            'revoked_at' => 'datetime',
            'expires_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (self $token): void {
            if (! $token->token_hash) {
                $token->token_hash = hash('sha256', Str::random(64));
            }
        });
    }

    public function facility(): BelongsTo
    {
        return $this->belongsTo(Facility::class);
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function isRevoked(): bool
    {
        return $this->revoked_at !== null;
    }
}
