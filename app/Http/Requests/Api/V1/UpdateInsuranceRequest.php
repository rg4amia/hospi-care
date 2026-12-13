<?php

namespace App\Http\Requests\Api\V1;

use App\Enums\InsuranceStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateInsuranceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        $insurance = $this->route('insurance');

        return [
            'patient_id' => ['sometimes', 'integer', 'exists:patients,id'],
            'provider_name' => ['sometimes', 'string', 'max:255'],
            'policy_number' => ['sometimes', 'string', 'max:255', Rule::unique('insurances', 'policy_number')->ignore($insurance)],
            'coverage_rate' => ['sometimes', 'numeric', 'min:0', 'max:100'],
            'estimated_amount' => ['sometimes', 'nullable', 'numeric', 'min:0'],
            'status' => ['sometimes', Rule::enum(InsuranceStatus::class)],
            'valid_from' => ['sometimes', 'nullable', 'date'],
            'valid_until' => ['sometimes', 'nullable', 'date', 'after_or_equal:valid_from'],
        ];
    }
}
