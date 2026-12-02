<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class TurnstileService
{
    public function enabled(): bool
    {
        return (bool) config('services.turnstile.enabled');
    }

    public function actionForRoute(?string $routeName): ?string
    {
        return config('services.turnstile.route_actions')[$routeName] ?? null;
    }

    public function verify(?string $token, ?string $ip, string $expectedAction): void
    {
        if (! $this->enabled()) {
            return;
        }
        if (blank(config('services.turnstile.secret_key'))) {
            Log::error('Turnstile is enabled but TURNSTILE_SECRET_KEY is missing.');
            throw ValidationException::withMessages(['turnstile' => __('turnstile.unavailable')]);
        }
        $expectedHostnames = config('services.turnstile.hostnames', []);
        if ($expectedHostnames === []) {
            Log::error('Turnstile is enabled but TURNSTILE_HOSTNAMES is missing.');
            throw ValidationException::withMessages(['turnstile' => __('turnstile.unavailable')]);
        }
        if (blank($token) || mb_strlen($token) > 2048) {
            throw ValidationException::withMessages(['turnstile' => __('turnstile.required')]);
        }
        try {
            $response = Http::asForm()->acceptJson()->timeout(8)->post('https://challenges.cloudflare.com/turnstile/v0/siteverify', array_filter([
                'secret' => config('services.turnstile.secret_key'), 'response' => $token, 'remoteip' => $ip,
            ]))->throw()->json();
        } catch (\Throwable $exception) {
            report($exception);
            throw ValidationException::withMessages(['turnstile' => __('turnstile.unavailable')]);
        }
        if (! ($response['success'] ?? false)
            || ($response['action'] ?? null) !== $expectedAction
            || ! in_array($response['hostname'] ?? null, $expectedHostnames, true)) {
            Log::notice('Turnstile verification rejected.', [
                'errors' => $response['error-codes'] ?? [],
                'hostname' => $response['hostname'] ?? null,
                'action' => $response['action'] ?? null,
            ]);
            throw ValidationException::withMessages(['turnstile' => __('turnstile.failed')]);
        }
    }
}
