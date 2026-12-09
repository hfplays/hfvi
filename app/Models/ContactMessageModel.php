<?php

namespace App\Models;

use CodeIgniter\Model;

class ContactMessageModel extends Model
{
    protected $table         = 'contact_messages';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;

    protected $allowedFields = [
        'name',
        'email',
        'subject',
        'message',
        'ip_address',
        'is_read',
        'created_at',
    ];

    public function toggleRead(int $id): void
    {
        $this->db->query(
            'UPDATE contact_messages SET is_read = CASE WHEN is_read = 1 THEN 0 ELSE 1 END WHERE id = ?',
            [$id]
        );
    }
}
