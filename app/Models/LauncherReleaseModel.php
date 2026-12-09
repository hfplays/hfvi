<?php

namespace App\Models;

use CodeIgniter\Model;

class LauncherReleaseModel extends Model
{
    protected $table         = 'launcher_releases';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;

    protected $allowedFields = [
        'launcher_id',
        'version',
        'release_date',
        'changelog',
        'created_at',
    ];

    /**
     * @return list<array<string, mixed>>
     */
    public function getRecentPublishedReleases(int $limit = 4): array
    {
        $sql = '
            SELECT r.id, r.version, r.release_date, l.name AS launcher_name, l.slug AS launcher_slug
            FROM launcher_releases r
            JOIN launchers l ON l.id = r.launcher_id
            WHERE l.published = 1
            ORDER BY r.release_date DESC, r.id DESC
            LIMIT ?
        ';

        return $this->db->query($sql, [$limit])->getResultArray();
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function getForLauncher(int $launcherId): array
    {
        return $this->where('launcher_id', $launcherId)
            ->orderBy('release_date', 'DESC')
            ->orderBy('id', 'DESC')
            ->findAll();
    }
}
