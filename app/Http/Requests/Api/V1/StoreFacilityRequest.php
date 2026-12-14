<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;

class StoreFacilityRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return (bool) $this->user()?->hasRole('administrateur');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:50', 'unique:facilities,code'],
            'address' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],
            'is_active' => ['sometimes', 'boolean'],
            'opening_hours' => ['nullable', 'array'],
            'opening_hours.*.day' => ['required_with:opening_hours', 'string', 'max:20'],
            'opening_hours.*.opening_time' => ['nullable', 'date_format:H:i'],
            'opening_hours.*.closing_time' => ['nullable', 'date_format:H:i'],
            'opening_hours.*.is_closed' => ['sometimes', 'boolean'],
            'holidays' => ['nullable', 'array'],
            'holidays.*.date' => ['required_with:holidays', 'date'],
            'holidays.*.label' => ['required_with:holidays', 'string', 'max:255'],
        ];
    }
}
