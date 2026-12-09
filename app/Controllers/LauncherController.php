<?php

namespace App\Controllers;

use App\Libraries\CommentService;
use App\Models\LauncherCommentLikeModel;
use App\Models\LauncherCommentModel;
use App\Models\LauncherCommentReportModel;
use App\Models\LauncherModel;
use App\Models\LauncherReleaseAssetModel;
use App\Models\LauncherReleaseModel;
use App\Models\LauncherTutorialModel;
use App\Models\LauncherVideoModel;
use Config\Services;

class LauncherController extends BaseController
{
    private const MAX_COMMENT_LENGTH  = 2000;
    private const MAX_NICKNAME_LENGTH = 60;

    private function hashAddress(): string
    {
        $address = $this->request->getIPAddress() ?: 'unknown';
        $secret  = Services::hfviConfig()->getSigningSecret();

        return hash_hmac('sha256', $address, $secret);
    }

    private function renderNotFound()
    {
        $uri        = $this->request->getUri();
        $currentUrl = '/' . ltrim($uri->getPath(), '/') . ($uri->getQuery() !== '' ? '?' . $uri->getQuery() : '');

        return $this->response
            ->setStatusCode(404)
            ->setBody(view('pages/errors/404', [
                'pageTitle'       => 'Launcher Not Found — HF VI',
                'pageDescription' => 'This launcher is unavailable in the HF VI catalog.',
                'currentUrl'      => $currentUrl,
                'activeNav'       => 'launchers',
            ]));
    }

    private function getSearchQuery(): string
    {
        $q = $this->request->getGet('q');

        return is_string($q) ? mb_substr(trim($q), 0, 100) : '';
    }

    /**
     * @return array{launchers: list<array<string, mixed>>, tutorials: list<array<string, mixed>>}
     */
    private function searchContent(string $query): array
    {
        if (mb_strlen($query) < 2) {
            return ['launchers' => [], 'tutorials' => []];
        }

        $launcherModel = new LauncherModel();
        $tutorialModel = new LauncherTutorialModel();

        return [
            'launchers' => $launcherModel->searchPublished($query, 12),
            'tutorials' => $tutorialModel->searchPublished($query, 12),
        ];
    }

    public function apiSiteSearch()
    {
        $query   = $this->getSearchQuery();
        $matches = $this->searchContent($query);
        $results = [];

        foreach (array_slice($matches['launchers'], 0, 4) as $launcher) {
            $results[] = [
                'type'        => 'launcher',
                'title'       => $launcher['name'],
                'description' => $launcher['short_description'],
                'href'        => '/launchers/' . rawurlencode((string) $launcher['slug']),
            ];
        }

        foreach (array_slice($matches['tutorials'], 0, 4) as $tutorial) {
            $results[] = [
                'type'        => 'tutorial',
                'title'       => $tutorial['title'],
                'description' => $tutorial['launcher_name'] . ' v' . $tutorial['release_version'] . ' - ' . ($tutorial['summary'] ?? ''),
                'href'        => '/launchers/' . rawurlencode((string) $tutorial['launcher_slug'])
                    . '/releases/' . (int) $tutorial['release_id']
                    . '/tutorials/' . rawurlencode((string) $tutorial['slug']),
            ];
        }

        return $this->response->setJSON(array_slice($results, 0, 8));
    }

    public function search(): string
    {
        $query   = $this->getSearchQuery();
        $matches = $this->searchContent($query);

        return view('pages/search', [
            'pageTitle'       => $query !== '' ? "Search: {$query} - HF VI" : 'Search HF VI',
            'pageDescription' => 'Search HF VI launcher projects and documentation.',
            'query'           => $query,
            'launchers'       => $matches['launchers'],
            'tutorials'       => $matches['tutorials'],
        ]);
    }

    public function index(): string
    {
        $launcherModel = new LauncherModel();

        return view('pages/launchers', [
            'pageTitle'       => 'Launcher Catalog — HF VI',
            'pageDescription' => 'Explore launcher projects, verified releases, and documentation in the HF VI catalog.',
            'launchers'       => $launcherModel->getPublishedCatalogWithCounts(),
            'activeNav'       => 'launchers',
        ]);
    }

