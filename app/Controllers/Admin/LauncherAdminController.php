<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\LauncherModel;
use App\Models\LauncherReleaseAssetModel;
use App\Models\LauncherReleaseModel;
use App\Models\LauncherTutorialModel;
use App\Models\LauncherVideoModel;
use Config\Database;
use Config\Services;
use DateTimeImmutable;
use Throwable;

class LauncherAdminController extends BaseController
{
    private const MAX_TEXT_LENGTH = 20000;

    /**
     * @var list<string>
     */
    private const LAUNCHER_BADGE_COLORS = [
        'orange',
        'turquoise',
        'pink',
        'coral',
        'blue',
        'green',
        'purple',
        'gray',
    ];

    private function cleanText(mixed $value, int $maxLength = self::MAX_TEXT_LENGTH): string
    {
        return is_string($value) ? mb_substr(trim($value), 0, $maxLength) : '';
    }

    private function normalizeSlug(mixed $value): string
    {
        $clean = strtolower($this->cleanText($value, 120));
        $slug  = (string) preg_replace('/[^a-z0-9]+/', '-', $clean);

        return trim($slug, '-');
    }

    private function validDate(mixed $value): bool
    {
        $date = $this->cleanText($value, 10);
        if ($date === '') {
            return true;
        }
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) !== 1) {
            return false;
        }
        $parsed = DateTimeImmutable::createFromFormat('!Y-m-d', $date);

        return $parsed !== false && $parsed->format('Y-m-d') === $date;
    }

    private function adminRedirect(string $status)
    {
        return redirect()->to('/admin/launchers?status=' . rawurlencode($status));
    }

    private function parseOptionalId(mixed $raw): array
    {
        if ($raw === null || $raw === '') {
            return ['valid' => true, 'id' => null];
        }
        if (! is_scalar($raw) || ! ctype_digit(trim((string) $raw))) {
            return ['valid' => false, 'id' => null];
        }
        $id = (int) trim((string) $raw);

        return ['valid' => $id >= 1, 'id' => $id];
    }

    private function parseRequiredId(mixed $raw): int
    {
        if (! is_scalar($raw) || ! ctype_digit(trim((string) $raw))) {
            return 0;
        }
        $id = (int) trim((string) $raw);

        return $id >= 1 ? $id : 0;
    }

    private function isUniqueConstraintError(Throwable $e): bool
    {
        $message = strtolower($e->getMessage());

        return str_contains($message, 'unique constraint failed')
            || str_contains($message, 'sqlite_constraint_unique')
            || (int) $e->getCode() === 19;
    }

    public function index(): string
    {
        $db        = Database::connect();
        $launchers = $db->query('SELECT * FROM launchers ORDER BY name COLLATE NOCASE')->getResultArray();
        $tutorials = $db->query('
            SELECT t.*, l.name AS launcher_name, r.version AS release_version
            FROM launcher_tutorials t
            JOIN launchers l ON l.id = t.launcher_id
            LEFT JOIN launcher_releases r ON r.id = t.release_id
            ORDER BY t.id DESC
        ')->getResultArray();

        $rawReleases = $db->query('
            SELECT r.*, l.name AS launcher_name
            FROM launcher_releases r
            JOIN launchers l ON l.id = r.launcher_id
            ORDER BY r.id DESC
        ')->getResultArray();

        $assetModel = new LauncherReleaseAssetModel();
        $releases   = [];
        foreach ($rawReleases as $release) {
            $releaseId             = (int) $release['id'];
            $release['assets']     = $assetModel->getForRelease($releaseId);
            $release['tutorials']  = array_values(array_filter(
                $tutorials,
                static fn (array $t): bool => (int) ($t['release_id'] ?? 0) === $releaseId
            ));
            $releases[]            = $release;
        }

        $videos = $db->query('
            SELECT v.*, l.name AS launcher_name
            FROM launcher_videos v
            JOIN launchers l ON l.id = v.launcher_id
            ORDER BY v.id DESC
        ')->getResultArray();

        return view('admin/launchers', [
            'pageTitle'      => 'Launcher Management — HF VI Admin',
            'currentUrl'     => '/admin/launchers',
            'activeAdminTab' => 'launchers',
            'activeNav'      => '',
            'launchers'      => $launchers,
            'releases'       => $releases,
            'tutorials'      => $tutorials,
            'videos'         => $videos,
            'status'         => $this->cleanText($this->request->getGet('status'), 40),
            'adminNav'       => hfvi_admin_nav_counts(),
        ]);
    }

    public function saveLauncher()
    {
        $idInfo = $this->parseOptionalId($this->request->getPost('id'));
        $id     = $idInfo['id'];

        $name             = $this->cleanText($this->request->getPost('name'), 120);
        $rawSlug          = $this->request->getPost('slug');
        $slug             = $this->normalizeSlug(is_string($rawSlug) && trim($rawSlug) !== '' ? $rawSlug : $name);
        $logoUrl          = $this->cleanText($this->request->getPost('logo_url'), 2048);
        $shortDescription = $this->cleanText($this->request->getPost('short_description'), 500);
        $description      = $this->cleanText($this->request->getPost('description'));
        $version          = $this->cleanText($this->request->getPost('version'), 80);
        $status           = $this->cleanText($this->request->getPost('status'), 80) ?: 'Information pending';
        $badgeColor       = $this->cleanText($this->request->getPost('badge_color'), 24) ?: 'orange';
        $features         = $this->cleanText($this->request->getPost('features'));
        $requirements     = $this->cleanText($this->request->getPost('requirements'));
        $published        = $this->request->getPost('published') === '1' ? 1 : 0;

        $linkValidator = Services::linkValidator();
        if (
            ! $idInfo['valid'] ||
            $name === '' ||
            $slug === '' ||
            ! $linkValidator->isValidLogoUrl($logoUrl) ||
            ! in_array($badgeColor, self::LAUNCHER_BADGE_COLORS, true)
        ) {
            return $this->adminRedirect('invalid-launcher');
        }

        $db = Database::connect();

        try {
            if ($id !== null) {
                $existing = (new LauncherModel())->select('id')->find($id);
                if (! is_array($existing)) {
                    return $this->adminRedirect('not-found');
                }

                $db->query(
                    'UPDATE launchers SET name = ?, slug = ?, logo_url = ?, short_description = ?,
                        description = ?, version = ?, status = ?, badge_color = ?, features = ?, requirements = ?,
                        published = ?, updated_at = CURRENT_TIMESTAMP
                     WHERE id = ?',
                    [
                        $name,
                        $slug,
                        $logoUrl,
                        $shortDescription,
                        $description,
                        $version !== '' ? $version : null,
                        $status,
                        $badgeColor,
                        $features,
                        $requirements,
                        $published,
                        $id,
                    ]
                );
            } else {
                $db->query(
                    'INSERT INTO launchers
                        (name, slug, logo_url, short_description, description, version, status, badge_color, features, requirements, published)
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                    [
                        $name,
                        $slug,
                        $logoUrl,
                        $shortDescription,
                        $description,
                        $version !== '' ? $version : null,
                        $status,
                        $badgeColor,
                        $features,
                        $requirements,
                        $published,
                    ]
                );
            }
        } catch (Throwable $e) {
            if ($this->isUniqueConstraintError($e)) {
                return $this->adminRedirect('slug-exists');
            }
            throw $e;
        }

        return $this->adminRedirect('saved');
    }

    public function deleteLauncher(string $idRaw)
    {
        $id = $this->parseRequiredId($idRaw);
        if ($id < 1) {
            return $this->adminRedirect('not-found');
        }

        (new LauncherModel())->delete($id);

        return $this->adminRedirect('deleted');
    }

    public function saveRelease()
    {
        $idInfo     = $this->parseOptionalId($this->request->getPost('id'));
        $id         = $idInfo['id'];
        $launcherId = $this->parseRequiredId($this->request->getPost('launcher_id'));
        $version    = $this->cleanText($this->request->getPost('version'), 80);
        $relDate    = $this->cleanText($this->request->getPost('release_date'), 10);
        $changelog  = $this->cleanText($this->request->getPost('changelog'));

        $rawNames   = $this->request->getPost('asset_file_name');
        $rawSizes   = $this->request->getPost('asset_file_size');
        $rawUrls    = $this->request->getPost('asset_download_url');
        $rawMirrors = $this->request->getPost('asset_mirror_url');

        $names   = is_array($rawNames) ? array_values($rawNames) : [$rawNames];
        $sizes   = is_array($rawSizes) ? array_values($rawSizes) : [$rawSizes];
        $urls    = is_array($rawUrls) ? array_values($rawUrls) : [$rawUrls];
        $mirrors = is_array($rawMirrors) ? array_values($rawMirrors) : [$rawMirrors];

        $assets        = [];
        $linkValidator = Services::linkValidator();
        foreach ($names as $index => $value) {
            $fileName    = $this->cleanText($value, 255);
            $fileSize    = $this->cleanText($sizes[$index] ?? '', 80);
            $downloadUrl = $this->cleanText($urls[$index] ?? '', 2048);
            $mirrorUrl   = $this->cleanText($mirrors[$index] ?? '', 2048);

            if (
                ($fileName === '' && ($fileSize !== '' || $downloadUrl !== '' || $mirrorUrl !== '')) ||
                ! $linkValidator->isValidOptionalHttpsUrl($downloadUrl) ||
                ! $linkValidator->isValidOptionalHttpsUrl($mirrorUrl)
            ) {
                return $this->adminRedirect('invalid-release');
            }

            $assets[] = [
                'fileName'    => $fileName,
                'fileSize'    => $fileSize,
                'downloadUrl' => $downloadUrl,
                'mirrorUrl'   => $mirrorUrl,
            ];
        }

        $launcherExists = $launcherId >= 1 && is_array((new LauncherModel())->select('id')->find($launcherId));
        if (
            ! $idInfo['valid'] ||
            count($assets) > 20 ||
            ! $launcherExists ||
            $version === '' ||
            ! $this->validDate($relDate)
        ) {
            return $this->adminRedirect('invalid-release');
        }

        $db = Database::connect();
        $db->transBegin();
        try {
            $savedId = $id;
            if ($savedId !== null) {
                $existing = (new LauncherReleaseModel())->select('id')->find($savedId);
                if (! is_array($existing)) {
                    $db->transRollback();
                    return $this->adminRedirect('not-found');
                }

                $db->query(
                    'UPDATE launcher_releases SET launcher_id = ?, version = ?, release_date = ?, changelog = ? WHERE id = ?',
                    [$launcherId, $version, $relDate !== '' ? $relDate : null, $changelog, $savedId]
                );
                $db->query('UPDATE launcher_tutorials SET launcher_id = ? WHERE release_id = ?', [$launcherId, $savedId]);
                $db->query('DELETE FROM launcher_release_assets WHERE release_id = ?', [$savedId]);
            } else {
                $db->query(
                    'INSERT INTO launcher_releases (launcher_id, version, release_date, changelog) VALUES (?, ?, ?, ?)',
                    [$launcherId, $version, $relDate !== '' ? $relDate : null, $changelog]
                );
                $savedId = (int) $db->insertID();
            }

            foreach ($assets as $asset) {
                if ($asset['fileName'] === '') {
                    continue;
                }
                $db->query(
                    'INSERT INTO launcher_release_assets (release_id, file_name, file_size, download_url, mirror_url) VALUES (?, ?, ?, ?, ?)',
                    [
                        $savedId,
                        $asset['fileName'],
                        $asset['fileSize'] !== '' ? $asset['fileSize'] : null,
                        $asset['downloadUrl'] !== '' ? $asset['downloadUrl'] : null,
                        $asset['mirrorUrl'] !== '' ? $asset['mirrorUrl'] : null,
                    ]
                );
            }

            $db->transCommit();
        } catch (Throwable $e) {
            $db->transRollback();
            throw $e;
        }

        return $this->adminRedirect('saved');
    }

    public function deleteRelease(string $idRaw)
    {
        $id = $this->parseRequiredId($idRaw);
        if ($id < 1) {
            return $this->adminRedirect('not-found');
        }

        (new LauncherReleaseModel())->delete($id);

        return $this->adminRedirect('deleted');
    }

    public function saveTutorial()
    {
        $idInfo    = $this->parseOptionalId($this->request->getPost('id'));
        $id        = $idInfo['id'];
        $releaseId = $this->parseRequiredId($this->request->getPost('release_id'));
        $title     = $this->cleanText($this->request->getPost('title'), 160);
        $rawSlug   = $this->request->getPost('slug');
        $slug      = $this->normalizeSlug(is_string($rawSlug) && trim($rawSlug) !== '' ? $rawSlug : $title);
        $category  = $this->cleanText($this->request->getPost('category'), 80) ?: 'Guide';
        $summary   = $this->cleanText($this->request->getPost('summary'), 500);
        $content   = $this->cleanText($this->request->getPost('content'));
        $published = $this->request->getPost('published') === '1' ? 1 : 0;

        $release = $releaseId >= 1
            ? (new LauncherReleaseModel())->select('id, launcher_id')->find($releaseId)
            : null;

        if (
            ! $idInfo['valid'] ||
            ! is_array($release) ||
            $title === '' ||
            $slug === '' ||
            $content === ''
        ) {
            return $this->adminRedirect('invalid-tutorial');
        }

        $db         = Database::connect();
        $launcherId = (int) $release['launcher_id'];

        try {
            if ($id !== null) {
                $existing = (new LauncherTutorialModel())->select('id')->find($id);
                if (! is_array($existing)) {
                    return $this->adminRedirect('not-found');
                }

                $db->query(
                    'UPDATE launcher_tutorials SET launcher_id = ?, release_id = ?, title = ?, slug = ?, category = ?,
                        summary = ?, content = ?, published = ?, updated_at = CURRENT_TIMESTAMP
                     WHERE id = ?',
                    [$launcherId, $releaseId, $title, $slug, $category, $summary, $content, $published, $id]
                );
            } else {
                $db->query(
                    'INSERT INTO launcher_tutorials
                        (launcher_id, release_id, title, slug, category, summary, content, published)
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
                    [$launcherId, $releaseId, $title, $slug, $category, $summary, $content, $published]
                );
            }
        } catch (Throwable $e) {
            if ($this->isUniqueConstraintError($e)) {
                return $this->adminRedirect('slug-exists');
            }
            throw $e;
        }

        return $this->adminRedirect('saved');
    }

    public function deleteTutorial(string $idRaw)
    {
        $id = $this->parseRequiredId($idRaw);
        if ($id < 1) {
            return $this->adminRedirect('not-found');
        }

        (new LauncherTutorialModel())->delete($id);

        return $this->adminRedirect('deleted');
    }

    public function saveVideo()
    {
        $launcherId = $this->parseRequiredId($this->request->getPost('launcher_id'));
        $youtubeUrl = $this->cleanText($this->request->getPost('youtube_url'), 2048);

        $launcherExists = $launcherId >= 1 && is_array((new LauncherModel())->select('id')->find($launcherId));
        if (! $launcherExists || youtube_video_id($youtubeUrl) === '') {
            return $this->adminRedirect('invalid-video');
        }

        (new LauncherVideoModel())->insert([
            'launcher_id' => $launcherId,
            'youtube_url' => $youtubeUrl,
        ]);

        return $this->adminRedirect('saved');
    }

    public function updateVideo(string $idRaw)
    {
        $id         = $this->parseRequiredId($idRaw);
        $launcherId = $this->parseRequiredId($this->request->getPost('launcher_id'));
        $youtubeUrl = $this->cleanText($this->request->getPost('youtube_url'), 2048);

        $launcherExists = $launcherId >= 1 && is_array((new LauncherModel())->select('id')->find($launcherId));
        if ($id < 1 || ! $launcherExists || youtube_video_id($youtubeUrl) === '') {
            return $this->adminRedirect('invalid-video');
        }

        $videoModel = new LauncherVideoModel();
        if (! is_array($videoModel->select('id')->find($id))) {
            return $this->adminRedirect('not-found');
        }

        $videoModel->update($id, [
            'launcher_id' => $launcherId,
            'youtube_url' => $youtubeUrl,
        ]);

        return $this->adminRedirect('saved');
    }

    public function deleteVideo(string $idRaw)
    {
        $id = $this->parseRequiredId($idRaw);
        if ($id < 1) {
            return $this->adminRedirect('not-found');
        }

        (new LauncherVideoModel())->delete($id);

        return $this->adminRedirect('deleted');
    }
}
