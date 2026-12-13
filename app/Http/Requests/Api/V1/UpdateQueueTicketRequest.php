<?php

namespace App\Http\Requests\Api\V1;

use App\Enums\QueueTicketStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateQueueTicketRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'facility_id' => ['sometimes', 'integer', 'exists:facilities,id'],
            'patient_id' => ['sometimes', 'integer', 'exists:patients,id'],
            'issued_by_id' => ['sometimes', 'integer', 'exists:users,id'],
            'reference' => ['sometimes', 'string', 'max:50', Rule::unique('queue_tickets', 'reference')->ignore($this->route('queue_ticket'))],
            'service' => ['sometimes', 'string', 'max:255'],
            'arrived_at' => ['sometimes', 'date'],
            'waiting_minutes' => ['sometimes', 'integer', 'min:0'],
            'status' => ['sometimes', Rule::enum(QueueTicketStatus::class)],
        ];
    }
}
