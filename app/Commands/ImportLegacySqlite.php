<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use SQLite3;
use Throwable;

class ImportLegacySqlite extends BaseCommand
{
    protected $group       = 'HF VI';
    protected $name        = 'hfvi:import-sqlite';
    protected $description = 'Safely imports existing records from a legacy Node.js storage/vi.sqlite database without modifying the source file.';
    protected $usage       = 'hfvi:import-sqlite [source_sqlite_path]';
    protected $arguments   = [
        'source_sqlite_path' => 'Path to the source vi.sqlite file (defaults to ../storage/vi.sqlite).',
    ];

    public function run(array $params)
    {
        $sourcePath = $params[0] ?? realpath(ROOTPATH . '../storage/vi.sqlite');
        if (! is_string($sourcePath) || $sourcePath === '' || ! is_file($sourcePath)) {
            CLI::error('Source SQLite database not found. Pass a valid path: php spark hfvi:import-sqlite /path/to/vi.sqlite');
            return;
        }

        $db = \Config\Database::connect();
        $db->query('PRAGMA foreign_keys = OFF;');

        $source = new SQLite3($sourcePath, SQLITE3_OPEN_READONLY);
        $tables = [
            'settings',
            'contact_messages',
            'launchers',
            'launcher_releases',
            'launcher_release_assets',
            'launcher_tutorials',
            'launcher_videos',
            'launcher_comments',
            'launcher_comment_likes',
            'launcher_comment_reports',
        ];

        $db->transBegin();
        try {
            foreach ($tables as $table) {
                $exists = $source->querySingle("SELECT name FROM sqlite_master WHERE type='table' AND name='{$table}'");
                if (! $exists) {
                    CLI::write("Skipping missing source table: {$table}", 'yellow');
                    continue;
                }

                $result = $source->query("SELECT * FROM {$table}");
                $count  = 0;
                while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
                    $columns      = array_keys($row);
                    $colSql       = implode(', ', array_map(static fn (string $c): string => '"' . $c . '"', $columns));
                    $placeholders = implode(', ', array_fill(0, count($columns), '?'));
                    $db->query(
                        "INSERT OR REPLACE INTO {$table} ({$colSql}) VALUES ({$placeholders})",
                        array_values($row)
                    );
                    $count++;
                }
                CLI::write("Imported {$count} rows into {$table}.", 'green');
            }

            $db->transCommit();
            $db->query('PRAGMA foreign_keys = ON;');
            $source->close();
            CLI::write('Legacy SQLite data import completed successfully.', 'green');
        } catch (Throwable $e) {
            $db->transRollback();
            $db->query('PRAGMA foreign_keys = ON;');
            $source->close();
            CLI::error('Import failed: ' . $e->getMessage());
        }
    }
}
