<?php

namespace App\Http\Requests\Api\V1;

use App\Enums\HospitalizationStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateHospitalizationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'patient_id' => ['sometimes', 'integer', 'exists:patients,id'],
            'doctor_id' => ['sometimes', 'integer', 'exists:users,id'],
            'service' => ['sometimes', 'string', 'max:255'],
            'status' => ['sometimes', Rule::enum(HospitalizationStatus::class)],
            'admitted_at' => ['sometimes', 'nullable', 'date'],
            'discharged_at' => ['sometimes', 'nullable', 'date', 'after_or_equal:admitted_at'],
        ];
    }
}
