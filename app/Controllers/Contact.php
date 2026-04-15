<?php

namespace App\Controllers;

use App\Models\ContactModel;

class Contact extends BaseController
{
    public function save()
    {
        $model = new ContactModel();

        $data = [
            'name'    => $this->request->getPost('name'),
            'email'   => $this->request->getPost('email'),
            'subject' => $this->request->getPost('subject'),
            'message' => $this->request->getPost('message'),
        ];

        // Validasi (jangan di-skip)
        if (!$this->validate([
            'name'    => 'required|min_length[3]',
            'email'   => 'required|valid_email',
            'subject' => 'required|min_length[3]',
            'message' => 'required|min_length[10]',
        ])) {
            return redirect()->back()->withInput()->with('error', 'Input tidak valid');
        }

        $model->insert($data);

        return redirect()->to('/news')->with('success', 'Pesan berhasil dikirim');
    }
}