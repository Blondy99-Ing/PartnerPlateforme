<?php

namespace App\Services\Auth;

use App\Models\User;
use App\Support\Phone;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Laravel\Sanctum\PersonalAccessToken;

class AuthService
{
    /**
     * @return array{token:string, user:User}
     */
    public function login(string $login, string $password, string $deviceName = 'api'): array
    {
        $login = trim($login);

        if (str_contains($login, '@')) {
            $user = User::query()
                ->with('role')
                ->where('email', strtolower($login))
                ->first();
        } else {
            $candidates = Phone::candidates($login);

            if (empty($candidates)) {
                throw ValidationException::withMessages([
                    'login' => ['Numéro de téléphone invalide'],
                ]);
            }

            $user = User::query()
                ->with('role')
                ->whereIn('phone', $candidates)
                ->first();
        }

        if (!$user || !Hash::check($password, $user->password)) {
            throw ValidationException::withMessages([
                'login' => ['Login ou mot de passe incorrect'],
            ]);
        }

        $token = $user->createToken($deviceName ?: 'api')->plainTextToken;

        return ['token' => $token, 'user' => $user];
    }

    public function logoutCurrentToken(?User $user, ?PersonalAccessToken $token): void
    {
        if (!$user || !$token) {
            // Le controller est déjà derrière auth:sanctum, donc cas très rare
            abort(401, 'Non authentifié');
        }

        $token->delete();
    }

    public function logoutAllTokens(?User $user): void
    {
        if (!$user) {
            abort(401, 'Non authentifié');
        }

        $user->tokens()->delete();
    }
}