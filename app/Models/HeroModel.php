<?php

namespace App\Models;

use CodeIgniter\Model;

class HeroModel extends Model
{
    protected $table      = 'hero_section';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'title',
        'subtitle',
        'description',
        'button_text',
        'button_url',
        'video_path',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /**
     * Ambil satu-satunya baris hero (row id=1).
     * Kalau belum ada, insert default dulu.
     */
    public function getHero(): array
{
    $hero = $this->where('id', 1)->first();

    if (!$hero) {
        $this->insert([
            'title'       => 'Welcome to Portal Berita',
            'subtitle'    => 'Hello Students',
            'description' => 'Ini versi web berita lu pake CI4.',
            'button_text' => 'Lihat Berita',
            'button_url'  => '/news',
            'video_path'  => 'assets/images/course-video.mp4',
        ]);
        $hero = $this->where('id', 1)->first();
    }

    return $hero;
}

    /**
     * Update baris hero (selalu id=1).
     */
    public function updateHero(array $data): bool
    {
        // Pastikan row id=1 ada dulu
        $this->getHero();

        return $this->update(1, $data);
    }
}