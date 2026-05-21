<?php

declare(strict_types=1);

namespace App\Application\Auth\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * GoogleAuthService — validates Google Sign-In ID tokens.
 * Uses Google tokeninfo endpoint (no SDK required).
 *
 * config/services.php:
 *   'google' => ['client_id' => env('GOOGLE_CLIENT_ID')],
 */
class GoogleAuthService
{
    private const TOKEN_INFO_URL = 'https://oauth2.googleapis.com/tokeninfo';

    /**
     * @return array{sub: string, email: string, name: string, picture: string}
     * @throws \DomainException if token invalid/expired or audience mismatch
     */
    public function validateIdToken(string $idToken): array
    {
        if (empty($idToken)) {
            throw new \DomainException('Google ID token is required.', 422);
        }

        $response = Http::timeout(5)->get(self::TOKEN_INFO_URL, ['id_token' => $idToken]);

        if (!$response->successful()) {
            throw $response->status() === 400
                ? new \DomainException('Invalid Google ID token.', 422)
                : new \DomainException('Google authentication service unavailable.', 503);
        }

        $payload  = $response->json();
        $clientId = config('services.google.client_id');

        if (!empty($clientId) && ($payload['aud'] ?? '') !== $clientId) {
            Log::warning('GoogleAuth: audience mismatch.', ['received' => $payload['aud'] ?? 'none']);
            throw new \DomainException('Google token audience mismatch.', 422);
        }

        if (!isset($payload['exp']) || (int) $payload['exp'] < time()) {
            throw new \DomainException('Google ID token has expired.', 422);
        }

        if (($payload['email_verified'] ?? 'false') !== 'true') {
            throw new \DomainException('Google account email is not verified.', 422);
        }

        if (empty($payload['sub']) || empty($payload['email'])) {
            throw new \DomainException('Google token payload missing required fields.', 422);
        }

        return [
            'sub'     => $payload['sub'],
            'email'   => $payload['email'],
            'name'    => $payload['name']    ?? '',
            'picture' => $payload['picture'] ?? '',
        ];
    }
}
