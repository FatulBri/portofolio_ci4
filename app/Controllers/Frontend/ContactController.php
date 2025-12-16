<?php

namespace App\Controllers\Frontend;

use App\Controllers\BaseController;
use App\Models\ContactFormModel;

class ContactController extends BaseController
{
    protected $contactFormModel;

    public function __construct()
    {
        $this->contactFormModel = new ContactFormModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Hubungi Saya',
        ];

        return view('frontend/contact/index', $data);
    }

    public function store()
    {
        $validation = \Config\Services::validation();
        $validation->setRules([
            'nama_pengirim' => 'required|min_length[3]|max_length[255]',
            'email' => 'required|valid_email|max_length[255]',
            'subjek' => 'required|min_length[5]|max_length[255]',
            'pesan' => 'required|min_length[10]',
        ]);

        if (!$validation->run($this->request->getPost())) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $data = [
            'nama_pengirim' => $this->request->getPost('nama_pengirim'),
            'email' => $this->request->getPost('email'),
            'subjek' => $this->request->getPost('subjek'),
            'pesan' => $this->request->getPost('pesan'),
            'status' => 'Unread',
        ];

        $this->contactFormModel->insert($data);

        return redirect()->to(base_url('contact'))->with('success', 'Pesan berhasil dikirim! Terima kasih telah menghubungi saya.');
    }
}
