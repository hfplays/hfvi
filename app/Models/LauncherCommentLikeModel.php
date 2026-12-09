<?php

namespace App\Models;

use CodeIgniter\Model;

class LauncherCommentLikeModel extends Model
{
    protected $table         = 'launcher_comment_likes';
    protected $primaryKey    = 'comment_id';
    protected $useAutoIncrement = false;
    protected $returnType    = 'array';
    protected $useTimestamps = false;

    protected $allowedFields = [
        'comment_id',
        'voter_id',
        'created_at',
    ];

    /**
     * @return array{liked: bool, likes: int}
     */
    public function toggleLike(int $commentId, string $voterId): array
    {
        $existing = $this->db->query(
            'SELECT 1 FROM launcher_comment_likes WHERE comment_id = ? AND voter_id = ?',
            [$commentId, $voterId]
        )->getRowArray();

        if (is_array($existing)) {
            $this->db->query(
                'DELETE FROM launcher_comment_likes WHERE comment_id = ? AND voter_id = ?',
                [$commentId, $voterId]
            );
            $liked = false;
        } else {
            $this->db->query(
                'INSERT INTO launcher_comment_likes (comment_id, voter_id) VALUES (?, ?)',
                [$commentId, $voterId]
            );
            $liked = true;
        }

        $row = $this->db->query(
            'SELECT COUNT(*) AS count FROM launcher_comment_likes WHERE comment_id = ?',
            [$commentId]
        )->getRowArray();

        return [
            'liked' => $liked,
            'likes' => (int) ($row['count'] ?? 0),
        ];
    }
}
