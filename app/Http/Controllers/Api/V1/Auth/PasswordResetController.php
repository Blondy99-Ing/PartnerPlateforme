<?php

namespace App\Http\Controllers\Api\V1\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Auth\PasswordOtpRequest;
use App\Http\Requests\Api\V1\Auth\PasswordOtpResendRequest;
use App\Http\Requests\Api\V1\Auth\PasswordOtpVerifyRequest;
use App\Http\Requests\Api\V1\Auth\PasswordResetRequest;
use App\Services\Auth\PasswordResetService;

class PasswordResetController extends Controller
{
    public function __construct(private PasswordResetService $service) {}

    public function requestOtp(PasswordOtpRequest $request)
    {
        $res = $this->service->requestOtp(
            login: $request->string('login')->toString(),
            channel: $request->input('channel', 'auto')
        );

        return response()->json([
            'success' => true,
            'message' => 'Code envoyé',
            'data' => $res,
        ], 200);
    }

    public function resendOtp(PasswordOtpResendRequest $request)
    {
        $res = $this->service->resendOtp($request->string('flow_id')->toString());

        return response()->json([
            'success' => true,
            'message' => 'Code renvoyé',
            'data' => $res,
        ], 200);
    }

    public function verifyOtp(PasswordOtpVerifyRequest $request)
    {
        $res = $this->service->verifyOtp(
            flowId: $request->string('flow_id')->toString(),
            otpCode: $request->string('otp_code')->toString()
        );

        return response()->json([
            'success' => true,
            'message' => 'OTP vérifié',
            'data' => $res,
        ], 200);
    }

    public function resetPassword(PasswordResetRequest $request)
    {
        $this->service->resetPassword(
            resetToken: $request->string('reset_token')->toString(),
            newPassword: $request->string('password')->toString()
        );

        return response()->json([
            'success' => true,
            'message' => 'Mot de passe mis à jour',
            'data' => null,
        ], 200);
    }
}