    public function tutorialsRedirect()
    {
        return redirect()->to('/launchers', 301);
    }

    public function tutorialDetail(string $slug, string $releaseIdRaw, string $tutorialSlug)
    {
        $launcherModel = new LauncherModel();
        $launcher      = $launcherModel->findPublishedBySlug($slug);
        if ($launcher === null) {
            return $this->renderNotFound();
        }

        $releaseId = (int) $releaseIdRaw;
        if (! ctype_digit($releaseIdRaw) || $releaseId < 1) {
            return $this->renderNotFound();
        }

        $tutorialModel = new LauncherTutorialModel();
        $tutorial      = $tutorialModel->findPublishedTutorial((int) $launcher['id'], $releaseId, $tutorialSlug);
        if ($tutorial === null) {
            return $this->renderNotFound();
        }

        $sections = Services::tutorialParser()->parseSections((string) ($tutorial['content'] ?? ''));

        return view('pages/tutorial_detail', [
            'pageTitle'       => $tutorial['title'] . ' — ' . $launcher['name'] . ' — HF VI',
            'pageDescription' => ($tutorial['summary'] ?? '') !== ''
                ? $tutorial['summary']
                : 'Read ' . $tutorial['title'] . ' for ' . $launcher['name'] . '.',
            'launcher'        => $launcher,
            'tutorial'        => $tutorial,
            'releaseId'       => $releaseId,
            'sections'        => $sections,
            'activeNav'       => 'launchers',
        ]);
    }

    public function tutorialRedirect(string $slug, string $tutorialSlug)
    {
        $launcher = (new LauncherModel())->findPublishedBySlug($slug);
        if ($launcher === null) {
            return $this->renderNotFound();
        }

        $tutorial = (new LauncherTutorialModel())
            ->select('release_id')
            ->where('launcher_id', (int) $launcher['id'])
            ->where('slug', $tutorialSlug)
            ->where('published', 1)
            ->where('release_id IS NOT NULL', null, false)
            ->first();

        if (! is_array($tutorial) || empty($tutorial['release_id'])) {
            return $this->renderNotFound();
        }

        return redirect()->to(
            '/launchers/' . rawurlencode((string) $launcher['slug'])
            . '/releases/' . (int) $tutorial['release_id']
            . '/tutorials/' . rawurlencode($tutorialSlug),
            301
        );
    }

