<?php

namespace App\Commands;

use App\Libraries\StatusReporterService;
use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use Config\Services;
use Throwable;

class ReportStatus extends BaseCommand
{
    protected $group       = 'HF VI';
    protected $name        = 'hfvi:report-status';
    protected $description = 'Sends HF VI service health heartbeat to STATUS_API_URL (replaces Node.js background timer for cron or systemd).';
    protected $usage       = 'hfvi:report-status [--loop]';
    protected $options     = [
        '--loop' => 'Run continuously every 300 seconds (suitable for systemd/supervisor worker).',
    ];

    public function run(array $params)
    {
        $loop    = CLI::getOption('loop') !== null || in_array('--loop', $params, true);
        $service = Services::statusReporter();

        do {
            try {
                $result = $service->reportOnce();
                if ($result['sent']) {
                    CLI::write("[HF VI] Status heartbeat sent (status={$result['status']}).", 'green');
                } elseif ($result['status'] === 'disabled') {
                    CLI::write('[HF VI] Status reporting disabled (STATUS_API_URL / STATUS_INGEST_TOKEN not set).', 'yellow');
                    break;
                } else {
                    CLI::error('[HF VI] Status heartbeat did not succeed: ' . ($result['reason'] ?? ('HTTP ' . ($result['code'] ?? 'error'))));
                }
            } catch (Throwable $e) {
                CLI::error('[HF VI] Status reporter error: ' . $e->getMessage());
                if (! $loop) {
                    return;
                }
            }

            if ($loop) {
                sleep(StatusReporterService::HEARTBEAT_INTERVAL_SECONDS);
            }
        } while ($loop);
    }
}
