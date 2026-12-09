<?php

namespace App\Libraries;

use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\ResponseInterface;
use Config\HfVi;

class AdminAuthService
{
    public const SESSION_COOKIE_NAME = 'hf_admin_session';
    public const SESSION_DURATION_SEC = 86400; // 24 hours

    public function __construct(private readonly HfVi $config)
    {
    }

    private function base64UrlEncode(string $data): string
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    private function base64UrlDecode(string $data): string|false
    {
        $remainder = strlen($data) % 4;
        if ($remainder !== 0) {
            $data .= str_repeat('=', 4 - $remainder);
        }

        return base64_decode(strtr($data, '-_', '+/'), true);
    }

    /**
     * @param array<string, mixed> $payload
     */
    public function createSignedToken(array $payload): string
    {
        $jsonStr    = (string) json_encode($payload, JSON_UNESCAPED_SLASHES);
        $dataBase64 = $this->base64UrlEncode($jsonStr);
        $rawSig     = hash_hmac('sha256', $dataBase64, $this->config->getSigningSecret(), true);

        return $dataBase64 . '.' . $this->base64UrlEncode($rawSig);
    }

    /**
     * @return array<string, mixed>|null
     */
    public function verifySignedToken(?string $token): ?array
    {
        if (! is_string($token) || $token === '') {
            return null;
        }

        $parts = explode('.', $token);
        if (count($parts) !== 2) {
            return null;
        }

        [$dataBase64, $providedSig] = $parts;
        $expectedRawSig = hash_hmac('sha256', $dataBase64, $this->config->getSigningSecret(), true);
        $expectedSig    = $this->base64UrlEncode($expectedRawSig);

        if (! hash_equals($expectedSig, $providedSig)) {
            return null;
        }

        $jsonStr = $this->base64UrlDecode($dataBase64);
        if ($jsonStr === false) {
            return null;
        }

        $payload = json_decode($jsonStr, true);
        if (! is_array($payload) || empty($payload['exp']) || (time() * 1000) > (int) $payload['exp']) {
            return null;
        }

        return $payload;
    }

    public function verifyAdminCredentials(?string $inputUser, ?string $inputPass): bool
    {
        if (! is_string($inputUser) || ! is_string($inputPass) || $inputUser === '' || $inputPass === '') {
            return false;
        }

        $configuredUser = strtolower(trim($this->config->adminUsername));
        if ($configuredUser === '' || preg_match('/^(your|replace|change|example)/i', $configuredUser) === 1) {
            return false;
        }

        $cleanUser   = strtolower(trim($inputUser));
        $isUserMatch = hash_equals($configuredUser, $cleanUser);

        if ($this->config->adminPasswordHash !== '') {
            return $isUserMatch && password_verify($inputPass, $this->config->adminPasswordHash);
        }

        $configuredPass = $this->config->adminPassword;
        if (
            trim($configuredPass) === '' ||
            trim($configuredPass) === 'hfadmin2026' ||
            strlen(trim($configuredPass)) < 12 ||
            preg_match('/^(your|replace|change|example)/i', trim($configuredPass)) === 1
        ) {
            return false;
        }

        return $isUserMatch && hash_equals($configuredPass, $inputPass);
    }

    public function isTrustedProxyPeer(IncomingRequest $request): bool
    {
        $remoteIp = (string) ($request->getServer('REMOTE_ADDR') ?? '');
        if ($remoteIp === '') {
            return false;
        }

        return $remoteIp === '127.0.0.1'
            || $remoteIp === '::1'
            || $remoteIp === '::ffff:127.0.0.1'
            || str_starts_with($remoteIp, '127.')
            || str_starts_with($remoteIp, '169.254.')
            || str_starts_with($remoteIp, '::ffff:169.254.');
    }

    public function isRequestSecure(IncomingRequest $request): bool
    {
        if ($request->isSecure()) {
            return true;
        }

        if ($this->isTrustedProxyPeer($request)) {
            $cfVisitor = $request->getHeaderLine('cf-visitor');
            if ($cfVisitor !== '' && str_contains($cfVisitor, '"scheme":"https"')) {
                return true;
            }

            $proto = $request->getHeaderLine('x-forwarded-proto');
            if ($proto !== '') {
                $protos = array_map(static fn (string $p): string => strtolower(trim($p)), explode(',', $proto));
                if (in_array('https', $protos, true)) {
                    return true;
                }
            }

            if (strtolower($request->getHeaderLine('x-forwarded-ssl')) === 'on') {
                return true;
            }
        }

        return false;
    }

