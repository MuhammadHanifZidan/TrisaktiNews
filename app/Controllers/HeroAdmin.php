<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\HeroModel;

class HeroAdmin extends BaseController
{
    protected HeroModel $heroModel;

    public function __construct()
    {
        $this->heroModel = new HeroModel();
    }

    

    // -------------------------------------------------------
    // GET  admin/hero/edit
    // -------------------------------------------------------
    public function edit(): string
{
    $data = [
        'pageTitle' => 'Hero Section',
        'hero' => $this->heroModel->getHero(),
    ];

    return view('admin_edit_hero', $data);
}

    // -------------------------------------------------------
    // POST admin/hero/edit
    // -------------------------------------------------------
    public function update(): \CodeIgniter\HTTP\RedirectResponse
    {
        // Validasi input
        if (!$this->validate([
            'title'       => 'required|max_length[255]',
            'subtitle'    => 'required|max_length[255]',
            'description' => 'required',
            'button_text' => 'required|max_length[100]',
            'button_url'  => 'required|max_length[255]',
        ])) {
            return redirect()
                ->to(base_url('admin/hero/edit'))
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $updateData = [
            'title'       => $this->request->getPost('title'),
            'subtitle'    => $this->request->getPost('subtitle'),
            'description' => $this->request->getPost('description'),
            'button_text' => $this->request->getPost('button_text'),
            'button_url'  => $this->request->getPost('button_url'),
        ];

        // Upload video (opsional — hanya diproses kalau ada file baru)
        $videoFile = $this->request->getFile('video');
        if ($videoFile && $videoFile->isValid() && !$videoFile->hasMoved()) {
            $newName = $videoFile->getRandomName();
            $videoFile->move(FCPATH . 'assets/images/', $newName);
            $updateData['video_path'] = 'assets/images/' . $newName;
        }

        $this->heroModel->updateHero($updateData);

        return redirect()
            ->to(base_url('admin/hero/edit'))
            ->with('success', 'Hero section berhasil diperbarui!');
    }
}