<?php

namespace App\Libraries;

use CodeIgniter\Database\BaseConnection;

class AdSettingsService
{
    public const DEFAULT_AD_SETTINGS = [
        'ads_desktop_enabled'         => '1',
        'ads_desktop_left_enabled'    => '1',
        'ads_desktop_right_enabled'   => '1',
        'ads_desktop_count'           => '3',
        'ads_desktop_left_count'      => '3',
        'ads_desktop_right_count'     => '3',
        'ads_mobile_enabled'          => '1',
        'ads_mobile_position'         => 'top',
        'ads_mobile_positions'        => 'top,bottom',
        'ads_mobile_narrow_enabled'   => '1',
        'ads_mobile_narrow_count'     => '1',
        'ads_mobile_narrow_positions' => 'top',
        'ads_mobile_medium_enabled'   => '1',
        'ads_mobile_medium_count'     => '2',
        'ads_mobile_medium_positions' => 'top,bottom',
        'ads_mobile_wide_enabled'     => '1',
        'ads_mobile_wide_count'       => '3',
        'ads_mobile_wide_positions'   => 'top,bottom',
    ];

    public function ensureAdSettings(BaseConnection $db): void
    {
        foreach (self::DEFAULT_AD_SETTINGS as $key => $value) {
            $db->query('INSERT OR IGNORE INTO settings (key, value) VALUES (?, ?)', [$key, $value]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function getAdSettings(BaseConnection $db): array
    {
        $keys         = array_keys(self::DEFAULT_AD_SETTINGS);
        $placeholders = implode(', ', array_fill(0, count($keys), '?'));
        $rows         = $db->query("SELECT key, value FROM settings WHERE key IN ({$placeholders})", $keys)->getResultArray();

        $values   = self::DEFAULT_AD_SETTINGS;
        $foundMap = [];
        foreach ($rows as $row) {
            $values[$row['key']]   = (string) $row['value'];
            $foundMap[$row['key']] = (string) $row['value'];
        }

        $parsedDesktop    = (int) $values['ads_desktop_count'];
        $legacyDesktopCnt = $parsedDesktop >= 1 ? min(3, max(1, $parsedDesktop)) : 3;

        $getDesktopCount = static function (string $key) use ($values, $legacyDesktopCnt): int {
            $raw = $values[$key] ?? '';
            if (is_numeric($raw)) {
                return min(3, max(1, (int) $raw));
            }
            return $legacyDesktopCnt;
        };

        $getSideEnabled = static function (string $key) use ($foundMap, $values): bool {
            if (! array_key_exists($key, $foundMap)) {
                return ($values['ads_desktop_enabled'] ?? '1') === '1';
            }
            return $foundMap[$key] === '1';
        };

        $mobilePositions = [];
        if (! array_key_exists('ads_mobile_positions', $foundMap)) {
            $mobilePositions[] = ($values['ads_mobile_position'] ?? 'top') === 'bottom' ? 'bottom' : 'top';
        } else {
            $mobilePositions = array_values(array_filter(
                explode(',', $foundMap['ads_mobile_positions']),
                static fn (string $pos): bool => in_array($pos, ['top', 'bottom'], true)
            ));
        }
        if ($mobilePositions === []) {
            $mobilePositions[] = ($values['ads_mobile_position'] ?? 'top') === 'bottom' ? 'bottom' : 'top';
        }

        $getResponsiveAds = static function (string $id, string $label, int $defaultCount) use ($foundMap, $values, $mobilePositions): array {
            $legacyEnabled = ($values['ads_mobile_enabled'] ?? '1') === '1';
            $posKey        = "ads_mobile_{$id}_positions";
            $positions     = ! array_key_exists($posKey, $foundMap)
                ? $mobilePositions
                : array_values(array_filter(
                    explode(',', $foundMap[$posKey]),
                    static fn (string $pos): bool => in_array($pos, ['top', 'bottom'], true)
                ));

            $cntKey = "ads_mobile_{$id}_count";
            $count  = array_key_exists($cntKey, $foundMap) && is_numeric($foundMap[$cntKey])
                ? min(3, max(1, (int) $foundMap[$cntKey]))
                : $defaultCount;

            $enabledKey = "ads_mobile_{$id}_enabled";
            $enabled    = ! array_key_exists($enabledKey, $foundMap)
                ? $legacyEnabled
                : $foundMap[$enabledKey] === '1';

            return [
                'id'        => $id,
                'label'     => $label,
                'enabled'   => $enabled,
                'count'     => $count,
                'positions' => $positions,
            ];
        };

        $desktopLeftEnabled  = $getSideEnabled('ads_desktop_left_enabled');
        $desktopRightEnabled = $getSideEnabled('ads_desktop_right_enabled');
        $responsiveAds       = [
            $getResponsiveAds('narrow', 'Up to 720px', 1),
            $getResponsiveAds('medium', '721px to 959px', 2),
            $getResponsiveAds('wide', '960px to 1799px', 3),
        ];

        $anyMobileEnabled = false;
        foreach ($responsiveAds as $profile) {
            if ($profile['enabled']) {
                $anyMobileEnabled = true;
                break;
            }
        }

        return [
            'desktopEnabled'      => $desktopLeftEnabled || $desktopRightEnabled,
            'desktopLeftEnabled'  => $desktopLeftEnabled,
            'desktopRightEnabled' => $desktopRightEnabled,
            'desktopLeftCount'    => $getDesktopCount('ads_desktop_left_count'),
            'desktopRightCount'   => $getDesktopCount('ads_desktop_right_count'),
            'mobileEnabled'       => $anyMobileEnabled,
            'mobilePosition'      => $mobilePositions[0] ?? 'top',
            'mobilePositions'     => $mobilePositions,
            'responsiveAds'       => $responsiveAds,
            'desktopCount'        => $legacyDesktopCnt,
        ];
    }
}
