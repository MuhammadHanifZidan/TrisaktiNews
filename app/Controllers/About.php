<?php

namespace App\Controllers;

use App\Models\AboutSectionModel;

class About extends BaseController
{
    protected AboutSectionModel $aboutModel;

    public function __construct()
    {
        $this->aboutModel = new AboutSectionModel();
    }

    // ----------------------------------------------------------------
    // GET /about
    // ----------------------------------------------------------------
    public function index(): string
    {
        $about = $this->aboutModel->getAbout();
        return view('about', [
            'about' => $about,
        ]);
    }
}