<?php

namespace App\Http\Resources;

use App\Models\QueueTicket;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin QueueTicket
 */
class QueueTicketResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'facility_id' => $this->facility_id,
            'patient_id' => $this->patient_id,
            'issued_by_id' => $this->issued_by_id,
            'reference' => $this->reference,
            'service' => $this->service,
            'arrived_at' => $this->arrived_at,
            'waiting_minutes' => $this->waiting_minutes,
            'status' => $this->status instanceof \UnitEnum ? $this->status->value : $this->status,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
