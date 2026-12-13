<?php

namespace App\Http\Requests\Api\V1;

use App\Enums\InsuranceStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreInsuranceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'patient_id' => ['required', 'integer', 'exists:patients,id'],
            'provider_name' => ['required', 'string', 'max:255'],
            'policy_number' => ['required', 'string', 'max:255', 'unique:insurances,policy_number'],
            'coverage_rate' => ['required', 'numeric', 'min:0', 'max:100'],
            'estimated_amount' => ['nullable', 'numeric', 'min:0'],
            'status' => ['sometimes', Rule::enum(InsuranceStatus::class)],
            'valid_from' => ['nullable', 'date'],
            'valid_until' => ['nullable', 'date', 'after_or_equal:valid_from'],
        ];
    }
}
