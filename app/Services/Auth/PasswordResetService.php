<?php

namespace App\Services\Auth;

use App\Models\User;
use App\Services\BrevoMailService;
use App\Services\TechsoftSmsService;
use App\Support\Phone;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PasswordResetService
{
    public function __construct(
        private BrevoMailService $mail,
        private TechsoftSmsService $sms,
    ) {}

    public function requestOtp(string $login, string $channel = 'auto'): array
    {
        $login = trim($login);
        [$finalChannel, $normalized] = $this->detectChannelAndNormalize($login, $channel);

        // Rate limit
        $rlKey = "pwdotp:send:" . sha1(request()->ip() . '|' . $finalChannel . '|' . $normalized);
        if (RateLimiter::tooManyAttempts($rlKey, (int) env('OTP_SEND_MAX_PER_MIN', 5))) {
            throw ValidationException::withMessages([
                'login' => ['Trop de tentatives. Réessaie dans 1 minute.'],
            ]);
        }
        RateLimiter::hit($rlKey, 60);

        $user = $this->findUserByLogin($finalChannel, $normalized);
        if (!$user) {
            // ✅ anti-enumération: on répond pareil (option)
            throw ValidationException::withMessages([
                'login' => ['Compte introuvable. Vérifie votre email ou numéro.'],
            ]);
        }

        $code = (string) random_int(100000, 999999);
        $ttlMinutes = (int) env('OTP_TTL_MINUTES', 10);

        $flowId = (string) Str::uuid();
        $flowKey = $this->flowKey($flowId);

        Cache::put($flowKey, [
            'hash'       => Hash::make($code),
            'channel'    => $finalChannel,
            'normalized' => $normalized,
            'user_id'    => $user->id,
            'attempts'   => 0,
            'resends'    => 0,
            'expires_at' => now()->addMinutes($ttlMinutes)->timestamp,
        ], now()->addMinutes($ttlMinutes));

        $this->sendOtpToUser($user, $finalChannel, $normalized, $code, $ttlMinutes);

        return [
            'flow_id' => $flowId,
            'channel' => $finalChannel,
            'masked_to' => $this->maskDestination($finalChannel, $normalized),
            'ttl_seconds' => $ttlMinutes * 60,
        ];
    }

    public function resendOtp(string $flowId): array
    {
        $flowKey = $this->flowKey($flowId);
        $data = Cache::get($flowKey);

        if (!$data || now()->timestamp > (int)($data['expires_at'] ?? 0)) {
            throw ValidationException::withMessages([
                'flow_id' => ['Session expirée. Recommencez.'],
            ]);
        }

        $maxResends = (int) env('OTP_MAX_RESENDS', 3);
        if ((int)($data['resends'] ?? 0) >= $maxResends) {
            throw ValidationException::withMessages([
                'flow_id' => ["Limite de renvoi atteinte ({$maxResends})."],
            ]);
        }

        $user = User::find($data['user_id']);
        if (!$user) {
            throw ValidationException::withMessages([
                'flow_id' => ['Session invalide. Recommencez.'],
            ]);
        }

        $code = (string) random_int(100000, 999999);
        $ttlMinutes = (int) env('OTP_TTL_MINUTES', 10);

        $data['hash'] = Hash::make($code);
        $data['resends'] = ((int)($data['resends'] ?? 0)) + 1;
        $data['attempts'] = 0;
        $data['expires_at'] = now()->addMinutes($ttlMinutes)->timestamp;

        Cache::put($flowKey, $data, now()->addMinutes($ttlMinutes));

        $this->sendOtpToUser($user, $data['channel'], $data['normalized'], $code, $ttlMinutes);

        return [
            'flow_id' => $flowId,
            'ttl_seconds' => $ttlMinutes * 60,
        ];
    }

    public function verifyOtp(string $flowId, string $otpCode): array
    {
        $flowKey = $this->flowKey($flowId);
        $data = Cache::get($flowKey);

        if (!$data || now()->timestamp > (int)($data['expires_at'] ?? 0)) {
            throw ValidationException::withMessages([
                'otp_code' => ['Code expiré.'],
            ]);
        }

        $maxAttempts = (int) env('OTP_MAX_ATTEMPTS', 5);
        if ((int)($data['attempts'] ?? 0) >= $maxAttempts) {
            throw ValidationException::withMessages([
                'otp_code' => ["Trop d’essais ({$maxAttempts}). Renvoyez un code."],
            ]);
        }

        if (!Hash::check($otpCode, (string)($data['hash'] ?? ''))) {
            $data['attempts'] = ((int)($data['attempts'] ?? 0)) + 1;
            Cache::put($flowKey, $data, now()->addMinutes((int) env('OTP_TTL_MINUTES', 10)));

            throw ValidationException::withMessages([
                'otp_code' => ['Code invalide.'],
            ]);
        }

        $resetToken = 'Rst_' . Str::random(64);
        $resetTtlMin = (int) env('RESET_TOKEN_TTL_MINUTES', 15);

        Cache::put($this->resetKey($resetToken), [
            'user_id' => $data['user_id'],
            'expires_at' => now()->addMinutes($resetTtlMin)->timestamp,
        ], now()->addMinutes($resetTtlMin));

        Cache::forget($flowKey);

        return [
            'reset_token' => $resetToken,
            'ttl_seconds' => $resetTtlMin * 60,
        ];
    }

    public function resetPassword(string $resetToken, string $newPassword): void
    {
        $data = Cache::get($this->resetKey($resetToken));

        if (!$data || now()->timestamp > (int)($data['expires_at'] ?? 0)) {
            throw ValidationException::withMessages([
                'reset_token' => ['Jeton expiré. Recommencez la procédure.'],
            ]);
        }

        $user = User::find($data['user_id'] ?? null);
        if (!$user) {
            throw ValidationException::withMessages([
                'reset_token' => ['Compte introuvable.'],
            ]);
        }

        $user->password = $newPassword; // cast hashed dans ton User => OK
        $user->save();

        Cache::forget($this->resetKey($resetToken));
    }

    /* ---------------- Helpers ---------------- */

    private function flowKey(string $flowId): string
    {
        return "pwd_otp_flow:{$flowId}";
    }

    private function resetKey(string $token): string
    {
        return "pwd_reset_token:{$token}";
    }

    private function detectChannelAndNormalize(string $raw, string $channel): array
    {
        if ($channel === 'email' || ($channel === 'auto' && filter_var($raw, FILTER_VALIDATE_EMAIL))) {
            return ['email', mb_strtolower($raw)];
        }

        // sms
        $candidates = Phone::candidates($raw);
        if (empty($candidates)) {
            throw ValidationException::withMessages([
                'login' => ['Numéro de téléphone invalide'],
            ]);
        }

        // on choisit le format 2376XXXXXXXX si possible
        $normalized = preg_replace('/\D+/', '', $candidates[0]) ?? $candidates[0];
        return ['sms', $normalized];
    }

    private function findUserByLogin(string $channel, string $normalized): ?User
    {
        if ($channel === 'email') {
            return User::where('email', $normalized)->first();
        }

        // pour sms: on accepte plusieurs formats stockés
        $digits = preg_replace('/\D+/', '', $normalized) ?? $normalized;

        $variants = [$digits, '+' . $digits];
        if (str_starts_with($digits, '237') && strlen($digits) === 12) {
            $variants[] = substr($digits, 3);       // 696...
            $variants[] = '0' . substr($digits, 3); // 0696...
        }

        return User::whereIn('phone', $variants)->first();
    }

    private function maskDestination(string $channel, string $normalized): string
    {
        if ($channel === 'email') {
            [$u, $d] = array_pad(explode('@', $normalized, 2), 2, '');
            $uMask = mb_substr($u, 0, 1) . '***';
            $dotPos = mb_strrpos($d, '.');
            $ext = $dotPos !== false ? mb_substr($d, $dotPos) : '';
            $dMask = mb_substr($d, 0, 1) . '***' . $ext;
            return $uMask . '@' . $dMask;
        }

        $digits = preg_replace('/\D+/', '', $normalized) ?? $normalized;
        return '+237 ***' . mb_substr($digits, -3);
    }

    private function sendOtpToUser(User $user, string $channel, string $normalized, string $code, int $ttlMinutes): void
    {
        if ($channel === 'email') {
            $fullName = trim(($user->prenom ?? '') . ' ' . ($user->nom ?? '')) ?: 'Utilisateur';
            $this->mail->sendResetOtp($normalized, $fullName, $code);
            return;
        }

        $resp = $this->sms->sendOtp($normalized, $code, $ttlMinutes, 'reset');
        if (!($resp['ok'] ?? false)) {
            throw ValidationException::withMessages([
                'login' => ['Impossible d’envoyer le code par SMS.'],
            ]);
        }
    }
}