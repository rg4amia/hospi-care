<?php

namespace App\Http\Resources;

use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Patient
 */
class PatientResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'facility_id' => $this->facility_id,
            'patient_number' => $this->patient_number,
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'phone' => $this->phone,
            'birth_date' => $this->birth_date,
            'sex' => $this->sex,
            'status' => $this->status,
            'duplicate_candidates' => $this->when(isset($this->duplicate_candidates), $this->duplicate_candidates),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
