<?php

namespace App\Models;

use CodeIgniter\Model;

class LauncherModel extends Model
{
    protected $table         = 'launchers';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;

    protected $allowedFields = [
        'name',
        'slug',
        'logo_url',
        'short_description',
        'description',
        'version',
        'status',
        'badge_color',
        'features',
        'requirements',
        'published',
        'created_at',
        'updated_at',
    ];

    /**
     * @return list<array<string, mixed>>
     */
    public function getPublishedRecent(int $limit = 6): array
    {
        return $this->where('published', 1)
            ->orderBy('updated_at', 'DESC')
            ->orderBy('id', 'DESC')
            ->findAll($limit);
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function getPublishedCatalogWithCounts(): array
    {
        $sql = '
            SELECT l.*,
                (SELECT COUNT(*) FROM launcher_releases r WHERE r.launcher_id = l.id) AS release_count,
                (SELECT MAX(r.release_date) FROM launcher_releases r WHERE r.launcher_id = l.id) AS latest_release_date
            FROM launchers l
            WHERE l.published = 1
            ORDER BY l.name COLLATE NOCASE
        ';

        return $this->db->query($sql)->getResultArray();
    }

    /**
     * @return array<string, mixed>|null
     */
    public function findPublishedBySlug(string $slug): ?array
    {
        $row = $this->where('slug', $slug)
            ->where('published', 1)
            ->first();

        return is_array($row) ? $row : null;
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function searchPublished(string $query, int $limit = 12): array
    {
        $pattern = '%' . $query . '%';
        $sql     = '
            SELECT name, slug, short_description
            FROM launchers
            WHERE published = 1
              AND (name LIKE ? OR short_description LIKE ? OR description LIKE ?)
            ORDER BY name COLLATE NOCASE
            LIMIT ?
        ';

        return $this->db->query($sql, [$pattern, $pattern, $pattern, $limit])->getResultArray();
    }
}
