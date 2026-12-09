<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateLauncherTables extends Migration
{
    public function up(): void
    {
        $this->db->query('PRAGMA foreign_keys = ON;');

        $this->db->query("
            CREATE TABLE IF NOT EXISTS launchers (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                name TEXT NOT NULL,
                slug TEXT NOT NULL UNIQUE,
                logo_url TEXT NOT NULL DEFAULT '',
                short_description TEXT NOT NULL DEFAULT '',
                description TEXT NOT NULL DEFAULT '',
                version TEXT,
                status TEXT NOT NULL DEFAULT 'Information pending',
                badge_color TEXT NOT NULL DEFAULT 'orange',
                features TEXT NOT NULL DEFAULT '',
                requirements TEXT NOT NULL DEFAULT '',
                published INTEGER NOT NULL DEFAULT 0,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
            );
        ");

        $this->db->query("
            CREATE TABLE IF NOT EXISTS launcher_releases (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                launcher_id INTEGER NOT NULL REFERENCES launchers(id) ON DELETE CASCADE,
                version TEXT NOT NULL,
                release_date TEXT,
                changelog TEXT NOT NULL DEFAULT '',
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP
            );
        ");

        $this->db->query('
            CREATE TABLE IF NOT EXISTS launcher_release_assets (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                release_id INTEGER NOT NULL REFERENCES launcher_releases(id) ON DELETE CASCADE,
                file_name TEXT NOT NULL,
                file_size TEXT,
                download_url TEXT,
                mirror_url TEXT
            );
        ');

        $this->db->query("
            CREATE TABLE IF NOT EXISTS launcher_tutorials (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                launcher_id INTEGER NOT NULL REFERENCES launchers(id) ON DELETE CASCADE,
                release_id INTEGER NOT NULL REFERENCES launcher_releases(id) ON DELETE CASCADE,
                title TEXT NOT NULL,
                slug TEXT NOT NULL,
                category TEXT NOT NULL DEFAULT 'Guide',
                summary TEXT NOT NULL DEFAULT '',
                content TEXT NOT NULL DEFAULT '',
                published INTEGER NOT NULL DEFAULT 0,
                updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                UNIQUE (launcher_id, slug)
            );
        ");

        $this->db->query('
            CREATE TABLE IF NOT EXISTS launcher_videos (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                launcher_id INTEGER NOT NULL REFERENCES launchers(id) ON DELETE CASCADE,
                youtube_url TEXT NOT NULL,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP
            );
        ');

        $this->db->query("
            CREATE TABLE IF NOT EXISTS launcher_comments (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                launcher_id INTEGER NOT NULL REFERENCES launchers(id) ON DELETE CASCADE,
                parent_comment_id INTEGER REFERENCES launcher_comments(id) ON DELETE CASCADE,
                name TEXT NOT NULL DEFAULT 'Anonymous',
                comment TEXT NOT NULL,
                ip_hash TEXT NOT NULL,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP
            );
        ");

        $this->db->query('
            CREATE TABLE IF NOT EXISTS launcher_comment_likes (
                comment_id INTEGER NOT NULL REFERENCES launcher_comments(id) ON DELETE CASCADE,
                voter_id TEXT NOT NULL,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                PRIMARY KEY (comment_id, voter_id)
            );
        ');

        $this->db->query("
            CREATE TABLE IF NOT EXISTS launcher_comment_reports (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                comment_id INTEGER NOT NULL REFERENCES launcher_comments(id) ON DELETE CASCADE,
                ip_hash TEXT NOT NULL,
                reason TEXT NOT NULL DEFAULT '',
                status TEXT NOT NULL DEFAULT 'pending',
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                UNIQUE (comment_id, ip_hash)
            );
        ");

        // Performance indexes matching original schema.sql
        $this->db->query('CREATE INDEX IF NOT EXISTS idx_launchers_published ON launchers(published, updated_at DESC);');
        $this->db->query('CREATE INDEX IF NOT EXISTS idx_launcher_releases_launcher ON launcher_releases(launcher_id, release_date DESC);');
        $this->db->query('CREATE INDEX IF NOT EXISTS idx_launcher_tutorials_launcher ON launcher_tutorials(launcher_id, published, updated_at DESC);');
        $this->db->query('CREATE INDEX IF NOT EXISTS idx_launcher_tutorials_release ON launcher_tutorials(release_id, published, updated_at DESC);');
        $this->db->query('CREATE INDEX IF NOT EXISTS idx_launcher_comments_launcher_created ON launcher_comments(launcher_id, created_at DESC);');
        $this->db->query('CREATE INDEX IF NOT EXISTS idx_launcher_comments_parent ON launcher_comments(parent_comment_id);');
        $this->db->query('CREATE INDEX IF NOT EXISTS idx_launcher_comment_reports_status ON launcher_comment_reports(status, created_at DESC);');
    }

    public function down(): void
    {
        $this->db->query('DROP TABLE IF EXISTS launcher_comment_reports;');
        $this->db->query('DROP TABLE IF EXISTS launcher_comment_likes;');
        $this->db->query('DROP TABLE IF EXISTS launcher_comments;');
        $this->db->query('DROP TABLE IF EXISTS launcher_videos;');
        $this->db->query('DROP TABLE IF EXISTS launcher_tutorials;');
        $this->db->query('DROP TABLE IF EXISTS launcher_release_assets;');
        $this->db->query('DROP TABLE IF EXISTS launcher_releases;');
        $this->db->query('DROP TABLE IF EXISTS launchers;');
    }
}
