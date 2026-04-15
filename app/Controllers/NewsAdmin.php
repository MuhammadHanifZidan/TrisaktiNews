<?php

namespace App\Controllers;

use App\Models\NewsModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class NewsAdmin extends BaseController
{
    private function checkAdmin()
    {
        if (!session()->get('logged_in') || session()->get('role') !== 'admin') {
            return redirect()->to('/login')->with('error', 'Akses ditolak');
        }
        return null;
    }

    public function dashboard()
    {
        if ($redirect = $this->checkAdmin()) return $redirect;

        $news = new NewsModel();

        $data = [
            'pageTitle'      => 'Dashboard',
            'totalNews'      => $news->countAll(),
            'totalPublished' => $news->where('status', 'published')->countAllResults(),
            'totalDraft'     => $news->where('status', 'draft')->countAllResults(),
            'recentNews'     => $news->orderBy('created_at', 'DESC')->limit(5)->find(),
        ];

        return view('admin_dashboard', $data);
    }

    public function index()
    {
        if ($redirect = $this->checkAdmin()) return $redirect;

        $news = new NewsModel();
        $data = [
            'pageTitle' => 'Semua Berita',
            'newses'    => $news->findAll()
        ];
        return view('admin_list_news', $data);
    }

    public function preview($id)
    {
        if ($redirect = $this->checkAdmin()) return $redirect;

        $news = new NewsModel();
        $data = [
            'pageTitle' => 'Detail Berita',
            'news'      => $news->find($id)
        ];

        if (!$data['news']) {
            throw PageNotFoundException::forPageNotFound();
        }

        return view('news_detail', $data);
    }

    public function create()
    {
        if ($redirect = $this->checkAdmin()) return $redirect;

        $validation = \Config\Services::validation();
        $validation->setRules([
            'title' => 'required'
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return view('admin_create_news', [
                'pageTitle' => 'Tambah Berita'
            ]);
        }

        $file      = $this->request->getFile('image');
        $imageName = null;

        if ($file && $file->isValid() && !$file->hasMoved()) {
            $imageName = $file->getRandomName();
            $file->move('uploads/', $imageName);
        }

        $title = $this->request->getPost('title');
        $news  = new NewsModel();

        $result = $news->insert([
            'title'   => $title,
            'content' => $this->request->getPost('content'),
            'status'  => $this->request->getPost('status') ?? 'draft',
            'slug'    => url_title($title, '-', true) . '-' . time(),
            'image'   => $imageName,
        ]);

        if (!$result) {
            dd($news->errors());
        }

        return redirect()->to('/admin/news');
    }

    public function edit($id)
    {
        if ($redirect = $this->checkAdmin()) return $redirect;

        $news        = new NewsModel();
        $data = [
            'pageTitle' => 'Edit Berita',
            'news'      => $news->find($id)
        ];

        if (!$data['news']) {
            throw PageNotFoundException::forPageNotFound();
        }

        $validation = \Config\Services::validation();
        $validation->setRules([
            'title' => 'required',
            'image' => 'is_image[image]|max_size[image,2048]',
        ]);

        if ($validation->withRequest($this->request)->run()) {

            $file      = $this->request->getFile('image');
            $imageName = $data['news']['image'];

            if ($file && $file->isValid() && !$file->hasMoved()) {
                if (!empty($data['news']['image']) && file_exists('uploads/' . $data['news']['image'])) {
                    unlink('uploads/' . $data['news']['image']);
                }

                $imageName = $file->getRandomName();
                $file->move('uploads/', $imageName);
            }

            $news->update($id, [
                'title'   => $this->request->getPost('title'),
                'content' => $this->request->getPost('content'),
                'status'  => $this->request->getPost('status') ?? 'draft',
                'image'   => $imageName,
            ]);

            return redirect()->to('/admin/news');
        }

        return view('admin_edit_news', $data);
    }

    public function delete($id)
    {
        if ($redirect = $this->checkAdmin()) return $redirect;

        $news = new NewsModel();
        $data = $news->find($id);

        if ($data && !empty($data['image']) && file_exists('uploads/' . $data['image'])) {
            unlink('uploads/' . $data['image']);
        }

        $news->delete($id);

        return redirect()->to('/admin/news');
    }
}