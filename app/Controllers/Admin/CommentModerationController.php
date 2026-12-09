<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Libraries\CommentService;
use App\Models\LauncherCommentModel;
use App\Models\LauncherCommentReportModel;
use Config\Database;
use Config\Services;

class CommentModerationController extends BaseController
{
    private const MAX_COMMENT_LENGTH = 2000;

    private function moderationRedirect(string $status, string $section = 'comments')
    {
        $targetSection = $section === 'reports' ? 'reports' : 'comments';
        $anchor        = $targetSection === 'reports' ? 'community-reports' : 'community-comments';

        return redirect()->to(
            '/admin/launcher-comments?status=' . rawurlencode($status) . '&section=' . $targetSection . '#' . $anchor
        );
    }

    public function index(): string
    {
        $reportModel    = new LauncherCommentReportModel();
        $commentModel   = new LauncherCommentModel();
        $commentService = Services::commentService();
        $db             = Database::connect();

        $reports  = $reportModel->getPendingReports();
        $comments = $commentModel->getRecentForModeration(100);

        foreach ($comments as &$comment) {
            $comment['canReply'] = $commentService->getCommentDepth(
                $db,
                (int) $comment['id'],
                (int) $comment['launcher_id'],
                'launcher_comments',
                'launcher_id'
            ) < CommentService::MAX_COMMENT_DEPTH;
        }
        unset($comment);

        $rawStatus = $this->request->getGet('status');
        $status    = is_string($rawStatus) ? mb_substr(trim($rawStatus), 0, 40) : '';

        return view('admin/launcher_comments', [
            'pageTitle'      => 'Launcher Comments & Reports — HF VI Admin',
            'currentUrl'     => '/admin/launcher-comments',
            'activeAdminTab' => 'community',
            'activeNav'      => '',
            'reports'        => $reports,
            'comments'       => $comments,
            'status'         => $status,
            'adminNav'       => hfvi_admin_nav_counts(),
        ]);
    }

    public function resolveReport(string $idRaw)
    {
        $reportId = (int) $idRaw;
        if (! ctype_digit($idRaw) || $reportId < 1) {
            return redirect()->to('/admin/launchers?status=invalid-comment');
        }

        return Services::commentCache()->withCommentWriteLock(function () use ($reportId) {
            Database::connect()->query(
                "UPDATE launcher_comment_reports SET status = 'resolved' WHERE id = ?",
                [$reportId]
            );

            return $this->moderationRedirect('resolved', 'reports');
        });
    }

    public function reply(string $idRaw)
    {
        return Services::commentCache()->withCommentWriteLock(function () use ($idRaw) {
            $commentId = (int) $idRaw;
            if (! ctype_digit($idRaw) || $commentId < 1) {
                return redirect()->to('/admin/launchers?status=invalid-comment');
            }

            $commentModel = new LauncherCommentModel();
            $parent       = $commentModel
                ->select('id, launcher_id')
                ->where('id', $commentId)
                ->first();

            if (! is_array($parent)) {
                return redirect()->to('/admin/launchers?status=comment-not-found');
            }

            $db             = Database::connect();
            $commentService = Services::commentService();
            $launcherId     = (int) $parent['launcher_id'];

            if ($commentService->getCommentDepth($db, $commentId, $launcherId, 'launcher_comments', 'launcher_id') >= CommentService::MAX_COMMENT_DEPTH) {
                return redirect()->to('/admin/launchers?status=reply-depth-limit');
            }

            $rawReply = $this->request->getPost('comment');
            $reply    = is_string($rawReply) ? trim($rawReply) : '';
            if ($reply === '' || mb_strlen($reply) > self::MAX_COMMENT_LENGTH) {
                return redirect()->to('/admin/launchers?status=invalid-reply');
            }

            $address = $this->request->getIPAddress() ?: 'unknown';
            $ipHash  = hash_hmac('sha256', $address, Services::hfviConfig()->getSigningSecret());

            $commentModel->insert([
                'launcher_id'       => $launcherId,
                'parent_comment_id' => $commentId,
                'name'              => 'HF VI',
                'comment'           => $reply,
                'ip_hash'           => $ipHash,
            ]);

            Services::commentCache()->invalidateLauncherCommentsCache($launcherId);

            return $this->moderationRedirect('reply-saved', 'comments');
        });
    }

    public function delete(string $idRaw)
    {
        return Services::commentCache()->withCommentWriteLock(function () use ($idRaw) {
            $commentId    = (int) $idRaw;
            $commentModel = new LauncherCommentModel();
            $comment      = $commentModel->select('launcher_id')->where('id', $commentId)->first();

            $commentModel->delete($commentId);
            if (is_array($comment) && isset($comment['launcher_id'])) {
                Services::commentCache()->invalidateLauncherCommentsCache((int) $comment['launcher_id']);
            }

            $section = (string) ($this->request->getPost('section') ?? 'comments');

            return $this->moderationRedirect('deleted', $section);
        });
    }
}
