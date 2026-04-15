<?php
namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function login()
    {
        return view('auth/login');
    }

    public function register()
    {
        return view('auth/register');
    }

    public function processLogin()
    {
        $session = session();
        $model = new UserModel();

        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $user = $model->where('email', $email)->first();

        if ($user && password_verify($password, $user['password'])) {
            $session->set([
                'user_id'    => $user['id'],
                'name'       => $user['name'],
                'role'       => $user['role'],   // simpan role ke session
                'logged_in'  => true
            ]);

            // Redirect berdasarkan role
            if ($user['role'] === 'admin') {
                return redirect()->to('/admin');
            }

            return redirect()->to('/news');
        }

        return redirect()->back()->with('error', 'Login gagal');
    }

    public function processRegister()
    {
        $model = new UserModel();

        $data = [
            'name'     => $this->request->getPost('name'),
            'email'    => $this->request->getPost('email'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'     => 'user'  // default selalu 'user' saat register
        ];

        $model->save($data);

        return redirect()->to('/login');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }

    public function profile()
    {
        return view('auth/profile');
    }
    // Tambahkan di Auth.php

private function isAdmin()
{
    return session()->get('logged_in') && session()->get('role') === 'admin';
}

public function adminDashboard()
{
    if (!$this->isAdmin()) {
        return redirect()->to('/login')->with('error', 'Akses ditolak');
    }
    return view('admin/admin_dashboard');
}

public function adminCreateNews()
{
    if (!$this->isAdmin()) {
        return redirect()->to('/login')->with('error', 'Akses ditolak');
    }
    return view('admin/admin_create_news');
}

public function adminEditNews()
{
    if (!$this->isAdmin()) {
        return redirect()->to('/login')->with('error', 'Akses ditolak');
    }
    return view('admin/admin_edit_news');
}

public function adminListNews()
{
    if (!$this->isAdmin()) {
        return redirect()->to('/login')->with('error', 'Akses ditolak');
    }
    return view('admin/admin_list_news');
}

public function adminEditAbout()
{
    if (!$this->isAdmin()) {
        return redirect()->to('/login')->with('error', 'Akses ditolak');
    }
    return view('admin/admin_edit_about');
}

public function adminEditHero()
{
    if (!$this->isAdmin()) {
        return redirect()->to('/login')->with('error', 'Akses ditolak');
    }
    return view('admin/admin_edit_hero');
}

public function adminListContact()
{
    if (!$this->isAdmin()) {
        return redirect()->to('/login')->with('error', 'Akses ditolak');
    }
    return view('admin/admin_list_contact');
}
}