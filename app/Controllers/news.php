<?php

namespace App\Controllers;

use App\Models\NewsModel;
use App\Models\HeroModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class News extends BaseController
{
    public function index()
    {
        $news      = new NewsModel();
        $heroModel = new HeroModel();

        $data['hero'] = $heroModel->getHero();

        $data['newses'] = $news
            ->where('status', 'published')
            ->findAll();

        $data['recent_news'] = $news
            ->where('status', 'published')
            ->orderBy('created_at', 'DESC')
            ->limit(10)
            ->findAll();

        return view('news', $data);
    }

    // ✅ METHOD BARU — halaman All News dengan pagination
    public function allNews()
    {
        $news    = new NewsModel();
        $perPage = 6;

        $data['newses'] = $news
            ->where('status', 'published')
            ->orderBy('created_at', 'DESC')
            ->paginate($perPage, 'news_pagination');

        $data['pager']        = $news->pager;
        $data['current_page'] = $this->request->getVar('page_news_pagination') ?? 1;
        $data['total_rows']   = $news->where('status', 'published')->countAllResults();
        $data['per_page']     = $perPage;
        $data['total_pages']  = ceil($data['total_rows'] / $perPage);

        return view('all_news', $data);
    }

    public function viewNews($slug)
    {
        $news        = new NewsModel();
        $data['news'] = $news->where([
            'slug'   => $slug,
            'status' => 'published'
        ])->first();

        if (!$data['news']) {
            throw PageNotFoundException::forPageNotFound();
        }

        return view('news_detail', $data);
    }
}