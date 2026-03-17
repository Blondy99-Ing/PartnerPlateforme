<?php

namespace App\Http\Controllers\Api\V1\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Auth\LoginRequest;
use App\Http\Resources\Api\V1\Auth\AuthUserResource;
use App\Services\Auth\AuthService;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function __construct(private AuthService $auth) {}

    public function login(LoginRequest $request)
    {
        try {
            $deviceName = $request->input('device_name') ?: 'api';

            $result = $this->auth->login(
                $request->string('login')->toString(),
                $request->string('password')->toString(),
                $deviceName
            );

            return response()->json([
                'success' => true,
                'message' => 'Authentifié',
                'data' => [
                    'token' => $result['token'],
                    'token_type' => 'Bearer',
                    'user' => new AuthUserResource($result['user']),
                ],
            ], 200);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors(),
            ], 422);
        }
    }

    public function me(Request $request)
    {
        return response()->json([
            'success' => true,
            'message' => 'Me',
            'data' => [
                'user' => new AuthUserResource($request->user()),
            ],
        ], 200);
    }

    public function logout(Request $request)
    {
        $this->auth->logoutCurrentToken($request->user(), $request->user()?->currentAccessToken());

        return response()->json([
            'success' => true,
            'message' => 'Déconnecté',
            'data' => null,
        ], 200);
    }

    public function logoutAll(Request $request)
    {
        $this->auth->logoutAllTokens($request->user());

        return response()->json([
            'success' => true,
            'message' => 'Déconnecté de tous les appareils',
            'data' => null,
        ], 200);
    }
}