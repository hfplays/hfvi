<?php

namespace Tests\Unit;

use App\Libraries\AdSettingsService;
use Config\Database;
use PHPUnit\Framework\TestCase;

final class AdSettingsServiceTest extends TestCase
{
    public function testEnsuresDefaultsAndBoundsCounts(): void
    {
        $db = Database::connect('tests');
        $db->query('CREATE TABLE IF NOT EXISTS settings (key TEXT PRIMARY KEY, value TEXT)');
        $db->query('DELETE FROM settings');

        $service = new AdSettingsService();
        $service->ensureAdSettings($db);

        $settings = $service->getAdSettings($db);
        $this->assertTrue($settings['desktopEnabled']);
        $this->assertSame(3, $settings['desktopLeftCount']);
        $this->assertSame(3, $settings['desktopRightCount']);
        $this->assertTrue($settings['mobileEnabled']);
        $this->assertCount(3, $settings['responsiveAds']);

        $db->query("UPDATE settings SET value = '99' WHERE key = 'ads_desktop_left_count'");
        $db->query("UPDATE settings SET value = '-5' WHERE key = 'ads_desktop_right_count'");
        $db->query("UPDATE settings SET value = '0' WHERE key LIKE 'ads_mobile_%_enabled'");

        $updated = $service->getAdSettings($db);
        $this->assertSame(3, $updated['desktopLeftCount']);
        $this->assertSame(1, $updated['desktopRightCount']);
        $this->assertFalse($updated['mobileEnabled']);
    }
}
