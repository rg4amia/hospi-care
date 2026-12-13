<?php

namespace App\Http\Requests\Api\V1;

use App\Enums\NursingCareStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreNursingCareRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'patient_id' => ['required', 'integer', 'exists:patients,id'],
            'consultation_id' => ['nullable', 'integer', 'exists:consultations,id'],
            'admission_id' => ['nullable', 'integer', 'exists:admissions,id'],
            'prescription_id' => ['nullable', 'integer', 'exists:prescriptions,id'],
            'reference' => ['required', 'string', 'max:255', 'unique:nursing_cares,reference'],
            'description' => ['required', 'string', 'max:255'],
            'status' => ['sometimes', Rule::enum(NursingCareStatus::class)],
            'planned_at' => ['nullable', 'date'],
            'performed_at' => ['nullable', 'date'],
        ];
    }
}
