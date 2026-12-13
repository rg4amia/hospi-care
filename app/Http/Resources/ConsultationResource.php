<?php

namespace App\Http\Resources;

use App\Models\Consultation;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Consultation
 */
class ConsultationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'facility_id' => $this->facility_id,
            'patient_id' => $this->patient_id,
            'doctor_id' => $this->doctor_id,
            'appointment_id' => $this->appointment_id,
            'reference' => $this->reference,
            'reason' => $this->reason,
            'vital_signs' => $this->vital_signs,
            'diagnosis' => $this->diagnosis,
            'status' => $this->status instanceof \BackedEnum ? $this->status->value : $this->status,
            'consulted_at' => $this->consulted_at,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
