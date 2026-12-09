<?php

namespace App\Libraries;

class LauncherLinkValidator
{
    private const EXTERNAL_SCHEMES = ['http', 'https'];

    public function normalizeLauncherLink(mixed $value, bool $allowRelative = false): ?string
    {
        if ($value === null || $value === '') {
            return '';
        }
        if (! is_string($value)) {
            return null;
        }

        $candidate = trim($value);
        if ($candidate === '') {
            return '';
        }

        if (preg_match('/[\x00-\x1f\x7f]/', $candidate) === 1) {
            return null;
        }

        if (
            $allowRelative &&
            str_starts_with($candidate, '/') &&
            ! str_starts_with($candidate, '//') &&
            ! str_starts_with($candidate, '/\\') &&
            ! str_contains($candidate, '\\')
        ) {
            return $candidate;
        }

        $parts = @parse_url($candidate);
        if (! is_array($parts)) {
            return null;
        }

        $scheme = strtolower((string) ($parts['scheme'] ?? ''));
        $host   = (string) ($parts['host'] ?? '');
        if (! in_array($scheme, self::EXTERNAL_SCHEMES, true) || $host === '') {
            return null;
        }
        if (isset($parts['user']) || isset($parts['pass'])) {
            return null;
        }
        if (filter_var($candidate, FILTER_VALIDATE_URL) === false) {
            return null;
        }

        return $candidate;
    }

    public function isValidOptionalHttpsUrl(mixed $value): bool
    {
        if (! is_string($value)) {
            return false;
        }
        $url = trim($value);
        if ($url === '') {
            return true;
        }
        $normalized = $this->normalizeLauncherLink($url, false);

        return $normalized !== null && str_starts_with(strtolower($normalized), 'https://');
    }

    public function isValidLogoUrl(mixed $value): bool
    {
        if (! is_string($value)) {
            return false;
        }
        $url = trim($value);
        if ($url === '') {
            return true;
        }
        if (str_starts_with($url, '/') && ! str_starts_with($url, '//') && ! str_contains($url, '\\')) {
            return preg_match('/[\x00-\x1f\x7f]/', $url) !== 1;
        }

        return $this->isValidOptionalHttpsUrl($url);
    }
}
