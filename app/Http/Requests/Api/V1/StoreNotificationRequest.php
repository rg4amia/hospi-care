<?php

namespace App\Http\Requests\Api\V1;

use App\Models\Notification;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreNotificationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->can('create', Notification::class);
    }

    public function rules(): array
    {
        return [
            'recipient_id' => ['required', 'integer', 'exists:users,id'],
            'subject' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string'],
            'channels' => ['sometimes', 'array'],
            'channels.*' => ['string', Rule::in(['database', 'email', 'sms'])],
            'data' => ['sometimes', 'array'],
        ];
    }
}
