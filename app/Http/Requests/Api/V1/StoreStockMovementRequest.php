<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreStockMovementRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        return $user !== null && ($user->hasRole('administrateur') || $user->facility_id !== null);
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'facility_id' => ['sometimes', 'integer', Rule::exists('facilities', 'id')],
            'medication_id' => ['required', 'integer', Rule::exists('medications', 'id')],
            'stock_batch_id' => ['nullable', 'integer', Rule::exists('stock_batches', 'id')],
            'prescription_id' => ['nullable', 'integer', Rule::exists('prescriptions', 'id')],
            'type' => ['required', 'string', Rule::in(['incoming', 'dispense', 'adjustment'])],
            'quantity' => ['required', 'integer', 'min:1'],
            'batch_number' => ['required_if:type,incoming', 'nullable', 'string', 'max:100'],
            'supplier_name' => ['nullable', 'string', 'max:255'],
            'expires_at' => ['nullable', 'date'],
            'received_at' => ['nullable', 'date'],
            'reason' => ['nullable', 'string', 'max:255'],
        ];
    }
}
