<?php

namespace App\Http\Requests\Api\V1;

use App\Enums\ConsultationStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreConsultationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'patient_id' => ['required', 'integer', 'exists:patients,id'],
            'doctor_id' => ['required', 'integer', 'exists:users,id'],
            'appointment_id' => ['nullable', 'integer', 'exists:appointments,id'],
            'reference' => ['required', 'string', 'max:255', 'unique:consultations,reference'],
            'reason' => ['required', 'string', 'max:255'],
            'vital_signs' => ['nullable', 'string'],
            'diagnosis' => ['nullable', 'string'],
            'status' => ['required', Rule::enum(ConsultationStatus::class)],
            'consulted_at' => ['nullable', 'date'],
        ];
    }
}
