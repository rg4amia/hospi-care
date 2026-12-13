<?php

namespace App\Http\Requests\Api\V1;

use App\Enums\QueueTicketStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreQueueTicketRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'facility_id' => ['sometimes', 'integer', 'exists:facilities,id'],
            'patient_id' => ['required', 'integer', 'exists:patients,id'],
            'issued_by_id' => ['required', 'integer', 'exists:users,id'],
            'reference' => ['nullable', 'string', 'max:50', 'unique:queue_tickets,reference'],
            'service' => ['required', 'string', 'max:255'],
            'arrived_at' => ['required', 'date'],
            'waiting_minutes' => ['sometimes', 'integer', 'min:0'],
            'status' => ['sometimes', Rule::enum(QueueTicketStatus::class)],
        ];
    }
}
