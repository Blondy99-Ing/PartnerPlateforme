<?php

namespace App\Http\Controllers\Web\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Auth\LoginRequest;
use App\Services\Auth\AuthService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class WebAuthController extends Controller
{
    public function __construct(private AuthService $auth) {}

    /**
     * WEB LOGIN (SESSION)
     *
     * Objectif :
     * - Utiliser la même logique que ton API (AuthService)
     * - Mais au lieu de renvoyer un token, on crée une SESSION Laravel.
     * - Aucun token n'est exposé au navigateur => sécurité maximale.
     */
    public function login(LoginRequest $request)
    {
        try {
            // device_name est utile pour l'API tokens,
            // mais ici on le garde pour réutiliser ton AuthService sans le modifier.
            $deviceName = $request->input('device_name') ?: 'partner-web';

            // 1) Réutilise la logique de login existante (validations, password, etc.)
            $result = $this->auth->login(
                $request->string('login')->toString(),
                $request->string('password')->toString(),
                $deviceName
            );

            $user = $result['user'];

            /**
             * 2) Sécurité session web
             * - remember=true : garde la session si tu veux (optionnel)
             * - regenerate() : anti session fixation (CRITIQUE)
             */
            Auth::login($user, true);
            $request->session()->regenerate();

            /**
             * 3) Réponse JSON pour ton JS
             * (tu peux aussi faire redirect()->route('dashboard') si tu veux un POST classique sans JS)
             */
            return response()->json([
                'success' => true,
                'message' => 'Connecté (session web créée)',
                'data' => [
                    'user_id' => $user->id,
                ],
            ], 200);

        } catch (ValidationException $e) {
            // Identifiants invalides ou validations
            return response()->json([
                'success' => false,
                'message' => 'Identifiants invalides',
                'errors' => $e->errors(),
            ], 422);
        }
    }

    /**
     * WEB LOGOUT (SESSION)
     */
   public function logout(Request $request)
{
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    // Si le navigateur attend du JSON (fetch), on renvoie JSON.
    if ($request->expectsJson()) {
        return response()->json([
            'success' => true,
            'message' => 'Déconnecté',
        ], 200);
    }

    // Sinon : POST classique -> redirect login
    return redirect()->route('login');
}
}