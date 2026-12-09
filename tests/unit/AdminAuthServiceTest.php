<?php

namespace Tests\Unit;

use App\Libraries\AdminAuthService;
use Config\HfVi;
use Config\Services;
use PHPUnit\Framework\TestCase;

final class AdminAuthServiceTest extends TestCase
{
    private function makeConfig(): HfVi
    {
        $config                    = new HfVi();
        $config->adminUsername     = 'isolated-admin-auth-test-user';
        $config->adminPassword     = 'isolated-admin-auth-test-password';
        $config->adminPasswordHash = '';
        $config->sessionSecret     = 'isolated-admin-auth-test-secret-longer-than-thirty-two-characters';
        $config->appUrl            = 'https://games.hfplays.com';

        return $config;
    }

    public function testVerifiesConfiguredCredentialsAndRejectsInvalidOnes(): void
    {
        $service = new AdminAuthService($this->makeConfig());

        $this->assertTrue($service->verifyAdminCredentials('isolated-admin-auth-test-user', 'isolated-admin-auth-test-password'));
        $this->assertFalse($service->verifyAdminCredentials('admin', 'isolated-admin-auth-test-password'));
        $this->assertFalse($service->verifyAdminCredentials('isolated-admin-auth-test-user', 'wrong-password'));
    }

    public function testVerifiesBcryptPasswordHashWhenConfigured(): void
    {
        $config                    = $this->makeConfig();
        $config->adminPassword     = '';
        $config->adminPasswordHash = password_hash('super-secure-password-hash-test', PASSWORD_BCRYPT);
        $service                   = new AdminAuthService($config);

        $this->assertTrue($service->verifyAdminCredentials('isolated-admin-auth-test-user', 'super-secure-password-hash-test'));
        $this->assertFalse($service->verifyAdminCredentials('isolated-admin-auth-test-user', 'wrong'));
    }

    public function testValidatesReturnToSafely(): void
    {
        $service = new AdminAuthService($this->makeConfig());

        $this->assertSame('/admin/launchers', $service->validateReturnTo('/admin/launchers'));
        $this->assertSame('/admin', $service->validateReturnTo('/admin/login?error=1'));
        $this->assertSame('/admin', $service->validateReturnTo('https://evil.example/admin'));
        $this->assertSame('/admin', $service->validateReturnTo('//evil.example/admin'));
        $this->assertSame('/admin/messages?page=2', $service->validateReturnTo('/admin/messages?page=2&required=1'));
    }

    public function testTokensAndOriginChecks(): void
    {
        $config  = $this->makeConfig();
        $service = new AdminAuthService($config);

        $token = $service->createSignedToken([
            'u'   => 'visitor',
            'r'   => 'user',
            'exp' => (time() + 60) * 1000,
        ]);
        $payload = $service->verifySignedToken($token);
        $this->assertIsArray($payload);
        $this->assertSame('visitor', $payload['u']);

        $expired = $service->createSignedToken([
            'u'   => 'admin',
            'r'   => 'admin',
            'exp' => (time() - 10) * 1000,
        ]);
        $this->assertNull($service->verifySignedToken($expired));

        $req = Services::incomingrequest();
        $req->setHeader('Host', 'localhost:3001');
        $this->assertTrue($service->isAllowedAdminOrigin('https://games.hfplays.com', $req));
        $this->assertTrue($service->isAllowedAdminOrigin('http://localhost:3001', $req));
        $this->assertFalse($service->isAllowedAdminOrigin('https://evil-hacker.com', $req));
    }
}
