<?php

namespace App\Http\Requests\Api\V1;

use App\Models\LaboratoryRequest;
use Illuminate\Foundation\Http\FormRequest;

class ValidateLaboratoryResultRequest extends FormRequest
{
    public function authorize(): bool
    {
        $laboratoryRequest = $this->route('laboratory_request');

        return $laboratoryRequest instanceof LaboratoryRequest
            && (bool) $this->user()?->can('validateResult', $laboratoryRequest);
    }

    public function rules(): array
    {
        return [
            'result_text' => ['required', 'string'],
            'interpretation' => ['sometimes', 'nullable', 'string'],
            'validated_at' => ['sometimes', 'nullable', 'date'],
        ];
    }
}
