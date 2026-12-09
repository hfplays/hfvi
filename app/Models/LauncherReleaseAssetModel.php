<?php

namespace App\Models;

use CodeIgniter\Model;

class LauncherReleaseAssetModel extends Model
{
    protected $table         = 'launcher_release_assets';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;

    protected $allowedFields = [
        'release_id',
        'file_name',
        'file_size',
        'download_url',
        'mirror_url',
    ];

    /**
     * @return list<array<string, mixed>>
     */
    public function getForRelease(int $releaseId): array
    {
        return $this->where('release_id', $releaseId)
            ->orderBy('id', 'ASC')
            ->findAll();
    }
}
