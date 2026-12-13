<?php

namespace App\Models;

use App\Concerns\BelongsToFacility;
use Database\Factories\InvoiceFactory;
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
 * @property string $number
 * @property string $status
 * @property string $payment_mode
 * @property int $subtotal_amount
 * @property int $paid_amount
 * @property int $balance_amount
 * @property Carbon|null $issued_at
 * @property Carbon|null $paid_at
 */
#[Fillable(['facility_id', 'patient_id', 'number', 'status', 'payment_mode', 'subtotal_amount', 'paid_amount', 'balance_amount', 'issued_at', 'paid_at'])]
class Invoice extends Model
{
    use BelongsToFacility;
    use HasFactory;

    protected function casts(): array
    {
        return [
            'subtotal_amount' => 'integer',
            'paid_amount' => 'integer',
            'balance_amount' => 'integer',
            'issued_at' => 'datetime',
            'paid_at' => 'datetime',
        ];
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function lines(): HasMany
    {
        return $this->hasMany(InvoiceLine::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }
}
