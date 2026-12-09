<?php

namespace App\Models;

use CodeIgniter\Model;

class LauncherVideoModel extends Model
{
    protected $table         = 'launcher_videos';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;

    protected $allowedFields = [
        'launcher_id',
        'youtube_url',
        'created_at',
    ];

    /**
     * @return list<array<string, mixed>>
     */
    public function getForLauncher(int $launcherId): array
    {
        return $this->where('launcher_id', $launcherId)
            ->orderBy('id', 'DESC')
            ->findAll();
    }
}
