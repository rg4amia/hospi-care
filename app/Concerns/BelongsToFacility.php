<?php

namespace App\Concerns;

use App\Models\Facility;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;

trait BelongsToFacility
{
    protected static function bootBelongsToFacility(): void
    {
        static::addGlobalScope('facility', function (Builder $builder): void {
            $user = Auth::user();

            if ($user instanceof User && ! $user->hasRole('administrateur') && $user->facility_id !== null) {
                $builder->where($builder->getModel()->qualifyColumn('facility_id'), $user->facility_id);
            }
        });

        static::creating(function (Model $model): void {
            if (array_key_exists('facility_id', $model->getAttributes()) && $model->getAttribute('facility_id') !== null) {
                return;
            }

            $user = Auth::user();

            if ($user instanceof User && $user->facility_id !== null) {
                $model->setAttribute('facility_id', $user->facility_id);
            }
        });
    }

    public function facility(): BelongsTo
    {
        return $this->belongsTo(Facility::class);
    }
}
