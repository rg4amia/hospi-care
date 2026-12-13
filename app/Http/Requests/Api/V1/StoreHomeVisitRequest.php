<?php

namespace App\Http\Requests\Api\V1;

use App\Enums\HomeVisitStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreHomeVisitRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'patient_id' => ['required', 'integer', 'exists:patients,id'],
            'doctor_id' => ['required', 'integer', 'exists:users,id'],
            'address' => ['required', 'string'],
            'scheduled_at' => ['required', 'date'],
            'reason' => ['nullable', 'string'],
            'instructions' => ['nullable', 'string'],
            'status' => ['sometimes', Rule::enum(HomeVisitStatus::class)],
        ];
    }
}
