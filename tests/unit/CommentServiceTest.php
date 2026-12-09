<?php

namespace Tests\Unit;

use App\Libraries\CommentService;
use Config\Database;
use PHPUnit\Framework\TestCase;

final class CommentServiceTest extends TestCase
{
    public function testReservesHfViIdentityWithoutBlockingHfGames(): void
    {
        $service = new CommentService();

        $this->assertTrue($service->isReservedCommentName('HF VI'));
        $this->assertTrue($service->isReservedCommentName('h f-v.i Support'));
        $this->assertFalse($service->isReservedCommentName('HF Games'));
        $this->assertFalse($service->isReservedCommentName('HF Games Support'));
    }

    public function testBoundsTreeRecursionWhilePreservingNestedReplies(): void
    {
        $service = new CommentService();
        $rows    = [];
        $total   = CommentService::MAX_COMMENT_DEPTH + 6;

        for ($i = 0; $i < $total; $i += 1) {
            $rows[] = [
                'id'                => $i + 1,
                'parent_comment_id' => $i === 0 ? null : $i,
                'name'              => 'Visitor ' . ($i + 1),
                'comment'           => 'Comment ' . ($i + 1),
                'created_at'        => sprintf('2026-01-01 00:00:%02d', $i),
                'likes_count'       => 0,
            ];
        }

        $roots   = $service->buildCommentTree($rows);
        $pending = [['comment' => $roots[0], 'depth' => 1]];
        $count   = 0;
        $maxSeen = 0;

        while ($pending !== []) {
            $item    = array_pop($pending);
            $count  += 1;
            $maxSeen = max($maxSeen, $item['depth']);
            foreach ($item['comment']['replies'] as $reply) {
                $pending[] = ['comment' => $reply, 'depth' => $item['depth'] + 1];
            }
        }

        $this->assertCount(1, $roots);
        $this->assertSame($total, $count);
        $this->assertSame(CommentService::MAX_COMMENT_DEPTH, $maxSeen);
        $this->assertSame($total - 1, $roots[0]['repliesCount']);
        $this->assertTrue($roots[0]['canReply']);
    }

    public function testCapsAncestorDepthLookupScopedToLauncher(): void
    {
        $db = Database::connect('tests');
        $db->query('CREATE TABLE IF NOT EXISTS launcher_comments (id INTEGER PRIMARY KEY, launcher_id INTEGER NOT NULL, parent_comment_id INTEGER)');
        $db->query('DELETE FROM launcher_comments');

        for ($i = 1; $i <= 10; $i += 1) {
            $parent = $i === 1 ? null : $i - 1;
            $db->query('INSERT INTO launcher_comments (id, launcher_id, parent_comment_id) VALUES (?, ?, ?)', [$i, 7, $parent]);
        }

        $service = new CommentService();
        $this->assertSame(1, $service->getCommentDepth($db, 1, 7));
        $this->assertSame(7, $service->getCommentDepth($db, 7, 7));
        $this->assertSame(CommentService::MAX_COMMENT_DEPTH, $service->getCommentDepth($db, 10, 7));
        $this->assertSame(0, $service->getCommentDepth($db, 10, 8));
        $this->assertSame(0, $service->getCommentDepth($db, 999, 7));
    }
}
