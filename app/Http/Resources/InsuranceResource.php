<?php

namespace App\Http\Resources;

use App\Models\Insurance;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Insurance
 */
class InsuranceResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'facility_id' => $this->facility_id,
            'patient_id' => $this->patient_id,
            'provider_name' => $this->provider_name,
            'policy_number' => $this->policy_number,
            'coverage_rate' => $this->coverage_rate,
            'estimated_amount' => $this->estimated_amount,
            'status' => $this->status instanceof \BackedEnum ? $this->status->value : $this->status,
            'valid_from' => $this->valid_from,
            'valid_until' => $this->valid_until,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
