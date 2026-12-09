<?php

namespace Config;

use App\Filters\AdSettingsFilter;
use App\Filters\AdminAuthFilter;
use App\Filters\AdminOriginFilter;
use App\Filters\SecurityHeadersFilter;
use CodeIgniter\Config\Filters as BaseFilters;
use CodeIgniter\Filters\CSRF;
use CodeIgniter\Filters\DebugToolbar;
use CodeIgniter\Filters\ForceHTTPS;
use CodeIgniter\Filters\Honeypot;
use CodeIgniter\Filters\InvalidChars;
use CodeIgniter\Filters\PageCache;
use CodeIgniter\Filters\PerformanceMetrics;
use CodeIgniter\Filters\SecureHeaders;

class Filters extends BaseFilters
{
    /**
     * @var array<string, class-string|list<class-string>>
     */
    public array $aliases = [
        'csrf'            => CSRF::class,
        'toolbar'         => DebugToolbar::class,
        'honeypot'        => Honeypot::class,
        'invalidchars'    => InvalidChars::class,
        'secureheaders'   => SecureHeaders::class,
        'forcehttps'      => ForceHTTPS::class,
        'pagecache'       => PageCache::class,
        'performance'     => PerformanceMetrics::class,
        'securityHeaders' => SecurityHeadersFilter::class,
        'adminAuth'       => AdminAuthFilter::class,
        'adminOrigin'     => AdminOriginFilter::class,
        'adSettings'      => AdSettingsFilter::class,
    ];

    /**
     * @var array{before: list<string>, after: list<string>}
     */
    public array $required = [
        'before' => [],
        'after'  => [],
    ];

    /**
     * @var array{before: array<string, array<string, list<string>|string>>, after: array<string, array<string, list<string>|string>>}
     */
    public array $globals = [
        'before' => [
            'securityHeaders',
            'invalidchars',
            'csrf' => [
                'except' => [
                    'admin/api/*',
                ],
            ],
            'adSettings',
        ],
        'after' => [],
    ];

    /**
     * @var array<string, list<string>>
     */
    public array $methods = [];

    /**
     * @var array<string, array<string, list<string>>>
     */
    public array $filters = [
        'adminAuth' => [
            'before' => [
                'admin',
                'admin/launchers',
                'admin/launchers/*',
                'admin/releases/*',
                'admin/tutorials/*',
                'admin/videos/*',
                'admin/launcher-comments',
                'admin/launcher-comments/*',
                'admin/reports/*',
                'admin/home-settings',
                'admin/ads',
                'admin/messages',
                'admin/messages/*',
                'admin/games',
                'admin/comments',
            ],
        ],
        'adminOrigin' => [
            'before' => [
                'admin/launchers/*',
                'admin/releases/*',
                'admin/tutorials/*',
                'admin/videos/*',
                'admin/launcher-comments/*',
                'admin/reports/*',
                'admin/home-settings',
                'admin/ads',
                'admin/messages/*',
            ],
        ],
    ];
}
