<?php

namespace Config;

use CodeIgniter\Cache\CacheInterface;
use CodeIgniter\Cache\Handlers\DummyHandler;
use CodeIgniter\Cache\Handlers\FileHandler;
use CodeIgniter\Cache\Handlers\MemcachedHandler;
use CodeIgniter\Cache\Handlers\PredisHandler;
use CodeIgniter\Cache\Handlers\RedisHandler;
use CodeIgniter\Cache\Handlers\WincacheHandler;
use CodeIgniter\Config\BaseConfig;

class Cache extends BaseConfig
{
    public string $handler = 'file';

    public string $backupHandler = 'dummy';

    public string $prefix = 'hfvi_';

    public int $ttl = 60;

    public string $reservedCharacters = '{}()/\@:';

    /**
     * @var array<string, mixed>
     */
    public array $file = [
        'storePath' => WRITEPATH . 'cache/',
        'mode'      => 0640,
    ];

    /**
     * @var array<string, mixed>
     */
    public array $memcached = [
        'host'   => '127.0.0.1',
        'port'   => 11211,
        'weight' => 1,
        'raw'    => false,
    ];

    /**
     * @var array<string, mixed>
     */
    public array $redis = [
        'host'     => '127.0.0.1',
        'password' => null,
        'port'     => 6379,
        'timeout'  => 2,
        'database' => 0,
    ];

    /**
     * @var array<string, class-string<CacheInterface>>
     */
    public array $validHandlers = [
        'dummy'     => DummyHandler::class,
        'file'      => FileHandler::class,
        'memcached' => MemcachedHandler::class,
        'predis'    => PredisHandler::class,
        'redis'     => RedisHandler::class,
        'wincache'  => WincacheHandler::class,
    ];

    public bool|array $cacheQueryString = false;

    public function __construct()
    {
        parent::__construct();

        $redisHost = trim((string) (env('REDIS_HOST') ?? ''));
        if ($redisHost !== '' && extension_loaded('redis')) {
            $this->handler              = 'redis';
            $this->backupHandler        = 'file';
            $this->redis['host']        = $redisHost;
            $this->redis['port']        = (int) (env('REDIS_PORT') ?: 6379);
            $this->redis['password']    = env('REDIS_PASSWORD') ?: null;
            $this->redis['database']    = (int) (env('REDIS_DB') ?: 0);
        }
    }
}
