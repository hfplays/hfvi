<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateCoreTables extends Migration
{
    public function up(): void
    {
        $this->db->query('PRAGMA foreign_keys = ON;');

        $this->db->query('
            CREATE TABLE IF NOT EXISTS settings (
                key TEXT PRIMARY KEY,
                value TEXT
            );
        ');

        $this->db->query('
            CREATE TABLE IF NOT EXISTS contact_messages (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                name TEXT NOT NULL,
                email TEXT NOT NULL,
                subject TEXT NOT NULL,
                message TEXT NOT NULL,
                ip_address TEXT,
                is_read INTEGER DEFAULT 0,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP
            );
        ');

        $this->db->query('CREATE INDEX IF NOT EXISTS idx_contact_created ON contact_messages(created_at);');
    }

    public function down(): void
    {
        $this->db->query('DROP TABLE IF EXISTS contact_messages;');
        $this->db->query('DROP TABLE IF EXISTS settings;');
    }
}
