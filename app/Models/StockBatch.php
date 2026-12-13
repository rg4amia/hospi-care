<?php

namespace App\Models;

use App\Concerns\BelongsToFacility;
use Database\Factories\StockBatchFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $facility_id
 * @property int $medication_id
 * @property string $batch_number
 * @property string|null $supplier_name
 * @property int $quantity_received
 * @property int $quantity_remaining
 * @property Carbon|null $expires_at
 * @property Carbon|null $received_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['facility_id', 'medication_id', 'batch_number', 'supplier_name', 'quantity_received', 'quantity_remaining', 'expires_at', 'received_at'])]
class StockBatch extends Model
{
    use BelongsToFacility;
    use HasFactory;

    /** @use HasFactory<StockBatchFactory> */
    protected function casts(): array
    {
        return [
            'quantity_received' => 'integer',
            'quantity_remaining' => 'integer',
            'expires_at' => 'date',
            'received_at' => 'date',
        ];
    }

    public function medication(): BelongsTo
    {
        return $this->belongsTo(Medication::class);
    }
}
