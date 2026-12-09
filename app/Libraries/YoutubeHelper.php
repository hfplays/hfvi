<?php

namespace App\Libraries;

class YoutubeHelper
{
    private const YOUTUBE_HOSTS = [
        'youtube.com',
        'www.youtube.com',
        'm.youtube.com',
        'youtu.be',
        'www.youtu.be',
        'youtube-nocookie.com',
        'www.youtube-nocookie.com',
    ];

    public function getYoutubeVideoId(?string $rawUrl): string
    {
        if (! is_string($rawUrl) || trim($rawUrl) === '') {
            return '';
        }

        $parts = @parse_url(trim($rawUrl));
        if (! is_array($parts)) {
            return '';
        }

        $scheme = strtolower((string) ($parts['scheme'] ?? ''));
        $host   = strtolower((string) ($parts['host'] ?? ''));
        if ($scheme !== 'https' || ! in_array($host, self::YOUTUBE_HOSTS, true)) {
            return '';
        }

        $path     = (string) ($parts['path'] ?? '');
        $segments = array_values(array_filter(explode('/', $path), static fn (string $s): bool => $s !== ''));

        $id = '';
        if (str_ends_with($host, 'youtu.be')) {
            $id = $segments[0] ?? '';
        } elseif (isset($segments[0]) && in_array($segments[0], ['shorts', 'embed', 'live', 'v'], true)) {
            $id = $segments[1] ?? '';
        } elseif ($path === '/watch') {
            parse_str((string) ($parts['query'] ?? ''), $query);
            $id = is_string($query['v'] ?? null) ? $query['v'] : '';
        }

        return preg_match('/^[A-Za-z0-9_-]{11}$/', $id) === 1 ? $id : '';
    }
}
