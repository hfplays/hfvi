<?php

namespace Tests\Unit;

use App\Libraries\LauncherLinkValidator;
use PHPUnit\Framework\TestCase;

final class LauncherLinkValidatorTest extends TestCase
{
    public function testAllowsHttpHttpsAndRelativeLinksWhenConfigured(): void
    {
        $validator = new LauncherLinkValidator();

        $this->assertSame('https://store.example/game', $validator->normalizeLauncherLink('https://store.example/game'));
        $this->assertSame('http://store.example/game', $validator->normalizeLauncherLink('http://store.example/game'));
        $this->assertSame('/launchers', $validator->normalizeLauncherLink('/launchers', true));
        $this->assertSame('', $validator->normalizeLauncherLink(''));
    }

    public function testRejectsDangerousOrCredentialedUrls(): void
    {
        $validator = new LauncherLinkValidator();
        $invalid   = [
            'javascript:alert(1)',
            'data:text/html,hello',
            'file:///etc/passwd',
            '//example.com/path',
            '/\\example.com/path',
            'https://user:pass@example.com/',
            "https://example.com/\nheader",
        ];

        foreach ($invalid as $url) {
            $this->assertNull($validator->normalizeLauncherLink($url, true), $url);
        }
    }

    public function testValidatesOptionalHttpsAndLogoUrls(): void
    {
        $validator = new LauncherLinkValidator();

        $this->assertTrue($validator->isValidOptionalHttpsUrl(''));
        $this->assertTrue($validator->isValidOptionalHttpsUrl('https://cdn.example.com/release.zip'));
        $this->assertFalse($validator->isValidOptionalHttpsUrl('http://cdn.example.com/release.zip'));
        $this->assertTrue($validator->isValidLogoUrl('/hf-vi.svg'));
        $this->assertFalse($validator->isValidLogoUrl('//evil.example/logo.svg'));
    }
}
