<?php

namespace App\Models;

use App\Concerns\BelongsToFacility;
use Database\Factories\StockMovementFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $facility_id
 * @property int $medication_id
 * @property int|null $stock_batch_id
 * @property int|null $prescription_id
 * @property string $type
 * @property int $quantity
 * @property string|null $reason
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['facility_id', 'medication_id', 'stock_batch_id', 'prescription_id', 'type', 'quantity', 'reason'])]
class StockMovement extends Model
{
    use BelongsToFacility;
    use HasFactory;

    /** @use HasFactory<StockMovementFactory> */
    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
        ];
    }

    public function medication(): BelongsTo
    {
        return $this->belongsTo(Medication::class);
    }

    public function stockBatch(): BelongsTo
    {
        return $this->belongsTo(StockBatch::class);
    }

    public function prescription(): BelongsTo
    {
        return $this->belongsTo(Prescription::class);
    }
}
