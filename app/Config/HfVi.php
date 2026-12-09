<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class HfVi extends BaseConfig
{
    public string $adminUsername = '';
    public string $adminPassword = '';
    public string $adminPasswordHash = '';
    public string $sessionSecret = '';
    public string $contactEmail = 'contact@hfplays.com';
    public string $siteUrl = 'https://games.hfplays.com';
    public string $appUrl = '';
    public string $redisUrl = '';
    public string $redisHost = '';
    public int $redisPort = 6379;
    public string $redisPassword = '';
    public int $redisDb = 0;
    public string $statusApiUrl = '';
    public string $statusIngestToken = '';
    public string $statusHealthcheckUrl = 'https://games.hfplays.com/';

    public function __construct()
    {
        parent::__construct();

        $this->adminUsername        = trim((string) (env('ADMIN_USERNAME') ?? ''));
        $this->adminPassword        = (string) (env('ADMIN_PASSWORD') ?? '');
        $this->adminPasswordHash    = trim((string) (env('ADMIN_PASSWORD_HASH') ?? ''));
        $this->sessionSecret        = trim((string) (env('SESSION_SECRET') ?? ''));
        $this->contactEmail         = trim((string) (env('CONTACT_EMAIL') ?: 'contact@hfplays.com'));
        $this->siteUrl              = rtrim(trim((string) (env('SITE_URL') ?: 'https://games.hfplays.com')), '/');
        $this->appUrl               = trim((string) (env('APP_URL') ?? ''));
        $this->redisUrl             = trim((string) (env('REDIS_URL') ?: env('REDIS_URI') ?: ''));
        $this->redisHost            = trim((string) (env('REDIS_HOST') ?? ''));
        $this->redisPort            = (int) (env('REDIS_PORT') ?: 6379);
        $this->redisPassword        = (string) (env('REDIS_PASSWORD') ?? '');
        $this->redisDb              = (int) (env('REDIS_DB') ?: 0);
        $this->statusApiUrl         = trim((string) (env('STATUS_API_URL') ?? ''));
        $this->statusIngestToken    = trim((string) (env('STATUS_INGEST_TOKEN') ?? ''));
        $this->statusHealthcheckUrl = trim((string) (env('STATUS_HEALTHCHECK_URL') ?: 'https://games.hfplays.com/'));
    }

    public function getSigningSecret(): string
    {
        if (
            $this->sessionSecret !== '' &&
            $this->sessionSecret !== 'hf-games-secret-key-2026' &&
            strlen($this->sessionSecret) >= 32 &&
            ! preg_match('/^(your|replace|change|example)/i', $this->sessionSecret)
        ) {
            return $this->sessionSecret;
        }

        // Fallback to CodeIgniter encryption key or a persistent writable secret key
        $encKey = trim((string) (env('encryption.key') ?? ''));
        if (strlen($encKey) >= 32) {
            return $encKey;
        }

        $secretFile = WRITEPATH . 'session/.hfvi_signing_key';
        if (is_file($secretFile)) {
            $stored = trim((string) @file_get_contents($secretFile));
            if (strlen($stored) >= 32) {
                return $stored;
            }
        }

        $generated = bin2hex(random_bytes(32));
        if (is_dir(dirname($secretFile))) {
            @file_put_contents($secretFile, $generated, LOCK_EX);
            @chmod($secretFile, 0600);
        }

        return $generated;
    }
}