    public function detail(string $slug)
    {
        $launcher = (new LauncherModel())->findPublishedBySlug($slug);
        if ($launcher === null) {
            return $this->renderNotFound();
        }

        $releaseModel  = new LauncherReleaseModel();
        $assetModel    = new LauncherReleaseAssetModel();
        $tutorialModel = new LauncherTutorialModel();
        $videoModel    = new LauncherVideoModel();
        $commentModel  = new LauncherCommentModel();

        $releases = [];
        foreach ($releaseModel->getForLauncher((int) $launcher['id']) as $release) {
            $rid                = (int) $release['id'];
            $release['assets']    = $assetModel->getForRelease($rid);
            $release['tutorials'] = $tutorialModel->getPublishedForRelease($rid);
            $releases[]         = $release;
        }

        $ytHelper = new \App\Libraries\YoutubeHelper();
        $videos   = [];
        foreach ($videoModel->getForLauncher((int) $launcher['id']) as $video) {
            $ytId = $ytHelper->getYoutubeVideoId((string) ($video['youtube_url'] ?? ''));
            if ($ytId !== '') {
                $video['youtubeId'] = $ytId;
                $videos[]           = $video;
            }
        }

        $sort          = $this->request->getGet('sort') === 'liked' ? 'liked' : 'newest';
        $cacheService  = Services::commentCache();
        $cached        = $cacheService->getLauncherCommentsCache((int) $launcher['id']);
        $comments      = $cached['data'] ?? null;

        if ($comments === null) {
            $comments = $commentModel->getCommentsWithLikesForLauncher((int) $launcher['id']);
            if ($cached !== null) {
                $cacheService->setLauncherCommentsCache((int) $launcher['id'], $comments, $cached['revision']);
            }
        }

        $commentService = Services::commentService();
        $commentTree    = $commentService->buildCommentTree($comments, 5, $sort === 'newest');
        if ($sort === 'liked') {
            usort($commentTree, static function (array $a, array $b): int {
                $likesCmp = ((int) $b['likes_count']) <=> ((int) $a['likes_count']);
                return $likesCmp !== 0 ? $likesCmp : ((int) $b['id'] <=> (int) $a['id']);
            });
        }

        $rawStatus     = (string) ($this->request->getGet('commentStatus') ?? '');
        $validStatuses = ['saved', 'invalid', 'limited', 'spam', 'reported', 'reserved'];
        $commentStatus = in_array($rawStatus, $validStatuses, true) ? $rawStatus : '';

        return view('pages/launcher_detail', [
            'pageTitle'       => $launcher['name'] . ' — Launcher Details & Guides — HF VI',
            'pageDescription' => ($launcher['short_description'] ?? '') !== ''
                ? $launcher['short_description']
                : 'Project information and documentation for ' . $launcher['name'] . '.',
            'launcher'        => $launcher,
            'releases'        => $releases,
            'videos'          => $videos,
            'comments'        => $commentTree,
            'commentsCount'   => count($comments),
            'commentStatus'   => $commentStatus,
            'sort'            => $sort,
            'activeNav'       => 'launchers',
        ]);
    }

    public function postComment(string $slug)
    {
        $destination = '/launchers/' . rawurlencode($slug);

        return Services::commentCache()->withCommentWriteLock(function () use ($slug, $destination) {
            $launcher = (new LauncherModel())->findPublishedBySlug($slug);
            if ($launcher === null) {
                return $this->response->setStatusCode(404)->setBody('Launcher not found');
            }

            $honeypot = $this->request->getPost('website');
            if (is_string($honeypot) && trim($honeypot) !== '') {
                return redirect()->to($destination . '?commentStatus=spam#comments');
            }

            $rawName   = $this->request->getPost('name');
            $nameInput = is_string($rawName) ? trim($rawName) : '';
            $name      = $nameInput !== '' ? $nameInput : 'Anonymous';

            $rawComment = $this->request->getPost('comment');
            $comment    = is_string($rawComment) ? trim($rawComment) : '';

            $rawParent       = $this->request->getPost('parent_comment_id');
            $hasParent       = is_string($rawParent) && trim($rawParent) !== '';
            $parentCommentId = $hasParent ? (int) $rawParent : null;

            if (
                mb_strlen($name) > self::MAX_NICKNAME_LENGTH ||
                $comment === '' ||
                mb_strlen($comment) > self::MAX_COMMENT_LENGTH
            ) {
                return redirect()->to($destination . '?commentStatus=invalid#comments');
            }

            $commentService = Services::commentService();
            if ($commentService->isReservedCommentName($name)) {
                return redirect()->to($destination . '?commentStatus=reserved#comments');
            }

            if ($hasParent && (! ctype_digit(trim((string) $rawParent)) || $parentCommentId < 1)) {
                return redirect()->to($destination . '?commentStatus=invalid#comments');
            }

            $ipHash       = $this->hashAddress();
            $commentModel = new LauncherCommentModel();
            if ($commentModel->countRecentByIpHash($ipHash) >= 5) {
                return redirect()->to($destination . '?commentStatus=limited#comments');
            }

            $launcherId = (int) $launcher['id'];
            $db         = \Config\Database::connect();

            if ($parentCommentId !== null) {
                $parent = $commentModel
                    ->select('id')
                    ->where('id', $parentCommentId)
                    ->where('launcher_id', $launcherId)
                    ->first();

                if (
                    ! is_array($parent) ||
                    $commentService->getCommentDepth($db, $parentCommentId, $launcherId, 'launcher_comments', 'launcher_id') >= CommentService::MAX_COMMENT_DEPTH
                ) {
                    return redirect()->to($destination . '?commentStatus=invalid#comments');
                }
            }

            if ($commentModel->hasRecentDuplicate($launcherId, $ipHash, $name, $comment)) {
                return redirect()->to($destination . '?commentStatus=spam#comments');
            }

            $commentModel->insert([
                'launcher_id'       => $launcherId,
                'parent_comment_id' => $parentCommentId,
                'name'              => $name,
                'comment'           => $comment,
                'ip_hash'           => $ipHash,
            ]);

            Services::commentCache()->invalidateLauncherCommentsCache($launcherId);

            return redirect()->to($destination . '?commentStatus=saved#comments');
        });
    }

