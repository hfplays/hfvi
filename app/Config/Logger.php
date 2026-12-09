<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;
use CodeIgniter\Log\Handlers\FileHandler;

class Logger extends BaseConfig
{
    public $threshold = 4;

    public string $dateFormat = 'Y-m-d H:i:s';

    /**
     * @var array<class-string, array<string, mixed>>
     */
    public array $handlers = [
        FileHandler::class => [
            'handles'         => ['critical', 'alert', 'emergency', 'debug', 'error', 'info', 'notice', 'warning'],
            'fileExtension'   => '',
            'filePermissions' => 0640,
            'path'            => '',
        ],
    ];
}
