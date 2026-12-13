<?php

namespace App\Http\Resources;

use App\Models\LaboratoryResult;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin LaboratoryResult
 */
class LaboratoryResultResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'facility_id' => $this->facility_id,
            'laboratory_request_id' => $this->laboratory_request_id,
            'recorded_by_id' => $this->recorded_by_id,
            'result_text' => $this->result_text,
            'interpretation' => $this->interpretation,
            'status' => $this->status,
            'recorded_at' => $this->recorded_at,
            'validated_at' => $this->validated_at,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