    public function createAdminSession(IncomingRequest $request, ResponseInterface $response, string $username): string
    {
        $payload = [
            'u'   => $username,
            'r'   => 'admin',
            'exp' => (time() + self::SESSION_DURATION_SEC) * 1000,
        ];

        $token   = $this->createSignedToken($payload);
        $isHttps = $this->isRequestSecure($request);

        setcookie(self::SESSION_COOKIE_NAME, $token, [
            'expires'  => time() + self::SESSION_DURATION_SEC,
            'path'     => '/',
            'secure'   => $isHttps,
            'httponly' => true,
            'samesite' => $isHttps ? 'None' : 'Lax',
        ]);

        // Also keep CodeIgniter session synchronized
        session()->set([
            'hf_admin_user' => $username,
            'hf_admin_role' => 'admin',
        ]);

        return $token;
    }

    public function clearAdminSession(IncomingRequest $request, ResponseInterface $response): void
    {
        $isHttps = $this->isRequestSecure($request);
        setcookie(self::SESSION_COOKIE_NAME, '', [
            'expires'  => time() - 3600,
            'path'     => '/',
            'secure'   => $isHttps,
            'httponly' => true,
            'samesite' => $isHttps ? 'None' : 'Lax',
        ]);

        session()->remove(['hf_admin_user', 'hf_admin_role']);
    }

    /**
     * @return array{isAuthenticated: bool, isAuthorized: bool, user: ?string, authType: string}
     */
    public function getAdminAuthStatus(IncomingRequest $request, ?ResponseInterface $response = null): array
    {
        // 1. Check Session Cookie
        $cookieToken = $request->getCookie(self::SESSION_COOKIE_NAME);
        if (is_string($cookieToken) && $cookieToken !== '') {
            $payload = $this->verifySignedToken($cookieToken);
            if ($payload !== null) {
                return [
                    'isAuthenticated' => true,
                    'isAuthorized'    => ($payload['r'] ?? '') === 'admin',
                    'user'            => (string) ($payload['u'] ?? ''),
                    'authType'        => 'cookie',
                ];
            }
        }

        // 2. Check CI4 server-side session fallback
        $sessionUser = session()->get('hf_admin_user');
        $sessionRole = session()->get('hf_admin_role');
        if (is_string($sessionUser) && $sessionUser !== '') {
            return [
                'isAuthenticated' => true,
                'isAuthorized'    => $sessionRole === 'admin',
                'user'            => $sessionUser,
                'authType'        => 'cookie',
            ];
        }

        // 3. Check custom X-Admin-Token header
        $customHeaderToken = $request->getHeaderLine('x-admin-token');
        if ($customHeaderToken !== '') {
            $payload = $this->verifySignedToken($customHeaderToken);
            if ($payload !== null) {
                if (($payload['r'] ?? '') === 'admin' && $response !== null) {
                    $this->createAdminSession($request, $response, (string) $payload['u']);
                }
                return [
                    'isAuthenticated' => true,
                    'isAuthorized'    => ($payload['r'] ?? '') === 'admin',
                    'user'            => (string) ($payload['u'] ?? ''),
                    'authType'        => 'header_token',
                ];
            }
        }

        // 4. Fallback to HTTP Authorization Header (Bearer Token or Basic Auth)
        $authHeader = $request->getHeaderLine('Authorization');
        if ($authHeader !== '') {
            if (str_starts_with($authHeader, 'Bearer ')) {
                $bearerToken = trim(substr($authHeader, 7));
                $payload     = $this->verifySignedToken($bearerToken);
                if ($payload !== null) {
                    if (($payload['r'] ?? '') === 'admin' && $response !== null) {
                        $this->createAdminSession($request, $response, (string) $payload['u']);
                    }
                    return [
                        'isAuthenticated' => true,
                        'isAuthorized'    => ($payload['r'] ?? '') === 'admin',
                        'user'            => (string) ($payload['u'] ?? ''),
                        'authType'        => 'bearer_token',
                    ];
                }
            } elseif (str_starts_with($authHeader, 'Basic ')) {
                $decoded = base64_decode(substr($authHeader, 6), true);
                if ($decoded !== false && str_contains($decoded, ':')) {
                    [$user, $pass] = explode(':', $decoded, 2);
                    if ($this->verifyAdminCredentials($user, $pass)) {
                        return [
                            'isAuthenticated' => true,
                            'isAuthorized'    => true,
                            'user'            => $user,
                            'authType'        => 'basic',
                        ];
                    }
                }
            }
        }

        return [
            'isAuthenticated' => false,
            'isAuthorized'    => false,
            'user'            => null,
            'authType'        => 'none',
        ];
    }

