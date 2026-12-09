<?php

namespace App\Libraries;

use CodeIgniter\Database\BaseConnection;
use InvalidArgumentException;
use Normalizer;

class CommentService
{
    public const MAX_COMMENT_DEPTH = 8;

    public function isReservedCommentName(?string $name): bool
    {
        if (! is_string($name) || trim($name) === '') {
            return false;
        }

        $normalized = $name;
        if (class_exists(Normalizer::class)) {
            $nfkc = Normalizer::normalize($normalized, Normalizer::FORM_KC);
            if (is_string($nfkc)) {
                $normalized = $nfkc;
            }
        }

        $normalized = mb_strtolower($normalized, 'UTF-8');
        $normalized = (string) preg_replace('/[^\p{L}\p{N}]+/u', '', $normalized);

        return $normalized === 'hfvi'
            || str_starts_with($normalized, 'hfvi')
            || str_contains($normalized, 'hfvisupport');
    }

    /**
     * Builds a threaded comment tree from flat SQLite comment rows.
     *
     * @param list<array<string, mixed>> $commentRows
     * @return list<array<string, mixed>>
     */
    public function buildCommentTree(array $commentRows, int $repliesPerPage = 5, bool $sortRootNewestFirst = false): array
    {
        if ($commentRows === []) {
            return [];
        }

        $commentsById = [];
        foreach ($commentRows as $row) {
            $id = (int) $row['id'];
            $row['id'] = $id;
            $row['parent_comment_id'] = isset($row['parent_comment_id']) && $row['parent_comment_id'] !== null
                ? (int) $row['parent_comment_id']
                : null;
            $row['likes_count'] = (int) ($row['likes_count'] ?? 0);
            $row['replies']     = [];
            $commentsById[$id]  = &$row;
            unset($row);
        }

        $rootIds = [];
        foreach ($commentsById as $id => &$comment) {
            $parentId = $comment['parent_comment_id'];
            if ($parentId !== null && isset($commentsById[$parentId])) {
                $comment['parentComment'] = [
                    'id'   => $commentsById[$parentId]['id'],
                    'name' => $commentsById[$parentId]['name'],
                ];
                $commentsById[$parentId]['replies'][] = &$comment;
            } else {
                $rootIds[] = $id;
            }
        }
        unset($comment);

        $roots = [];
        foreach ($rootIds as $rootId) {
            $roots[] = $this->materializeNode($commentsById[$rootId]);
        }

        if ($sortRootNewestFirst) {
            usort($roots, static function (array $a, array $b): int {
                $timeCmp = strcmp((string) ($b['created_at'] ?? ''), (string) ($a['created_at'] ?? ''));
                return $timeCmp !== 0 ? $timeCmp : ((int) $b['id'] <=> (int) $a['id']);
            });
        }

        foreach ($roots as &$root) {
            $this->limitThreadDepth($root, 1);
            $this->prepareThread($root, ['id' => $root['id'], 'name' => $root['name']], 1, $repliesPerPage);
        }
        unset($root);

        return $roots;
    }

    /**
     * @param array<string, mixed> $node
     * @return array<string, mixed>
     */
    private function materializeNode(array $node): array
    {
        $replies = [];
        foreach ($node['replies'] as $reply) {
            $replies[] = $this->materializeNode($reply);
        }
        $node['replies'] = $replies;

        return $node;
    }

    /**
     * @param array<string, mixed> $node
     */
    private function limitThreadDepth(array &$node, int $depth): void
    {
        if ($depth >= self::MAX_COMMENT_DEPTH - 1) {
            $pending          = $node['replies'];
            $flattenedReplies = [];
            for ($index = 0; $index < count($pending); $index += 1) {
                $reply = $pending[$index];
                foreach ($reply['replies'] as $nested) {
                    $pending[] = $nested;
                }
                $reply['replies']       = [];
                $reply['parentComment'] = ['id' => $node['id'], 'name' => $node['name']];
                $flattenedReplies[]     = $reply;
            }
            $node['replies'] = $flattenedReplies;

            return;
        }

        foreach ($node['replies'] as &$reply) {
            $this->limitThreadDepth($reply, $depth + 1);
        }
        unset($reply);
    }

    /**
     * @param array<string, mixed> $node
     * @param array{id: int, name: string} $rootInfo
     */
    private function prepareThread(array &$node, array $rootInfo, int $depth, int $repliesPerPage): void
    {
        $node['rootComment']  = $rootInfo;
        $node['replyPages']   = array_chunk($node['replies'], max(1, $repliesPerPage));
        $node['canReply']     = $depth < self::MAX_COMMENT_DEPTH;
        $node['repliesCount'] = 0;

        foreach ($node['replies'] as &$reply) {
            $this->prepareThread($reply, $rootInfo, $depth + 1, $repliesPerPage);
            $node['repliesCount'] += 1 + (int) $reply['repliesCount'];
        }
        unset($reply);
    }

    public function getCommentDepth(
        BaseConnection $db,
        int $commentId,
        int $ownerId,
        string $tableName = 'launcher_comments',
        string $ownerColumn = 'launcher_id'
    ): int {
        $allowed = ['game_comments:game_id', 'launcher_comments:launcher_id'];
        if (! in_array($tableName . ':' . $ownerColumn, $allowed, true)) {
            throw new InvalidArgumentException('Unsupported comment table');
        }

        $sql = "
            WITH RECURSIVE ancestor_chain(id, parent_comment_id, depth) AS (
                SELECT id, parent_comment_id, 1
                FROM {$tableName}
                WHERE id = ? AND {$ownerColumn} = ?
                UNION ALL
                SELECT parent.id, parent.parent_comment_id, ancestor_chain.depth + 1
                FROM {$tableName} parent
                JOIN ancestor_chain ON parent.id = ancestor_chain.parent_comment_id
                WHERE ancestor_chain.depth < ?
            )
            SELECT COALESCE(MAX(depth), 0) AS depth
            FROM ancestor_chain
        ";

        $row = $db->query($sql, [$commentId, $ownerId, self::MAX_COMMENT_DEPTH])->getRowArray();

        return (int) ($row['depth'] ?? 0);
    }
}
