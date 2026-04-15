<?php

namespace App\Controllers;

use App\Models\ContactModel;

class AdminContact extends BaseController
{
    protected ContactModel $contactModel;

    public function __construct()
    {
        $this->contactModel = new ContactModel();
    }

    // ----------------------------------------------------------------
    // GET /admin/contact
    // ----------------------------------------------------------------
    public function index(): string
    {
        $contacts = $this->contactModel->orderBy('id', 'DESC')->findAll();

        return view('admin_list_contact', [
            'contacts' => $contacts,
        ]);
    }
}