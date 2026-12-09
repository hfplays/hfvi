<?php

namespace App\Models;

use CodeIgniter\Model;

class SettingModel extends Model
{
    protected $table            = 'settings';
    protected $primaryKey       = 'key';
    protected $useAutoIncrement = false;
    protected $returnType       = 'array';
    protected $useTimestamps    = false;

    protected $allowedFields = [
        'key',
        'value',
    ];

    public function getValue(string $key, ?string $default = null): ?string
    {
        $row = $this->find($key);

        return is_array($row) ? (string) ($row['value'] ?? '') : $default;
    }

    public function setValue(string $key, ?string $value): void
    {
        $this->db->query('INSERT OR REPLACE INTO settings (key, value) VALUES (?, ?)', [$key, $value]);
    }
}
