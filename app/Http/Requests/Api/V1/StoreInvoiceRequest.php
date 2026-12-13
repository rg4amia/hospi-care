<?php

namespace App\Http\Requests\Api\V1;

use App\Models\Invoice;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreInvoiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->can('create', Invoice::class);
    }

    public function rules(): array
    {
        return [
            'patient_id' => ['required', 'integer', 'exists:patients,id'],
            'number' => ['required', 'string', 'max:255', 'unique:invoices,number'],
            'status' => ['required', Rule::in(['Brouillon', 'Émise', 'Partiellement payée', 'Payée', 'Annulée'])],
            'payment_mode' => ['required', Rule::in(['Espèces', 'Mobile Money', 'Carte', 'Assurance'])],
            'subtotal_amount' => ['required', 'integer', 'min:0'],
            'issued_at' => ['nullable', 'date'],
            'lines' => ['required', 'array', 'min:1'],
            'lines.*.label' => ['required', 'string', 'max:255'],
            'lines.*.quantity' => ['required', 'integer', 'min:1'],
            'lines.*.unit_amount' => ['required', 'integer', 'min:0'],
        ];
    }
}
