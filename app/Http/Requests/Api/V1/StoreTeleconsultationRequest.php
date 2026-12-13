<?php

namespace App\Http\Requests\Api\V1;

use App\Enums\TeleconsultationStatus;
use App\Models\Teleconsultation;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTeleconsultationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->can('create', Teleconsultation::class);
    }

    public function rules(): array
    {
        return [
            'patient_id' => ['required', 'integer', 'exists:patients,id'],
            'doctor_id' => ['required', 'integer', 'exists:users,id'],
            'scheduled_at' => ['required', 'date'],
            'duration_minutes' => ['required', 'integer', 'min:1', 'max:480'],
            'channel' => ['required', 'string', 'max:50'],
            'meeting_url' => ['nullable', 'string', 'max:255'],
            'reason' => ['nullable', 'string', 'max:255'],
            'status' => ['required', Rule::enum(TeleconsultationStatus::class)],
        ];
    }
}
