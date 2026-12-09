<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\SettingModel;
use Config\Database;
use Config\Services;
use Throwable;

class SettingsController extends BaseController
{
    public function homeSettings(): string
    {
        $settingModel = new SettingModel();
        $savedUrl     = $settingModel->getValue('homepage_game_download_url', '');

        return view('admin/home_settings', [
            'pageTitle'       => 'Homepage Settings — HF VI Admin',
            'activeAdminTab'  => 'home',
            'activeNav'       => '',
            'gameDownloadUrl' => $savedUrl ?? '',
            'saved'           => $this->request->getGet('saved') === '1',
            'adminNav'        => hfvi_admin_nav_counts(),
        ]);
    }

    public function saveHomeSettings()
    {
        $rawUrl        = $this->request->getPost('gameDownloadUrl');
        $trimmedUrl    = is_string($rawUrl) ? trim($rawUrl) : null;
        $normalizedUrl = $trimmedUrl !== null ? Services::linkValidator()->normalizeLauncherLink($trimmedUrl) : null;

        if (
            $trimmedUrl === null ||
            strlen($trimmedUrl) > 2048 ||
            $normalizedUrl === null ||
            ($normalizedUrl !== '' && ! str_starts_with(strtolower($normalizedUrl), 'https://'))
        ) {
            return $this->response->setStatusCode(400)->setBody('Game download URL must be a valid HTTPS URL.');
        }

        $db = Database::connect();
        $db->transBegin();
        try {
            $db->query(
                'INSERT OR REPLACE INTO settings (key, value) VALUES (?, ?)',
                ['homepage_game_download_url', $normalizedUrl]
            );
            $db->transCommit();
        } catch (Throwable $e) {
            $db->transRollback();
            throw $e;
        }

        return redirect()->to('/admin/home-settings?saved=1');
    }

    public function ads(): string
    {
        return view('admin/ads', [
            'pageTitle'      => 'Ad Settings — HF VI Admin',
            'adSettings'     => Services::adSettings()->getAdSettings(),
            'saved'          => $this->request->getGet('saved') === '1',
            'activeAdminTab' => 'ads',
            'activeNav'      => '',
            'adminNav'       => hfvi_admin_nav_counts(),
        ]);
    }

    public function saveAds()
    {
        $rawLeft  = $this->request->getPost('desktopLeftCount');
        $rawRight = $this->request->getPost('desktopRightCount');

        $desktopLeftCount  = is_numeric($rawLeft) && (string) (int) $rawLeft === trim((string) $rawLeft) ? (int) $rawLeft : -1;
        $desktopRightCount = is_numeric($rawRight) && (string) (int) $rawRight === trim((string) $rawRight) ? (int) $rawRight : -1;

        if (
            $desktopLeftCount < 1 || $desktopLeftCount > 3 ||
            $desktopRightCount < 1 || $desktopRightCount > 3
        ) {
            return $this->response->setStatusCode(400)->setBody('Desktop ad counts must be between 1 and 3 per side.');
        }

        $profiles = [
            [
                'id'        => 'narrow',
                'enabled'   => $this->request->getPost('mobileNarrowEnabled') === 'on',
                'rawCount'  => $this->request->getPost('mobileNarrowCount'),
                'positions' => $this->request->getPost('mobileNarrowPositions'),
            ],
            [
                'id'        => 'medium',
                'enabled'   => $this->request->getPost('mobileMediumEnabled') === 'on',
                'rawCount'  => $this->request->getPost('mobileMediumCount'),
                'positions' => $this->request->getPost('mobileMediumPositions'),
            ],
            [
                'id'        => 'wide',
                'enabled'   => $this->request->getPost('mobileWideEnabled') === 'on',
                'rawCount'  => $this->request->getPost('mobileWideCount'),
                'positions' => $this->request->getPost('mobileWidePositions'),
            ],
        ];

        $responsiveAds = [];
        foreach ($profiles as $profile) {
            $rawCount = $profile['rawCount'];
            $count    = is_numeric($rawCount) && (string) (int) $rawCount === trim((string) $rawCount) ? (int) $rawCount : -1;
            $rawPos   = $profile['positions'];

            if ($rawPos === null || $rawPos === '') {
                $positions = [];
            } elseif (is_array($rawPos)) {
                $positions = array_values(array_map('strval', $rawPos));
            } else {
                $positions = [(string) $rawPos];
            }

            if (
                $count < 1 || $count > 3 ||
                ($profile['enabled'] && $positions === []) ||
                array_filter($positions, static fn (string $p): bool => ! in_array($p, ['top', 'bottom'], true)) !== []
            ) {
                return $this->response->setStatusCode(400)->setBody('Enabled responsive ad ranges need a position and a count between 1 and 3.');
            }

            $responsiveAds[] = [
                'id'        => $profile['id'],
                'enabled'   => $profile['enabled'],
                'count'     => $count,
                'positions' => array_values(array_unique($positions)),
            ];
        }

        $desktopLeftEnabled  = $this->request->getPost('desktopLeftEnabled') === 'on';
        $desktopRightEnabled = $this->request->getPost('desktopRightEnabled') === 'on';
        $anyMobileEnabled    = false;
        foreach ($responsiveAds as $p) {
            if ($p['enabled']) {
                $anyMobileEnabled = true;
                break;
            }
        }

        $db = Database::connect();
        $db->transBegin();
        try {
            $save = static function (string $key, string $value) use ($db): void {
                $db->query('INSERT OR REPLACE INTO settings (key, value) VALUES (?, ?)', [$key, $value]);
            };

            $save('ads_desktop_enabled', ($desktopLeftEnabled || $desktopRightEnabled) ? '1' : '0');
            $save('ads_desktop_left_enabled', $desktopLeftEnabled ? '1' : '0');
            $save('ads_desktop_right_enabled', $desktopRightEnabled ? '1' : '0');
            $save('ads_desktop_count', (string) max($desktopLeftCount, $desktopRightCount));
            $save('ads_desktop_left_count', (string) $desktopLeftCount);
            $save('ads_desktop_right_count', (string) $desktopRightCount);
            $save('ads_mobile_enabled', $anyMobileEnabled ? '1' : '0');

            foreach ($responsiveAds as $profile) {
                $suffix = $profile['id'];
                $save("ads_mobile_{$suffix}_enabled", $profile['enabled'] ? '1' : '0');
                $save("ads_mobile_{$suffix}_count", (string) $profile['count']);
                $save("ads_mobile_{$suffix}_positions", implode(',', $profile['positions']));
            }

            $db->transCommit();
        } catch (Throwable $e) {
            $db->transRollback();
            throw $e;
        }

        return redirect()->to('/admin/ads?saved=1');
    }
}
