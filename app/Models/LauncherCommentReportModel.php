<?php

namespace App\Models;

use CodeIgniter\Model;

class LauncherCommentReportModel extends Model
{
    protected $table         = 'launcher_comment_reports';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;

    protected $allowedFields = [
        'comment_id',
        'ip_hash',
        'reason',
        'status',
        'created_at',
    ];

    public function countRecentByIpHash(string $ipHash): int
    {
        $row = $this->db->query(
            "SELECT COUNT(*) AS count FROM launcher_comment_reports WHERE ip_hash = ? AND created_at >= datetime('now', '-1 hour')",
            [$ipHash]
        )->getRowArray();

        return (int) ($row['count'] ?? 0);
    }

    public function createReportIfAbsent(int $commentId, string $ipHash, string $reason): void
    {
        $this->db->query(
            'INSERT OR IGNORE INTO launcher_comment_reports (comment_id, ip_hash, reason) VALUES (?, ?, ?)',
            [$commentId, $ipHash, $reason]
        );
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function getPendingReports(): array
    {
        $sql = "
            SELECT r.id AS report_id, r.reason, r.created_at AS reported_at,
                   c.id AS comment_id, c.name, c.comment, l.name AS launcher_name, l.slug AS launcher_slug
            FROM launcher_comment_reports r
            JOIN launcher_comments c ON c.id = r.comment_id
            JOIN launchers l ON l.id = c.launcher_id
            WHERE r.status = 'pending'
            ORDER BY r.created_at DESC
        ";

        return $this->db->query($sql)->getResultArray();
    }
}
