<?php

namespace App\Http\Requests\Api\V1;

use App\Models\Payment;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->can('create', Payment::class);
    }

    public function rules(): array
    {
        return [
            'invoice_id' => ['required', 'integer', 'exists:invoices,id'],
            'reference' => ['required', 'string', 'max:255', 'unique:payments,reference'],
            'method' => ['required', Rule::in(['Espèces', 'Mobile Money', 'Carte', 'Assurance'])],
            'amount' => ['required', 'integer', 'min:1'],
            'transaction_reference' => ['nullable', 'string', 'max:255'],
            'paid_at' => ['nullable', 'date'],
        ];
    }
}
