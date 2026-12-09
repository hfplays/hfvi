<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class App extends BaseConfig
{
    public string $baseURL = 'http://localhost:8080/';

    /**
     * @var list<string>
     */
    public array $allowedHostnames = [];

    public string $indexPage = '';

    public string $uriProtocol = 'REQUEST_URI';

    public string $permittedURIChars = 'a-z 0-9~%.:_\-';

    public string $defaultLocale = 'en';

    public bool $negotiateLocale = false;

    /**
     * @var list<string>
     */
    public array $supportedLocales = ['en'];

    public string $appTimezone = 'UTC';

    public string $charset = 'UTF-8';

    public bool $forceGlobalSecureRequests = false;

    /**
     * Reverse proxy IPs trusted for X-Forwarded-* headers (Cloudflare Tunnel / Cloud Run / Nginx).
     *
     * @var array<string, string>|list<string>
     */
    public array $proxyIPs = [
        '127.0.0.1' => 'REMOTE_ADDR',
        '::1'       => 'REMOTE_ADDR',
    ];

    public bool $CSPEnabled = false;

    public function __construct()
    {
        parent::__construct();

        $envBaseUrl = env('app.baseURL');
        if (is_string($envBaseUrl) && $envBaseUrl !== '') {
            $this->baseURL = rtrim($envBaseUrl, '/') . '/';
        }

        $trustProxy = env('TRUST_PROXY');
        if (is_string($trustProxy) && trim($trustProxy) !== '') {
            $ips = [];
            foreach (explode(',', $trustProxy) as $entry) {
                $trimmed = trim($entry);
                if ($trimmed !== '' && strtolower($trimmed) !== 'loopback') {
                    $ips[$trimmed] = 'REMOTE_ADDR';
                } elseif (strtolower($trimmed) === 'loopback') {
                    $ips['127.0.0.1'] = 'REMOTE_ADDR';
                    $ips['::1']       = 'REMOTE_ADDR';
                }
            }
            if ($ips !== []) {
                $this->proxyIPs = $ips;
            }
        }
    }
}
