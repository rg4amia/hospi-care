<?php

namespace App\Http\Requests\Api\V1;

use App\Enums\ConsultationStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateConsultationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        $consultation = $this->route('consultation');

        return [
            'patient_id' => ['sometimes', 'integer', 'exists:patients,id'],
            'doctor_id' => ['sometimes', 'integer', 'exists:users,id'],
            'appointment_id' => ['sometimes', 'nullable', 'integer', 'exists:appointments,id'],
            'reference' => ['sometimes', 'string', 'max:255', Rule::unique('consultations', 'reference')->ignore($consultation)],
            'reason' => ['sometimes', 'string', 'max:255'],
            'vital_signs' => ['sometimes', 'nullable', 'string'],
            'diagnosis' => ['sometimes', 'nullable', 'string'],
            'status' => ['sometimes', Rule::enum(ConsultationStatus::class)],
            'consulted_at' => ['sometimes', 'nullable', 'date'],
        ];
    }
}
