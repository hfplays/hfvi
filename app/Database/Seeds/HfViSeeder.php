<?php

namespace App\Database\Seeds;

use App\Libraries\AdSettingsService;
use CodeIgniter\Database\Seeder;

class HfViSeeder extends Seeder
{
    public function run(): void
    {
        $adService = new AdSettingsService();
        $adService->ensureAdSettings($this->db);

        $marker = 'seed_launcher_catalog_revictory_v1';
        $exists = $this->db->query('SELECT 1 FROM settings WHERE key = ?', [$marker])->getRowArray();
        if (is_array($exists)) {
            return;
        }

        $this->db->transBegin();
        try {
            $this->db->query(
                'INSERT OR IGNORE INTO launchers (name, slug, short_description, description, status, published) VALUES (?, ?, ?, ?, ?, 1)',
                [
                    'ReVIctory',
                    'revictory',
                    'Launcher project information and verified documentation will be published here.',
                    'HF VI is preparing verified information for this launcher. Version details, requirements, features, releases, and downloads will appear here only after they have been confirmed.',
                    'Information pending',
                ]
            );
            $this->db->query('INSERT OR IGNORE INTO settings (key, value) VALUES (?, ?)', [$marker, '1']);
            $this->db->transCommit();
        } catch (\Throwable $e) {
            $this->db->transRollback();
            throw $e;
        }
    }
}
