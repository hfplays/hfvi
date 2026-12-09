<?php

namespace App\Controllers;

use App\Models\LauncherModel;
use App\Models\LauncherReleaseModel;
use App\Models\SettingModel;
use Config\Services;
use RuntimeException;

class HomeController extends BaseController
{
    public function indexRedirect()
    {
        return redirect()->to('/', 301);
    }

    public function index()
    {
        $launcherModel = new LauncherModel();
        $releaseModel  = new LauncherReleaseModel();
        $settingModel  = new SettingModel();

        $launchers = $launcherModel->getPublishedRecent(6);
        $releases  = $releaseModel->getRecentPublishedReleases(4);

        $rawDownloadUrl        = $settingModel->getValue('homepage_game_download_url', '');
        $normalizedDownloadUrl = Services::linkValidator()->normalizeLauncherLink($rawDownloadUrl, false);

        if (
            $normalizedDownloadUrl === null ||
            ($normalizedDownloadUrl !== '' && ! str_starts_with($normalizedDownloadUrl, 'https://'))
        ) {
            throw new RuntimeException('The configured homepage game-download URL is invalid.');
        }

        return view('pages/home', [
            'pageTitle'       => 'HF VI — Launcher Projects & Releases',
            'pageDescription' => 'Explore GTA VI-related launcher projects, verified releases, downloads, and release-specific guides.',
            'launchers'       => $launchers,
            'releases'        => $releases,
            'gameDownloadUrl' => $normalizedDownloadUrl,
            'activeNav'       => 'home',
        ]);
    }
}
