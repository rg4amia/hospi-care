<?php

namespace App\Http\Requests\Api\V1;

use App\Models\Patient;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePatientRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->can('create', Patient::class);
    }

    public function rules(): array
    {
        return [
            'facility_id' => ['sometimes', 'integer', 'exists:facilities,id'],
            'patient_number' => ['required', 'string', 'max:50', 'unique:patients,patient_number'],
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'birth_date' => ['nullable', 'date'],
            'sex' => ['nullable', Rule::in(['F', 'M'])],
            'status' => ['required', Rule::in(['Actif', 'À vérifier', 'Inactif'])],
        ];
    }
}
