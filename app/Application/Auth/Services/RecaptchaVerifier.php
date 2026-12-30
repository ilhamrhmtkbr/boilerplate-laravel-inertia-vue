<?php

declare(strict_types=1);

namespace App\Application\Auth\Services;

use App\Domain\Shared\Exceptions\BusinessRuleException;
use App\Domain\Shared\Exceptions\ServiceUnavailableException;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/** Verifikasi Google reCAPTCHA v3. */
final class RecaptchaVerifier
{
    private const VERIFY_URL = 'https://www.google.com/recaptcha/api/siteverify';

    public function verify(?string $token, string $action, ?string $ip = null): void
    {
        if (! config('ddd.recaptcha.enabled')) {
            return;
        }

        $secret = (string) config('ddd.recaptcha.secret_key');

        if ($secret === '') {
            // Gagal tertutup: aktif tetapi belum dikonfigurasi tidak boleh lolos.
            Log::error('reCAPTCHA aktif tetapi RECAPTCHA_SECRET_KEY kosong.');
            throw new ServiceUnavailableException('reCAPTCHA is not configured.');
        }

        try {
            $response = Http::asForm()->timeout(5)->post(self::VERIFY_URL, array_filter([
                'secret' => $secret,
                'response' => (string) $token,
                'remoteip' => $ip,
            ]));
        } catch (ConnectionException) {
            throw new ServiceUnavailableException('reCAPTCHA verification is temporarily unavailable.');
        }

        if (! $response->successful()) {
            throw new ServiceUnavailableException('reCAPTCHA verification is temporarily unavailable.');
        }

        $passed = $response->json('success') === true
            && $response->json('action') === $action
            && (float) $response->json('score', 0) >= (float) config('ddd.recaptcha.min_score', 0.5);

        if (! $passed) {
            Log::warning('reCAPTCHA ditolak.', [
                'action' => $action,
                'score' => $response->json('score'),
                'errors' => $response->json('error-codes'),
            ]);

            throw new BusinessRuleException('reCAPTCHA verification failed.');
        }
    }
}
