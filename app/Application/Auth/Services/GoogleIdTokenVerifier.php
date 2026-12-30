<?php

declare(strict_types=1);

namespace App\Application\Auth\Services;

use App\Domain\Shared\Exceptions\BusinessRuleException;
use App\Domain\Shared\Exceptions\ServiceUnavailableException;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

/** Verifikasi ID token dari Google Sign-In. */
final class GoogleIdTokenVerifier
{
    private const TOKEN_INFO_URL = 'https://oauth2.googleapis.com/tokeninfo';

    private const ISSUERS = ['accounts.google.com', 'https://accounts.google.com'];

    /** @return array{sub: string, email: string, name: string, avatar: ?string, authoritative: bool} */
    public function verify(string $idToken): array
    {
        $clientId = (string) config('ddd.google.client_id');

        // Tanpa client id, token milik aplikasi mana pun akan diterima, jadi ditolak.
        if ($clientId === '') {
            throw new ServiceUnavailableException('Google login is not configured.');
        }

        try {
            $response = Http::timeout(5)->get(self::TOKEN_INFO_URL, ['id_token' => $idToken]);
        } catch (ConnectionException) {
            throw new ServiceUnavailableException('Google login is temporarily unavailable.');
        }

        if ($response->serverError()) {
            throw new ServiceUnavailableException('Google login is temporarily unavailable.');
        }

        $claims = $response->successful() ? (array) $response->json() : [];

        $valid = ($claims['aud'] ?? null) === $clientId
            && in_array($claims['iss'] ?? null, self::ISSUERS, true)
            && (int) ($claims['exp'] ?? 0) > time()
            && filter_var($claims['email_verified'] ?? false, FILTER_VALIDATE_BOOLEAN)
            && ! empty($claims['sub'])
            && ! empty($claims['email']);

        if (! $valid) {
            throw new BusinessRuleException('Invalid Google ID token.');
        }

        $email = mb_strtolower((string) $claims['email']);

        return [
            'sub' => (string) $claims['sub'],
            'email' => $email,
            'name' => (string) ($claims['name'] ?? ''),
            'avatar' => isset($claims['picture']) ? (string) $claims['picture'] : null,
            'authoritative' => str_ends_with($email, '@gmail.com') || ! empty($claims['hd']),
        ];
    }
}
