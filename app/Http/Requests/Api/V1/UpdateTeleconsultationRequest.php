<?php

namespace App\Http\Requests\Api\V1;

use App\Enums\TeleconsultationStatus;
use App\Models\Teleconsultation;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTeleconsultationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->can('update', $this->route('teleconsultation'));
    }

    public function rules(): array
    {
        /** @var Teleconsultation|null $teleconsultation */
        $teleconsultation = $this->route('teleconsultation');

        return [
            'patient_id' => ['sometimes', 'integer', 'exists:patients,id'],
            'doctor_id' => ['sometimes', 'integer', 'exists:users,id'],
            'scheduled_at' => ['sometimes', 'date'],
            'duration_minutes' => ['sometimes', 'integer', 'min:1', 'max:480'],
            'channel' => ['sometimes', 'string', 'max:50'],
            'meeting_url' => ['sometimes', 'nullable', 'string', 'max:255'],
            'reason' => ['sometimes', 'nullable', 'string', 'max:255'],
            'status' => ['sometimes', Rule::enum(TeleconsultationStatus::class)],
        ];
    }
}
