<?php

namespace App\Http\Requests\Api\V1;

use App\Models\Patient;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePatientRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->can('update', $this->route('patient'));
    }

    public function rules(): array
    {
        /** @var Patient|null $patient */
        $patient = $this->route('patient');

        return [
            'facility_id' => ['sometimes', 'integer', 'exists:facilities,id'],
            'patient_number' => ['required', 'string', 'max:50', Rule::unique('patients', 'patient_number')->ignore($patient)],
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'birth_date' => ['nullable', 'date'],
            'sex' => ['nullable', Rule::in(['F', 'M'])],
            'status' => ['required', Rule::in(['Actif', 'À vérifier', 'Inactif'])],
        ];
    }
}
