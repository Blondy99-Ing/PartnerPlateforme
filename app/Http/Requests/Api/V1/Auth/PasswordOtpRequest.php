<?php

namespace App\Http\Requests\Api\V1\Auth;

use Illuminate\Foundation\Http\FormRequest;

class PasswordOtpRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'login' => ['required', 'string', 'min:3'],
            'channel' => ['nullable', 'in:auto,email,sms'],
        ];
    }
}