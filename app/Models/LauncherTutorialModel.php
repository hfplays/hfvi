<?php

namespace App\Models;

use CodeIgniter\Model;

class LauncherTutorialModel extends Model
{
    protected $table         = 'launcher_tutorials';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;

    protected $allowedFields = [
        'launcher_id',
        'release_id',
        'title',
        'slug',
        'category',
        'summary',
        'content',
        'published',
        'updated_at',
    ];

    /**
     * @return list<array<string, mixed>>
     */
    public function getPublishedForRelease(int $releaseId): array
    {
        return $this->select('title, slug, category, summary, updated_at')
            ->where('release_id', $releaseId)
            ->where('published', 1)
            ->orderBy('updated_at', 'DESC')
            ->orderBy('id', 'DESC')
            ->findAll();
    }

    /**
     * @return array<string, mixed>|null
     */
    public function findPublishedTutorial(int $launcherId, int $releaseId, string $tutorialSlug): ?array
    {
        $sql = '
            SELECT t.*, r.version AS release_version
            FROM launcher_tutorials t
            JOIN launcher_releases r ON r.id = t.release_id AND r.launcher_id = t.launcher_id
            WHERE t.launcher_id = ? AND t.release_id = ? AND t.slug = ? AND t.published = 1
            LIMIT 1
        ';

        $row = $this->db->query($sql, [$launcherId, $releaseId, $tutorialSlug])->getRowArray();

        return is_array($row) ? $row : null;
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function searchPublished(string $query, int $limit = 12): array
    {
        $pattern = '%' . $query . '%';
        $sql     = '
            SELECT t.title, t.slug, t.summary, t.release_id, r.version AS release_version,
                   l.name AS launcher_name, l.slug AS launcher_slug
            FROM launcher_tutorials t
            JOIN launchers l ON l.id = t.launcher_id
            JOIN launcher_releases r ON r.id = t.release_id AND r.launcher_id = l.id
            WHERE t.published = 1 AND l.published = 1
              AND (t.title LIKE ? OR t.summary LIKE ?)
            ORDER BY t.updated_at DESC, t.id DESC
            LIMIT ?
        ';

        return $this->db->query($sql, [$pattern, $pattern, $limit])->getResultArray();
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function getSitemapRows(): array
    {
        $sql = '
            SELECT t.slug AS tutorial_slug, t.updated_at, t.release_id, l.slug AS launcher_slug
            FROM launcher_tutorials t
            JOIN launchers l ON l.id = t.launcher_id
            JOIN launcher_releases r ON r.id = t.release_id AND r.launcher_id = l.id
            WHERE t.published = 1 AND l.published = 1
        ';

        return $this->db->query($sql)->getResultArray();
    }
}
