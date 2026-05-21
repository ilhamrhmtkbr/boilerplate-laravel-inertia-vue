<?php

declare(strict_types=1);

namespace App\Application\Auth\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * RecaptchaService — validates Google reCAPTCHA v3 tokens.
 *
 * config/services.php:
 *   'recaptcha' => [
 *       'secret_key' => env('RECAPTCHA_SECRET_KEY'),
 *       'min_score'  => env('RECAPTCHA_MIN_SCORE', 0.5),
 *   ],
 */
class RecaptchaService
{
    private const VERIFY_URL = 'https://www.google.com/recaptcha/api/siteverify';

    /**
     * @throws \DomainException if token invalid, score too low, or service unavailable
     */
    public function validate(string $token, string $action = 'login'): void
    {
        // Skip in local/test when no token provided
        if ((app()->isLocal() || app()->runningUnitTests()) && empty($token)) {
            return;
        }

        if (empty($token)) {
            throw new \DomainException('reCAPTCHA token is required.', 422);
        }

        $response = Http::asForm()->timeout(5)->post(self::VERIFY_URL, [
            'secret'   => config('services.recaptcha.secret_key'),
            'response' => $token,
            'remoteip' => request()->ip(),
        ]);

        if (!$response->successful()) {
            throw new \DomainException('reCAPTCHA service temporarily unavailable.', 503);
        }

        $body = $response->json();

        if (!($body['success'] ?? false)) {
            $errors = implode(', ', $body['error-codes'] ?? ['unknown-error']);
            throw new \DomainException('reCAPTCHA verification failed: ' . $errors, 422);
        }

        if (($body['action'] ?? '') !== $action) {
            throw new \DomainException('reCAPTCHA action mismatch.', 422);
        }

        $minScore = (float) config('services.recaptcha.min_score', 0.5);
        $score    = (float) ($body['score'] ?? 0.0);

        if ($score < $minScore) {
            Log::warning('reCAPTCHA: score too low.', ['score' => $score, 'ip' => request()->ip()]);
            throw new \DomainException('Suspicious activity detected. Please try again.', 422);
        }
    }
}
