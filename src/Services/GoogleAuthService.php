<?php
/**
 * HirePilot AI — Google OAuth 2.0 Service
 * Author: Olied Ahmed Chowdhury (ID: 242-134-017, Batch: 7th)
 */

declare(strict_types=1);

namespace HirePilot\Services;

class GoogleAuthService
{
    private string $clientId;
    private string $clientSecret;
    private string $redirectUri;

    public function __construct()
    {
        $this->clientId     = (string) config('google.client_id', '');
        $this->clientSecret = (string) config('google.client_secret', '');
        $configuredUri      = trim((string) config('google.redirect_uri', ''));
        $this->redirectUri  = $configuredUri !== '' ? $configuredUri : (BASE_URL . '/callback');
    }

    public function isConfigured(): bool
    {
        return $this->clientId !== '' && $this->clientSecret !== '';
    }

    public function getAuthUrl(string $state): string
    {
        $params = [
            'client_id'     => $this->clientId,
            'redirect_uri'  => $this->redirectUri,
            'response_type' => 'code',
            'scope'         => 'openid email profile',
            'state'         => $state,
            'access_type' => 'online',
            'prompt'        => 'select_account',
        ];

        return 'https://accounts.google.com/o/oauth2/v2/auth?' . http_build_query($params);
    }

    /**
     * Exchange authorization code for access token and fetch Google user profile.
     *
     * @return array{email:string, name:string, sub:string}
     */
    public function fetchUserFromCode(string $code): array
    {
        if (!$this->isConfigured()) {
            throw new \RuntimeException('Google OAuth is not configured on this server.');
        }

        $ch = curl_init('https://oauth2.googleapis.com/token');
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => http_build_query([
                'code'          => $code,
                'client_id'     => $this->clientId,
                'client_secret' => $this->clientSecret,
                'redirect_uri'  => $this->redirectUri,
                'grant_type'    => 'authorization_code',
            ]),
            CURLOPT_HTTPHEADER     => ['Content-Type: application/x-www-form-urlencoded'],
            CURLOPT_TIMEOUT        => 15,
            CURLOPT_CONNECTTIMEOUT => 8,
            CURLOPT_SSL_VERIFYPEER => true,
        ]);

        $raw  = curl_exec($ch);
        $err  = curl_error($ch);
        $http = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($err !== '' || $http < 200 || $http >= 300 || !$raw) {
            throw new \RuntimeException('Failed to verify Google authorization code.');
        }

        $tokenData   = json_decode($raw, true);
        $accessToken = (string) ($tokenData['access_token'] ?? '');
        if ($accessToken === '') {
            throw new \RuntimeException('Google OAuth did not return an access token.');
        }

        $chUser = curl_init('https://www.googleapis.com/oauth2/v3/userinfo');
        curl_setopt_array($chUser, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER     => ['Authorization: Bearer ' . $accessToken],
            CURLOPT_TIMEOUT        => 15,
            CURLOPT_CONNECTTIMEOUT => 8,
            CURLOPT_SSL_VERIFYPEER => true,
        ]);

        $userRaw  = curl_exec($chUser);
        $userErr  = curl_error($chUser);
        $userHttp = (int) curl_getinfo($chUser, CURLINFO_HTTP_CODE);
        curl_close($chUser);

        if ($userErr !== '' || $userHttp < 200 || $userHttp >= 300 || !$userRaw) {
            throw new \RuntimeException('Unable to fetch Google profile information.');
        }

        $profile = json_decode($userRaw, true);
        $email   = strtolower(trim((string) ($profile['email'] ?? '')));
        $name    = trim((string) ($profile['name'] ?? 'Google User'));

        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new \RuntimeException('Google account did not provide a valid email address.');
        }

        return [
            'email' => $email,
            'name'  => $name !== '' ? $name : 'Candidate',
            'sub'   => (string) ($profile['sub'] ?? ''),
        ];
    }
}
