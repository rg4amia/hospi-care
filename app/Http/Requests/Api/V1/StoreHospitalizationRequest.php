<?php

namespace App\Http\Requests\Api\V1;

use App\Enums\HospitalizationStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreHospitalizationRequest extends FormRequest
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
            'service' => ['required', 'string', 'max:255'],
            'status' => ['required', Rule::enum(HospitalizationStatus::class)],
            'admitted_at' => ['nullable', 'date'],
            'discharged_at' => ['nullable', 'date', 'after_or_equal:admitted_at'],
        ];
    }
}
