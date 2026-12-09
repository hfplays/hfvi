<?php

namespace App\Libraries;

use Config\HfVi;
use Redis;
use Throwable;

class CommentCacheService
{
    private const CACHE_PREFIX      = 'hf:comments:launcher:';
    private const CACHE_TTL_SECONDS = 60;
    private const WRITE_LOCK_KEY    = 'hf:lock:comments:sqlite-write';
    private const WRITE_LOCK_TTL_MS = 30000;

    private ?Redis $redis = null;
    private bool $redisChecked = false;

    public function __construct(private readonly HfVi $config)
    {
    }

    private function getRedis(): ?Redis
    {
        if ($this->redisChecked) {
            return $this->redis;
        }
        $this->redisChecked = true;

        if (! class_exists(Redis::class)) {
            return null;
        }

        if ($this->config->redisUrl === '' && $this->config->redisHost === '') {
            return null;
        }

        try {
            $client = new Redis();
            if ($this->config->redisUrl !== '') {
                $parts = @parse_url($this->config->redisUrl);
                if (! is_array($parts) || empty($parts['host'])) {
                    return null;
                }
                $host = (string) $parts['host'];
                $port = (int) ($parts['port'] ?? 6379);
                $pass = isset($parts['pass']) ? (string) $parts['pass'] : '';
                $db   = isset($parts['path']) ? (int) ltrim((string) $parts['path'], '/') : 0;
            } else {
                $host = $this->config->redisHost ?: '127.0.0.1';
                $port = $this->config->redisPort ?: 6379;
                $pass = $this->config->redisPassword;
                $db   = $this->config->redisDb;
            }

            if (! @$client->connect($host, $port, 2.0)) {
                return null;
            }
            if ($pass !== '') {
                @$client->auth($pass);
            }
            if ($db > 0) {
                @$client->select($db);
            }

            $this->redis = $client;
        } catch (Throwable) {
            $this->redis = null;
        }

        return $this->redis;
    }

    /**
     * @return array{revision: string, data: ?list<array<string, mixed>>}|null
     */
    public function getLauncherCommentsCache(int $launcherId): ?array
    {
        $redis = $this->getRedis();
        if ($redis !== null) {
            try {
                $revKey   = self::CACHE_PREFIX . $launcherId . ':revision';
                $revision = (string) ($redis->get($revKey) ?: '0');
                $raw      = $redis->get(self::CACHE_PREFIX . $launcherId . ':snapshot:' . $revision);
                if (! is_string($raw) || $raw === '') {
                    return ['revision' => $revision, 'data' => null];
                }
                $decoded = json_decode($raw, true);
                if (! is_array($decoded)) {
                    return ['revision' => $revision, 'data' => null];
                }

                return ['revision' => $revision, 'data' => $decoded];
            } catch (Throwable) {
                return null;
            }
        }

        $cache = cache();
        $key   = 'launcher_comments_' . $launcherId;
        $data  = $cache->get($key);
        if (is_array($data)) {
            return ['revision' => 'local', 'data' => $data];
        }

        return ['revision' => 'local', 'data' => null];
    }

    /**
     * @param list<array<string, mixed>> $comments
     */
    public function setLauncherCommentsCache(int $launcherId, array $comments, string $expectedRevision): bool
    {
        $redis = $this->getRedis();
        if ($redis !== null) {
            try {
                $revKey          = self::CACHE_PREFIX . $launcherId . ':revision';
                $currentRevision = (string) ($redis->get($revKey) ?: '0');
                if ($currentRevision !== $expectedRevision) {
                    return false;
                }
                $redis->setex(
                    self::CACHE_PREFIX . $launcherId . ':snapshot:' . $currentRevision,
                    self::CACHE_TTL_SECONDS,
                    (string) json_encode($comments, JSON_UNESCAPED_UNICODE)
                );

                return true;
            } catch (Throwable) {
                return false;
            }
        }

        return cache()->save('launcher_comments_' . $launcherId, $comments, self::CACHE_TTL_SECONDS);
    }

    public function invalidateLauncherCommentsCache(int $launcherId): bool
    {
        $redis = $this->getRedis();
        if ($redis !== null) {
            try {
                $redis->incr(self::CACHE_PREFIX . $launcherId . ':revision');
                return true;
            } catch (Throwable) {
                return false;
            }
        }

        return cache()->delete('launcher_comments_' . $launcherId);
    }

    /**
     * Executes a comment write callback serialized by a Redis distributed lock (if available)
     * or an atomic local filesystem flock() on writable/cache/.
     *
     * @template T
     * @param callable(): T $callback
     * @return T
     */
    public function withCommentWriteLock(callable $callback): mixed
    {
        $lockFile = WRITEPATH . 'cache/hfvi_comments_write.lock';
        $handle   = @fopen($lockFile, 'c+');
        if ($handle !== false) {
            flock($handle, LOCK_EX);
        }

        $redis     = $this->getRedis();
        $lockToken = null;
        if ($redis !== null) {
            $lockToken = bin2hex(random_bytes(16));
            $deadline  = microtime(true) + 10.0;
            $acquired  = false;
            while (microtime(true) < $deadline) {
                try {
                    if ($redis->set(self::WRITE_LOCK_KEY, $lockToken, ['NX', 'PX' => self::WRITE_LOCK_TTL_MS])) {
                        $acquired = true;
                        break;
                    }
                } catch (Throwable) {
                    break;
                }
                usleep(45000);
            }
            if (! $acquired) {
                $lockToken = null;
            }
        }

        try {
            return $callback();
        } finally {
            if ($redis !== null && $lockToken !== null) {
                try {
                    $lua = "if redis.call('GET', KEYS[1]) == ARGV[1] then return redis.call('DEL', KEYS[1]) end return 0";
                    $redis->eval($lua, [self::WRITE_LOCK_KEY, $lockToken], 1);
                } catch (Throwable) {
                    // Lock expires automatically via TTL
                }
            }
            if ($handle !== false) {
                flock($handle, LOCK_UN);
                fclose($handle);
            }
        }
    }
}
