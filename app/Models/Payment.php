<?php

namespace App\Models;

use App\Concerns\BelongsToFacility;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $facility_id
 * @property int $invoice_id
 * @property string $reference
 * @property string $method
 * @property int $amount
 * @property string|null $transaction_reference
 * @property Carbon|null $paid_at
 */
#[Fillable(['facility_id', 'invoice_id', 'reference', 'method', 'amount', 'transaction_reference', 'paid_at'])]
class Payment extends Model
{
    use BelongsToFacility;
    use HasFactory;

    protected function casts(): array
    {
        return [
            'amount' => 'integer',
            'paid_at' => 'datetime',
        ];
    }

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }
}
