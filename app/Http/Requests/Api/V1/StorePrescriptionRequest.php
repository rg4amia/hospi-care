<?php

namespace App\Http\Requests\Api\V1;

use App\Enums\PrescriptionStatus;
use App\Models\Prescription;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePrescriptionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->can('create', Prescription::class);
    }

    public function rules(): array
    {
        return [
            'patient_id' => ['required', 'integer', 'exists:patients,id'],
            'prescriber_id' => ['required', 'integer', 'exists:users,id'],
            'reference' => ['required', 'string', 'max:255', 'unique:prescriptions,reference'],
            'diagnosis' => ['nullable', 'string'],
            'status' => ['sometimes', Rule::enum(PrescriptionStatus::class)],
            'prescribed_at' => ['nullable', 'date'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.medication' => ['required', 'string', 'max:255'],
            'items.*.dosage' => ['nullable', 'string', 'max:255'],
            'items.*.instructions' => ['nullable', 'string'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
        ];
    }
}
