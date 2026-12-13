<?php

namespace App\Models;

use App\Concerns\BelongsToFacility;
use Database\Factories\MedicationFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $facility_id
 * @property string $name
 * @property string|null $code
 * @property string|null $unit
 * @property string|null $strength
 * @property int $reorder_level
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['facility_id', 'name', 'code', 'unit', 'strength', 'reorder_level'])]
class Medication extends Model
{
    use BelongsToFacility;
    use HasFactory;

    /** @use HasFactory<MedicationFactory> */
    protected function casts(): array
    {
        return [
            'reorder_level' => 'integer',
        ];
    }

    public function batches(): HasMany
    {
        return $this->hasMany(StockBatch::class);
    }

    public function movements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }
}