    public function validateReturnTo(?string $rawReturnTo): string
    {
        if (! is_string($rawReturnTo) || $rawReturnTo === '') {
            return '/admin';
        }

        $decoded = rawurldecode($rawReturnTo);
        if (
            ! str_starts_with($decoded, '/admin') ||
            str_starts_with($decoded, '//') ||
            str_starts_with($decoded, '/\\') ||
            str_contains($decoded, '\\')
        ) {
            return '/admin';
        }

        if ($decoded === '/admin/login' || str_starts_with($decoded, '/admin/login?')) {
            return '/admin';
        }

        $parts = explode('?', $decoded, 2);
        if (count($parts) === 1) {
            return $parts[0];
        }

        parse_str($parts[1], $params);
        unset($params['required'], $params['loggedOut'], $params['error'], $params['auth_token']);
        $cleanSearch = http_build_query($params);

        return $cleanSearch !== '' ? $parts[0] . '?' . $cleanSearch : $parts[0];
    }

    public function isAllowedAdminOrigin(?string $sourceOrigin, IncomingRequest $request): bool
    {
        if (! is_string($sourceOrigin) || $sourceOrigin === '') {
            return false;
        }

        $parsed = @parse_url($sourceOrigin);
        if (! is_array($parsed) || empty($parsed['host'])) {
            return false;
        }

        $sourceHostname = strtolower((string) $parsed['host']);
        $sourcePort     = isset($parsed['port']) ? (string) $parsed['port'] : '';

        if (in_array($sourceHostname, ['localhost', '127.0.0.1', '::1', '[::1]'], true)) {
            return true;
        }

        if (in_array($sourceHostname, ['games.hfplays.com', 'hfplays.com'], true)) {
            return true;
        }

        if (
            str_ends_with($sourceHostname, '.run.app') ||
            str_ends_with($sourceHostname, '.google.com') ||
            str_ends_with($sourceHostname, '.googleusercontent.com')
        ) {
            return true;
        }

        if ($this->config->appUrl !== '') {
            $appParsed = @parse_url($this->config->appUrl);
            if (is_array($appParsed) && strtolower((string) ($appParsed['host'] ?? '')) === $sourceHostname) {
                return true;
            }
        }

        $hostHeader = $request->getHeaderLine('Host');
        if ($hostHeader !== '') {
            $hostParts = explode(':', $hostHeader, 2);
            $hostName  = strtolower($hostParts[0]);
            $hostPort  = $hostParts[1] ?? '';
            if ($hostName === $sourceHostname && ($hostPort === '' || $sourcePort === '' || $hostPort === $sourcePort)) {
                return true;
            }
        }

        if ($this->isTrustedProxyPeer($request)) {
            $forwardedHost = $request->getHeaderLine('X-Forwarded-Host');
            if ($forwardedHost !== '') {
                $first     = trim(explode(',', $forwardedHost)[0]);
                $fwdParts  = explode(':', $first, 2);
                $fwdName   = strtolower($fwdParts[0]);
                $fwdPort   = $fwdParts[1] ?? '';
                if ($fwdName === $sourceHostname && ($fwdPort === '' || $sourcePort === '' || $fwdPort === $sourcePort)) {
                    return true;
                }
            }
        }

        return false;
    }
}
