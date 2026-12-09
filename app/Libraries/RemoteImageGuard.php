<?php

namespace App\Libraries;

use RuntimeException;

class RemoteImageGuard
{
    private const MAX_IMAGE_BYTES = 10 * 1024 * 1024;
    private const MAX_REDIRECTS   = 5;
    private const REQUEST_TIMEOUT = 8;

    private const INTERNAL_HOST_SUFFIXES = [
        '.localhost',
        '.local',
        '.internal',
        '.home',
        '.lan',
        '.intranet',
        '.corp',
        '.private',
        '.onion',
        '.arpa',
        '.localdomain',
        '.test',
        '.invalid',
        '.example',
    ];

    public function isPublicIpAddress(string $address): bool
    {
        $normalized = str_starts_with($address, '[') && str_ends_with($address, ']')
            ? substr($address, 1, -1)
            : $address;

        // Strip IPv6 zone ID if present
        if (str_contains($normalized, '%')) {
            return false;
        }

        if (filter_var($normalized, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4) !== false) {
            return $this->isPublicIpv4($normalized);
        }

        if (filter_var($normalized, FILTER_VALIDATE_IP, FILTER_FLAG_IPV6) === false) {
            return false;
        }

        // Check IPv4-mapped IPv6 addresses (::ffff:a.b.c.d)
        $packed = @inet_pton($normalized);
        if ($packed === false || strlen($packed) !== 16) {
            return false;
        }

        $prefix = substr($packed, 0, 12);
        if ($prefix === str_repeat("\x00", 10) . "\xff\xff") {
            $ipv4 = inet_ntop(substr($packed, 12, 4));
            return is_string($ipv4) && $this->isPublicIpv4($ipv4);
        }

        // Only allow global unicast 2000::/3 excluding 2001:db8::/32, 2001::/23, 2002::/16, 3fff::/20
        $words = unpack('n8', $packed);
        if (! is_array($words)) {
            return false;
        }

        $first  = $words[1];
        $second = $words[2];
        if ($first < 0x2000 || $first > 0x3fff) {
            return false;
        }
        if ($first === 0x2001 && $second <= 0x01ff) {
            return false;
        }
        if ($first === 0x2001 && $second === 0x0db8) {
            return false;
        }
        if ($first === 0x2002) {
            return false;
        }
        if ($first === 0x3fff && $second <= 0x000f) {
            return false;
        }

        return true;
    }

    private function isPublicIpv4(string $address): bool
    {
        if (filter_var($address, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4 | FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) === false) {
            return false;
        }

        $long = ip2long($address);
        if ($long === false) {
            return false;
        }

        $blockedCidrs = [
            ['0.0.0.0', 8],
            ['100.64.0.0', 10],
            ['192.0.0.0', 24],
            ['192.0.2.0', 24],
            ['192.88.99.0', 24],
            ['198.18.0.0', 15],
            ['198.51.100.0', 24],
            ['203.0.113.0', 24],
            ['224.0.0.0', 4],
            ['240.0.0.0', 4],
        ];

        foreach ($blockedCidrs as [$network, $prefix]) {
            $netLong = ip2long($network);
            $mask    = $prefix === 0 ? 0 : (~0 << (32 - $prefix));
            if ($netLong !== false && (($long & $mask) === ($netLong & $mask))) {
                return false;
            }
        }

        return true;
    }

    /**
     * Validates URL for SSRF safety before fetching remote image resources.
     *
     * @return array<string, mixed>
     */
    public function validateUrl(string $value): array
    {
        if (strlen($value) > 2048) {
            throw new RuntimeException('invalid-url', 400);
        }

        $parts = @parse_url($value);
        if (! is_array($parts) || empty($parts['scheme']) || empty($parts['host'])) {
            throw new RuntimeException('invalid-url', 400);
        }

        $scheme = strtolower((string) $parts['scheme']);
        if (! in_array($scheme, ['http', 'https'], true)) {
            throw new RuntimeException('unsupported-protocol', 400);
        }
        if (isset($parts['user']) || isset($parts['pass'])) {
            throw new RuntimeException('invalid-url', 400);
        }

        $hostname = rtrim(strtolower(trim((string) $parts['host'], '[]')), '.');
        if (filter_var($hostname, FILTER_VALIDATE_IP) !== false) {
            if (! $this->isPublicIpAddress($hostname)) {
                throw new RuntimeException('prohibited-address', 403);
            }
        } else {
            if (! str_contains($hostname, '.')) {
                throw new RuntimeException('prohibited-hostname', 403);
            }
            foreach (self::INTERNAL_HOST_SUFFIXES as $suffix) {
                if (str_ends_with($hostname, $suffix)) {
                    throw new RuntimeException('prohibited-hostname', 403);
                }
            }
        }

        return $parts;
    }

    public function getMaxImageBytes(): int
    {
        return self::MAX_IMAGE_BYTES;
    }

    public function getMaxRedirects(): int
    {
        return self::MAX_REDIRECTS;
    }

    public function getRequestTimeout(): int
    {
        return self::REQUEST_TIMEOUT;
    }
}
