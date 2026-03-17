<?php

namespace App\Http\Requests\Api\V1\Auth;

use Illuminate\Foundation\Http\FormRequest;

class PasswordOtpResendRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'flow_id' => ['required', 'uuid'],
        ];
    }
}