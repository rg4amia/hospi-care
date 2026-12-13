<?php

namespace App\Http\Requests\Api\V1;

use App\Enums\PrescriptionStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DispensePrescriptionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'reason' => ['nullable', 'string', 'max:255'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.medication_id' => ['required', 'integer', Rule::exists('medications', 'id')],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'status' => ['sometimes', Rule::in([PrescriptionStatus::Delivree->value])],
        ];
    }
}
