<?php

namespace App\Http\Resources;

use App\Models\LaboratoryRequest;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin LaboratoryRequest
 */
class LaboratoryRequestResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'facility_id' => $this->facility_id,
            'patient_id' => $this->patient_id,
            'requested_by_id' => $this->requested_by_id,
            'reference' => $this->reference,
            'exam_type' => $this->exam_type,
            'priority' => $this->priority,
            'status' => $this->status,
            'notes' => $this->notes,
            'requested_at' => $this->requested_at,
            'validated_at' => $this->validated_at,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
