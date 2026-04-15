<?php

namespace App\Models;

use CodeIgniter\Model;

class AboutSectionModel extends Model
{
    protected $table            = 'about_section';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';

    protected $allowedFields = [
        'title',
        'subtitle',
        'content',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // ----------------------------------------------------------------
    // Helpers
    // ----------------------------------------------------------------

    /**
     * Selalu ambil row pertama (id = 1).
     * Kalau belum ada, return array kosong.
     */
    public function getAbout(): array
    {
        $row = $this->find(1);
        return $row ?? [];
    }

    /**
     * Update row id = 1.
     * Kalau belum ada, insert dulu (upsert sederhana).
     */
    public function saveAbout(array $data): bool
    {
        if ($this->find(1)) {
            return $this->update(1, $data);
        }

        $data['id'] = 1;
        return (bool) $this->insert($data);
    }
}