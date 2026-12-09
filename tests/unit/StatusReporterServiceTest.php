<?php

namespace Tests\Unit;

use App\Libraries\StatusReporterService;
use Config\HfVi;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

final class StatusReporterServiceTest extends TestCase
{
    public function testDisabledWhenNoStatusConfigProvided(): void
    {
        $config                    = new HfVi();
        $config->statusApiUrl      = '';
        $config->statusIngestToken = '';

        $service = new StatusReporterService($config);
        $result  = $service->reportOnce();

        $this->assertFalse($result['sent']);
        $this->assertSame('disabled', $result['status']);
    }

    public function testRequiresBothApiUrlAndToken(): void
    {
        $config                    = new HfVi();
        $config->statusApiUrl      = 'https://status.hfplays.com/api/heartbeat';
        $config->statusIngestToken = '';

        $service = new StatusReporterService($config);

        $this->expectException(InvalidArgumentException::class);
        $service->reportOnce();
    }

    public function testRejectsNonHttpStatusUrls(): void
    {
        $config                    = new HfVi();
        $config->statusApiUrl      = 'file:///tmp/heartbeat';
        $config->statusIngestToken = 'test-token';

        $service = new StatusReporterService($config);

        $this->expectException(InvalidArgumentException::class);
        $service->reportOnce();
    }
}
