<?php

namespace App\Http\Requests\Api\V1;

use App\Enums\PrescriptionStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePrescriptionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        $prescription = $this->route('prescription');

        return [
            'patient_id' => ['sometimes', 'integer', 'exists:patients,id'],
            'prescriber_id' => ['sometimes', 'integer', 'exists:users,id'],
            'reference' => ['sometimes', 'string', 'max:255', Rule::unique('prescriptions', 'reference')->ignore($prescription)],
            'diagnosis' => ['sometimes', 'nullable', 'string'],
            'status' => ['sometimes', Rule::enum(PrescriptionStatus::class)],
            'prescribed_at' => ['sometimes', 'nullable', 'date'],
            'validated_at' => ['sometimes', 'nullable', 'date'],
            'ready_at' => ['sometimes', 'nullable', 'date'],
            'delivered_at' => ['sometimes', 'nullable', 'date'],
            'items' => ['sometimes', 'array', 'min:1'],
            'items.*.medication' => ['required_with:items', 'string', 'max:255'],
            'items.*.dosage' => ['nullable', 'string', 'max:255'],
            'items.*.instructions' => ['nullable', 'string'],
            'items.*.quantity' => ['required_with:items', 'integer', 'min:1'],
        ];
    }
}
