<?php

namespace App\Controllers;

use App\Models\AdminModel;

class AuthController extends BaseController
{
    protected $adminModel;
    protected $session;

    public function __construct()
    {
        $this->adminModel = new AdminModel();
        $this->session = \Config\Services::session();
    }

    public function login()
    {
        // Jika sudah login, redirect ke admin
        if ($this->session->get('admin_logged_in')) {
            return redirect()->to(site_url('admin/aktivitas'));
        }

        $data = [
            'title' => 'Login Admin',
        ];

        return view('auth/login', $data);
    }

    public function processLogin()
    {
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        $rules = [
            'username' => 'required|min_length[3]',
            'password' => 'required|min_length[3]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Username dan password harus diisi');
        }

        $admin = $this->adminModel->verifyLogin($username, $password);

        if ($admin) {
            // Set session
            $sessionData = [
                'admin_id' => $admin['id'],
                'admin_username' => $admin['username'],
                'admin_nama' => $admin['nama'],
                'admin_logged_in' => true,
            ];

            $this->session->set($sessionData);

            return redirect()->to(site_url('admin/aktivitas'))->with('success', 'Login berhasil!');
        } else {
            return redirect()->back()->withInput()->with('error', 'Username atau password salah');
        }
    }

    public function logout()
    {
        $this->session->destroy();
        return redirect()->to(site_url('auth/login'))->with('success', 'Logout berhasil!');
    }
}