    public function likeComment(string $slug, string $commentIdRaw)
    {
        return Services::commentCache()->withCommentWriteLock(function () use ($slug, $commentIdRaw) {
            $launcher  = (new LauncherModel())->findPublishedBySlug($slug);
            $commentId = (int) $commentIdRaw;
            if ($launcher === null || ! ctype_digit($commentIdRaw) || $commentId < 1) {
                return $this->response->setStatusCode(404)->setJSON(['error' => 'Comment not found']);
            }

            $commentModel = new LauncherCommentModel();
            $comment      = $commentModel
                ->select('id')
                ->where('id', $commentId)
                ->where('launcher_id', (int) $launcher['id'])
                ->first();

            if (! is_array($comment)) {
                return $this->response->setStatusCode(404)->setJSON(['error' => 'Comment not found']);
            }

            $voterId = $this->request->getCookie('hf_vi_voter');
            if (! is_string($voterId) || preg_match('/^[a-f0-9]{48}$/', $voterId) !== 1) {
                $voterId = bin2hex(random_bytes(24));
                setcookie('hf_vi_voter', $voterId, [
                    'expires'  => time() + (365 * 86400),
                    'path'     => '/',
                    'secure'   => Services::adminAuth()->isRequestSecure($this->request),
                    'httponly' => true,
                    'samesite' => 'Lax',
                ]);
            }

            $result = (new LauncherCommentLikeModel())->toggleLike($commentId, $voterId);
            Services::commentCache()->invalidateLauncherCommentsCache((int) $launcher['id']);

            return $this->response->setJSON([
                'liked'     => $result['liked'],
                'likes'     => $result['likes'],
                'csrfToken' => csrf_hash(),
            ]);
        });
    }

    public function reportComment(string $slug, string $commentIdRaw)
    {
        $destination = '/launchers/' . rawurlencode($slug);

        return Services::commentCache()->withCommentWriteLock(function () use ($slug, $commentIdRaw, $destination) {
            $launcher  = (new LauncherModel())->findPublishedBySlug($slug);
            $commentId = (int) $commentIdRaw;
            if ($launcher === null || ! ctype_digit($commentIdRaw) || $commentId < 1) {
                return $this->response->setStatusCode(404)->setBody('Comment not found');
            }

            $comment = (new LauncherCommentModel())
                ->select('id')
                ->where('id', $commentId)
                ->where('launcher_id', (int) $launcher['id'])
                ->first();

            if (! is_array($comment)) {
                return $this->response->setStatusCode(404)->setBody('Comment not found');
            }

            $ipHash      = $this->hashAddress();
            $reportModel = new LauncherCommentReportModel();
            if ($reportModel->countRecentByIpHash($ipHash) >= 10) {
                return redirect()->to($destination . '?commentStatus=limited#comments');
            }

            $rawReason = $this->request->getPost('reason');
            $reason    = is_string($rawReason) ? mb_substr(trim($rawReason), 0, 250) : '';
            $reportModel->createReportIfAbsent($commentId, $ipHash, $reason);

            return redirect()->to($destination . '?commentStatus=reported#comments');
        });
    }
}
