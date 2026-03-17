<?php

namespace App\Http\Requests\Api\V1\Auth;

use Illuminate\Foundation\Http\FormRequest;

class PasswordOtpVerifyRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'flow_id' => ['required', 'uuid'],
            'otp_code' => ['required', 'digits:6'],
        ];
    }
}