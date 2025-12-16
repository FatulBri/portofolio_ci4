<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ContactFormModel;
use App\Models\ActivityLogModel;

class ContactAdminController extends BaseController
{
    protected $contactFormModel;
    protected $activityLogModel;

    public function __construct()
    {
        $this->contactFormModel = new ContactFormModel();
        $this->activityLogModel = new ActivityLogModel();
    }

    private function logActivity($action, $description)
    {
        $session = session();
        $this->activityLogModel->insert([
            'admin_id' => $session->get('admin_id'),
            'action' => $action,
            'module' => 'Contact',
            'description' => $description,
            'ip_address' => $this->request->getIPAddress(),
            'user_agent' => $this->request->getUserAgent()->getAgentString(),
            'created_at' => date('Y-m-d H:i:s'),
        ]);
    }

    public function index()
    {
        $search = $this->request->getGet('search');
        $filterStatus = $this->request->getGet('filter_status');
        $sortBy = $this->request->getGet('sort_by') ?? 'created_at';
        $sortOrder = $this->request->getGet('sort_order') ?? 'DESC';

        $builder = $this->contactFormModel->builder();

        if (!empty($search)) {
            $builder->groupStart()
                ->like('nama_pengirim', $search)
                ->orLike('email', $search)
                ->orLike('subjek', $search)
                ->groupEnd();
        }

        if (!empty($filterStatus)) {
            $builder->where('status', $filterStatus);
        }

        $allowedSort = ['nama_pengirim', 'email', 'status', 'created_at'];
        if (in_array($sortBy, $allowedSort)) {
            $builder->orderBy($sortBy, $sortOrder);
        } else {
            $builder->orderBy('created_at', 'DESC');
        }

        $total = $builder->countAllResults(false);

        $page = (int) ($this->request->getGet('page') ?? 1);
        $perPage = 10;
        $offset = ($page - 1) * $perPage;

        $builder = $this->contactFormModel->builder();
        if (!empty($search)) {
            $builder->groupStart()
                ->like('nama_pengirim', $search)
                ->orLike('email', $search)
                ->orLike('subjek', $search)
                ->groupEnd();
        }
        if (!empty($filterStatus)) {
            $builder->where('status', $filterStatus);
        }
        if (in_array($sortBy, $allowedSort)) {
            $builder->orderBy($sortBy, $sortOrder);
        } else {
            $builder->orderBy('created_at', 'DESC');
        }
        $contacts = $builder->get($perPage, $offset)->getResultArray();

        $pager = \Config\Services::pager();
        $pager->store('default', $page, $perPage, $total);

        $data = [
            'title' => 'Admin - Contact Form',
            'contacts' => $contacts,
            'pager' => $pager,
            'search' => $search,
            'filterStatus' => $filterStatus,
            'sortBy' => $sortBy,
            'sortOrder' => $sortOrder,
        ];

        return view('admin/contact/index', $data);
    }

    public function detail($id)
    {
        $contact = $this->contactFormModel->find($id);

        if (!$contact) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        // Mark as read
        if ($contact['status'] === 'Unread') {
            $this->contactFormModel->update($id, ['status' => 'Read']);
            $contact['status'] = 'Read';
        }

        $data = [
            'title' => 'Detail Pesan',
            'contact' => $contact,
        ];

        return view('admin/contact/detail', $data);
    }

    public function updateStatus($id)
    {
        $contact = $this->contactFormModel->find($id);

        if (!$contact) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $status = $this->request->getPost('status');
        $this->contactFormModel->update($id, ['status' => $status]);
        $this->logActivity('UPDATE', 'Mengupdate status pesan ID: ' . $id);

        return redirect()->to(site_url('admin/contact'))->with('success', 'Status berhasil diupdate');
    }

    public function delete($id)
    {
        $contact = $this->contactFormModel->find($id);

        if (!$contact) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $this->contactFormModel->delete($id);
        $this->logActivity('DELETE', 'Menghapus pesan dari: ' . $contact['nama_pengirim']);

        return redirect()->to(site_url('admin/contact'))->with('success', 'Data berhasil dihapus');
    }
}
