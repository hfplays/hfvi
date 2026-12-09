<?php

namespace Tests\Unit;

use App\Libraries\RemoteImageGuard;
use PHPUnit\Framework\TestCase;
use RuntimeException;

final class RemoteImageGuardTest extends TestCase
{
    public function testAllowsPublicIpsAndBlocksPrivateOrReservedRanges(): void
    {
        $guard = new RemoteImageGuard();

        $this->assertTrue($guard->isPublicIpAddress('93.184.216.34'));
        $this->assertTrue($guard->isPublicIpAddress('2001:4860:4860::8888'));

        $blocked = [
            '0.1.2.3',
            '10.1.2.3',
            '100.64.0.1',
            '127.0.0.1',
            '169.254.169.254',
            '172.16.0.1',
            '192.168.1.1',
            '198.18.0.1',
            '224.0.0.1',
            '::',
            '::1',
            '::ffff:127.0.0.1',
            'fc00::1',
            'fe80::1',
            'ff02::1',
            '2001:db8::1',
            '2002:7f00:1::1',
            '3fff::1',
        ];

        foreach ($blocked as $address) {
            $this->assertFalse($guard->isPublicIpAddress($address), $address);
        }
    }

    public function testRejectsInternalHostnamesCredentialsAndUnsupportedSchemes(): void
    {
        $guard = new RemoteImageGuard();

        foreach ([
            'file:///etc/passwd',
            'ftp://example.com/image.png',
            'http://user:pass@example.com/image.png',
            'http://localhost/image.png',
            'http://metadata.internal/image.png',
            'http://printer.local/image.png',
            'http://singlelabel/image.png',
        ] as $url) {
            try {
                $guard->validateUrl($url);
                $this->fail('Expected RuntimeException for ' . $url);
            } catch (RuntimeException $e) {
                $this->assertGreaterThanOrEqual(400, $e->getCode());
            }
        }
    }
}
