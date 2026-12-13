<?php

namespace App\Http\Requests\Api\V1;

use App\Models\LaboratoryRequest;
use Illuminate\Foundation\Http\FormRequest;

class StoreLaboratoryRequestRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->can('create', LaboratoryRequest::class);
    }

    public function rules(): array
    {
        return [
            'patient_id' => ['required', 'integer', 'exists:patients,id'],
            'reference' => ['required', 'string', 'max:255', 'unique:laboratory_requests,reference'],
            'exam_type' => ['required', 'string', 'max:255'],
            'priority' => ['sometimes', 'string', 'max:255'],
            'notes' => ['sometimes', 'nullable', 'string'],
            'requested_at' => ['sometimes', 'nullable', 'date'],
        ];
    }
}
