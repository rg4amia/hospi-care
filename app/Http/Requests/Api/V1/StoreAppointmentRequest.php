<?php

namespace App\Http\Requests\Api\V1;

use App\Enums\AppointmentStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAppointmentRequest extends FormRequest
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
            'provider_id' => ['required', 'integer', 'exists:users,id'],
            'reference' => ['nullable', 'string', 'max:50', 'unique:appointments,reference'],
            'specialty' => ['required', 'string', 'max:255'],
            'scheduled_at' => ['required', 'date'],
            'status' => ['sometimes', Rule::enum(AppointmentStatus::class)],
            'reason' => ['nullable', 'string'],
        ];
    }
}
