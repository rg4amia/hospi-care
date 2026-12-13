<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAdmissionRequest extends FormRequest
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
            'service' => ['sometimes', 'string', 'max:255'],
            'room' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', 'string', 'max:50'],
            'admitted_at' => ['sometimes', 'date'],
            'discharged_at' => ['nullable', 'date', 'after_or_equal:admitted_at'],
        ];
    }
}
