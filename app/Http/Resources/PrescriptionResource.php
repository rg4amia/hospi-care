<?php

namespace App\Http\Resources;

use App\Models\Prescription;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Prescription
 */
class PrescriptionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $patientName = trim((string) ($this->patient?->first_name.' '.$this->patient?->last_name));

        return [
            'id' => $this->id,
            'facility_id' => $this->facility_id,
            'patient_id' => $this->patient_id,
            'prescriber_id' => $this->prescriber_id,
            'reference' => $this->reference,
            'diagnosis' => $this->diagnosis,
            'status' => $this->status instanceof \BackedEnum ? $this->status->value : $this->status,
            'patient_name' => $patientName !== '' ? $patientName : null,
            'patientName' => $patientName !== '' ? $patientName : null,
            'prescriber_name' => $this->prescriber?->name,
            'prescriberName' => $this->prescriber?->name,
            'prescribed_at' => $this->prescribed_at,
            'validated_at' => $this->validated_at,
            'ready_at' => $this->ready_at,
            'delivered_at' => $this->delivered_at,
            'items' => $this->whenLoaded('items', function (): array {
                return PrescriptionItemResource::collection($this->items)->resolve();
            }),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
