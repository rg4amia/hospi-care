<?php

namespace App\Http\Resources;

use App\Models\NursingCare;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin NursingCare
 */
class NursingCareResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'facility_id' => $this->facility_id,
            'patient_id' => $this->patient_id,
            'consultation_id' => $this->consultation_id,
            'admission_id' => $this->admission_id,
            'prescription_id' => $this->prescription_id,
            'reference' => $this->reference,
            'description' => $this->description,
            'status' => $this->status instanceof \BackedEnum ? $this->status->value : $this->status,
            'planned_at' => $this->planned_at,
            'performed_at' => $this->performed_at,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
