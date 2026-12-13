<?php

namespace App\Http\Requests\Api\V1;

use App\Enums\AppointmentStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateAppointmentRequest extends FormRequest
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
            'provider_id' => ['sometimes', 'integer', 'exists:users,id'],
            'reference' => ['sometimes', 'string', 'max:50', Rule::unique('appointments', 'reference')->ignore($this->route('appointment'))],
            'specialty' => ['sometimes', 'string', 'max:255'],
            'scheduled_at' => ['sometimes', 'date'],
            'status' => ['sometimes', Rule::enum(AppointmentStatus::class)],
            'reason' => ['nullable', 'string'],
        ];
    }
}
