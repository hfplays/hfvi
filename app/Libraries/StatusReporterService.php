<?php

namespace App\Libraries;

use Config\HfVi;
use InvalidArgumentException;
use Throwable;

class StatusReporterService
{
    public const HEARTBEAT_INTERVAL_SECONDS = 300;
    public const REQUEST_TIMEOUT_SECONDS    = 10;

    public function __construct(private readonly HfVi $config)
    {
    }

    /**
     * Performs a single status heartbeat check and posts to STATUS_API_URL.
     *
     * @return array{sent: bool, status: string, code?: int, reason?: string}
     */
    public function reportOnce(): array
    {
        $apiUrl         = $this->config->statusApiUrl;
        $token          = $this->config->statusIngestToken;
        $healthcheckUrl = $this->config->statusHealthcheckUrl ?: 'https://games.hfplays.com/';

        if ($apiUrl === '' && $token === '') {
            return ['sent' => false, 'status' => 'disabled', 'reason' => 'Status reporting is not configured.'];
        }
        if ($apiUrl === '' || $token === '') {
            throw new InvalidArgumentException('Set both STATUS_API_URL and STATUS_INGEST_TOKEN to enable status reporting.');
        }

        $this->assertValidHttpUrl($apiUrl, 'STATUS_API_URL');
        $this->assertValidHttpUrl($healthcheckUrl, 'STATUS_HEALTHCHECK_URL');

        $client = \Config\Services::curlrequest([
            'timeout'     => self::REQUEST_TIMEOUT_SECONDS,
            'http_errors' => false,
        ]);

        $serviceStatus = 'down';
        try {
            $healthResp = $client->get($healthcheckUrl, [
                'headers' => ['Cache-Control' => 'no-store'],
            ]);
            if ($healthResp->getStatusCode() >= 200 && $healthResp->getStatusCode() < 300) {
                $serviceStatus = 'up';
            }
        } catch (Throwable $e) {
            log_message('error', '[HF VI] Health check failed: {msg}', ['msg' => $e->getMessage()]);
        }

        try {
            $resp = $client->post($apiUrl, [
                'headers' => [
                    'Authorization' => 'Bearer ' . $token,
                    'Content-Type'  => 'application/json',
                ],
                'body' => (string) json_encode([
                    'id'              => 'hf-vi',
                    'name'            => 'HF VI',
                    'group'           => 'Web Services',
                    'kind'            => 'service',
                    'status'          => $serviceStatus,
                    'intervalSeconds' => self::HEARTBEAT_INTERVAL_SECONDS,
                ]),
            ]);

            $code = $resp->getStatusCode();
            if ($code < 200 || $code >= 300) {
                log_message('error', '[HF VI] Status heartbeat rejected with HTTP {code}.', ['code' => $code]);
                return ['sent' => false, 'status' => $serviceStatus, 'code' => $code];
            }

            return ['sent' => true, 'status' => $serviceStatus, 'code' => $code];
        } catch (Throwable $e) {
            log_message('error', '[HF VI] Status heartbeat failed: {msg}', ['msg' => $e->getMessage()]);
            return ['sent' => false, 'status' => $serviceStatus, 'reason' => $e->getMessage()];
        }
    }

    private function assertValidHttpUrl(string $url, string $name): void
    {
        $parts = @parse_url($url);
        if (! is_array($parts) || empty($parts['scheme']) || empty($parts['host'])) {
            throw new InvalidArgumentException("{$name} must be a valid HTTP or HTTPS URL.");
        }
        $scheme = strtolower((string) $parts['scheme']);
        if (! in_array($scheme, ['http', 'https'], true) || isset($parts['user']) || isset($parts['pass'])) {
            throw new InvalidArgumentException("{$name} must be a valid HTTP or HTTPS URL without embedded credentials.");
        }
    }
}
