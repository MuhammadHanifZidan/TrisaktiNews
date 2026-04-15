<?php

namespace App\Controllers;
use App\Models\AboutSectionModel;

class AdminAbout extends BaseController
{
    protected AboutSectionModel $aboutModel;

    public function __construct()
    {
        $this->aboutModel = new AboutSectionModel();
    }

    // ----------------------------------------------------------------
    // GET  /admin/about/edit
    // ----------------------------------------------------------------
    public function edit(): string
    {
        $about = $this->aboutModel->getAbout();

        return view('admin_edit_about', [
            'about' => $about,
        ]);
    }

    // ----------------------------------------------------------------
    // POST /admin/about/update
    // ----------------------------------------------------------------
    public function update(): \CodeIgniter\HTTP\RedirectResponse
    {
        $rules = [
            'title'    => 'required|max_length[255]',
            'subtitle' => 'required|max_length[255]',
            'content'  => 'required',
        ];

        if (! $this->validate($rules)) {
            return redirect()
                ->to(base_url('admin/about/edit'))
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $data = [
            'title'    => $this->request->getPost('title'),
            'subtitle' => $this->request->getPost('subtitle'),
            'content'  => $this->request->getPost('content'),
        ];

        $this->aboutModel->saveAbout($data);

        return redirect()
            ->to(base_url('admin/about/edit'))
            ->with('success', 'Konten halaman About berhasil diperbarui.');
    }
}