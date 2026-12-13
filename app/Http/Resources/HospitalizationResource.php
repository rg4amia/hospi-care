<?php

namespace App\Http\Resources;

use App\Models\Hospitalization;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Hospitalization
 */
class HospitalizationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'facility_id' => $this->facility_id,
            'patient_id' => $this->patient_id,
            'doctor_id' => $this->doctor_id,
            'service' => $this->service,
            'status' => $this->status instanceof \BackedEnum ? $this->status->value : $this->status,
            'admitted_at' => $this->admitted_at,
            'discharged_at' => $this->discharged_at,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
