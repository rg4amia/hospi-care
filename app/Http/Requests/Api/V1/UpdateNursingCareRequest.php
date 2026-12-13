<?php

namespace App\Http\Requests\Api\V1;

use App\Enums\NursingCareStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateNursingCareRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        $nursingCare = $this->route('nursing_care') ?? $this->route('nursingCare');

        return [
            'patient_id' => ['sometimes', 'integer', 'exists:patients,id'],
            'consultation_id' => ['sometimes', 'nullable', 'integer', 'exists:consultations,id'],
            'admission_id' => ['sometimes', 'nullable', 'integer', 'exists:admissions,id'],
            'prescription_id' => ['sometimes', 'nullable', 'integer', 'exists:prescriptions,id'],
            'reference' => ['sometimes', 'string', 'max:255', Rule::unique('nursing_cares', 'reference')->ignore($nursingCare)],
            'description' => ['sometimes', 'string', 'max:255'],
            'status' => ['sometimes', Rule::enum(NursingCareStatus::class)],
            'planned_at' => ['sometimes', 'nullable', 'date'],
            'performed_at' => ['sometimes', 'nullable', 'date'],
        ];
    }
}
