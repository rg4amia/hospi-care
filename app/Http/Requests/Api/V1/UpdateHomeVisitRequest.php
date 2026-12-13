<?php

namespace App\Http\Requests\Api\V1;

use App\Enums\HomeVisitStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateHomeVisitRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'patient_id' => ['sometimes', 'integer', 'exists:patients,id'],
            'doctor_id' => ['sometimes', 'integer', 'exists:users,id'],
            'address' => ['sometimes', 'string'],
            'scheduled_at' => ['sometimes', 'date'],
            'reason' => ['sometimes', 'nullable', 'string'],
            'instructions' => ['sometimes', 'nullable', 'string'],
            'status' => ['sometimes', Rule::enum(HomeVisitStatus::class)],
        ];
    }
}
