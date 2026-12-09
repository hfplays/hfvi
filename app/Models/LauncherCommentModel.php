<?php

namespace App\Models;

use CodeIgniter\Model;

class LauncherCommentModel extends Model
{
    protected $table         = 'launcher_comments';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;

    protected $allowedFields = [
        'launcher_id',
        'parent_comment_id',
        'name',
        'comment',
        'ip_hash',
        'created_at',
    ];

    /**
     * @return list<array<string, mixed>>
     */
    public function getCommentsWithLikesForLauncher(int $launcherId): array
    {
        $sql = '
            SELECT c.id, c.parent_comment_id, c.name, c.comment, c.created_at,
                   COUNT(l.comment_id) AS likes_count, 0 AS dislikes_count
            FROM launcher_comments c
            LEFT JOIN launcher_comment_likes l ON l.comment_id = c.id
            WHERE c.launcher_id = ?
            GROUP BY c.id
            ORDER BY c.created_at ASC, c.id ASC
        ';

        return $this->db->query($sql, [$launcherId])->getResultArray();
    }

    public function countRecentByIpHash(string $ipHash): int
    {
        $row = $this->db->query(
            "SELECT COUNT(*) AS count FROM launcher_comments WHERE ip_hash = ? AND created_at >= datetime('now', '-15 minutes')",
            [$ipHash]
        )->getRowArray();

        return (int) ($row['count'] ?? 0);
    }

    public function hasRecentDuplicate(int $launcherId, string $ipHash, string $name, string $comment): bool
    {
        $row = $this->db->query(
            "SELECT id FROM launcher_comments
             WHERE launcher_id = ? AND ip_hash = ? AND name = ? AND comment = ?
               AND created_at >= datetime('now', '-10 seconds')
             LIMIT 1",
            [$launcherId, $ipHash, $name, $comment]
        )->getRowArray();

        return is_array($row);
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function getRecentForModeration(int $limit = 100): array
    {
        $sql = '
            SELECT c.id, c.parent_comment_id, c.launcher_id, c.name, c.comment, c.created_at,
                   l.name AS launcher_name, l.slug AS launcher_slug
            FROM launcher_comments c
            JOIN launchers l ON l.id = c.launcher_id
            ORDER BY c.created_at DESC
            LIMIT ?
        ';

        return $this->db->query($sql, [$limit])->getResultArray();
    }
}
