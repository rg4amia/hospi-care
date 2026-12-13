<?php

namespace App\Http\Resources;

use App\Models\HomeVisit;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin HomeVisit
 */
class HomeVisitResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'facility_id' => $this->facility_id,
            'patient_id' => $this->patient_id,
            'doctor_id' => $this->doctor_id,
            'address' => $this->address,
            'scheduled_at' => $this->scheduled_at,
            'reason' => $this->reason,
            'instructions' => $this->instructions,
            'status' => $this->status instanceof \BackedEnum ? $this->status->value : $this->status,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
