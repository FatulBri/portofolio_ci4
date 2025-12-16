<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\SertifikatModel;
use App\Models\ActivityLogModel;

class SertifikatAdminController extends BaseController
{
    protected $sertifikatModel;
    protected $activityLogModel;

    public function __construct()
    {
        $this->sertifikatModel = new SertifikatModel();
        $this->activityLogModel = new ActivityLogModel();
    }

    private function logActivity($action, $description)
    {
        $session = session();
        $this->activityLogModel->insert([
            'admin_id' => $session->get('admin_id'),
            'action' => $action,
            'module' => 'Sertifikat',
            'description' => $description,
            'ip_address' => $this->request->getIPAddress(),
            'user_agent' => $this->request->getUserAgent()->getAgentString(),
            'created_at' => date('Y-m-d H:i:s'),
        ]);
    }

    public function index()
    {
        $search = $this->request->getGet('search');
        $filterKategori = $this->request->getGet('filter_kategori');
        $sortBy = $this->request->getGet('sort_by') ?? 'tanggal_diterbitkan';
        $sortOrder = $this->request->getGet('sort_order') ?? 'DESC';

        $builder = $this->sertifikatModel->builder();

        if (!empty($search)) {
            $builder->groupStart()
                ->like('nama_sertifikat', $search)
                ->orLike('penerbit', $search)
                ->groupEnd();
        }

        if (!empty($filterKategori)) {
            $builder->where('kategori', $filterKategori);
        }

        $allowedSort = ['nama_sertifikat', 'penerbit', 'tanggal_diterbitkan', 'kategori'];
        if (in_array($sortBy, $allowedSort)) {
            $builder->orderBy($sortBy, $sortOrder);
        } else {
            $builder->orderBy('tanggal_diterbitkan', 'DESC');
        }

        $total = $builder->countAllResults(false);

        $page = (int) ($this->request->getGet('page') ?? 1);
        $perPage = 10;
        $offset = ($page - 1) * $perPage;

        $builder = $this->sertifikatModel->builder();
        if (!empty($search)) {
            $builder->groupStart()
                ->like('nama_sertifikat', $search)
                ->orLike('penerbit', $search)
                ->groupEnd();
        }
        if (!empty($filterKategori)) {
            $builder->where('kategori', $filterKategori);
        }
        if (in_array($sortBy, $allowedSort)) {
            $builder->orderBy($sortBy, $sortOrder);
        } else {
            $builder->orderBy('tanggal_diterbitkan', 'DESC');
        }
        $sertifikat = $builder->get($perPage, $offset)->getResultArray();

        $pager = \Config\Services::pager();
        $pager->store('default', $page, $perPage, $total);

        $kategoriList = $this->sertifikatModel->select('kategori')->distinct()->findAll();

        $data = [
            'title' => 'Admin - Sertifikat',
            'sertifikat' => $sertifikat,
            'pager' => $pager,
            'search' => $search,
            'filterKategori' => $filterKategori,
            'sortBy' => $sortBy,
            'sortOrder' => $sortOrder,
            'kategoriList' => $kategoriList,
        ];

        return view('admin/sertifikat/index', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Tambah Sertifikat',
            'validation' => \Config\Services::validation(),
        ];

        return view('admin/sertifikat/create', $data);
    }

    public function store()
    {
        $rules = [
            'nama_sertifikat' => 'required|min_length[3]',
            'penerbit' => 'required',
            'tanggal_diterbitkan' => 'required',
            'kategori' => 'required',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $file = $this->request->getFile('file_sertifikat');
        $fileName = null;

        if ($file && $file->isValid() && !$file->hasMoved()) {
            $originalName = $file->getName();
            $extension = $file->getClientExtension();
            $fileName = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', pathinfo($originalName, PATHINFO_FILENAME)) . '.' . $extension;
            $file->move(WRITEPATH . 'uploads/sertifikat', $fileName);
        }

        $data = [
            'nama_sertifikat' => $this->request->getPost('nama_sertifikat'),
            'penerbit' => $this->request->getPost('penerbit'),
            'tanggal_diterbitkan' => $this->request->getPost('tanggal_diterbitkan'),
            'tanggal_berlaku' => $this->request->getPost('tanggal_berlaku') ?: null,
            'nomor_sertifikat' => $this->request->getPost('nomor_sertifikat'),
            'file_sertifikat' => $fileName,
            'kategori' => $this->request->getPost('kategori'),
            'link_verifikasi' => $this->request->getPost('link_verifikasi'),
        ];

        $this->sertifikatModel->insert($data);
        $this->logActivity('CREATE', 'Menambah sertifikat: ' . $data['nama_sertifikat']);

        return redirect()->to(site_url('admin/sertifikat'))->with('success', 'Data berhasil ditambahkan');
    }

    public function edit($id)
    {
        $sertifikat = $this->sertifikatModel->find($id);

        if (!$sertifikat) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $data = [
            'title' => 'Edit Sertifikat',
            'sertifikat' => $sertifikat,
            'validation' => \Config\Services::validation(),
        ];

        return view('admin/sertifikat/edit', $data);
    }

    public function update($id)
    {
        $sertifikat = $this->sertifikatModel->find($id);

        if (!$sertifikat) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $rules = [
            'nama_sertifikat' => 'required|min_length[3]',
            'penerbit' => 'required',
            'tanggal_diterbitkan' => 'required',
            'kategori' => 'required',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $file = $this->request->getFile('file_sertifikat');
        $fileName = $sertifikat['file_sertifikat'];

        if ($file && $file->isValid() && !$file->hasMoved()) {
            if ($fileName && file_exists(WRITEPATH . 'uploads/sertifikat/' . $fileName)) {
                unlink(WRITEPATH . 'uploads/sertifikat/' . $fileName);
            }
            $originalName = $file->getName();
            $extension = $file->getClientExtension();
            $fileName = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', pathinfo($originalName, PATHINFO_FILENAME)) . '.' . $extension;
            $file->move(WRITEPATH . 'uploads/sertifikat', $fileName);
        }

        $data = [
            'nama_sertifikat' => $this->request->getPost('nama_sertifikat'),
            'penerbit' => $this->request->getPost('penerbit'),
            'tanggal_diterbitkan' => $this->request->getPost('tanggal_diterbitkan'),
            'tanggal_berlaku' => $this->request->getPost('tanggal_berlaku') ?: null,
            'nomor_sertifikat' => $this->request->getPost('nomor_sertifikat'),
            'file_sertifikat' => $fileName,
            'kategori' => $this->request->getPost('kategori'),
            'link_verifikasi' => $this->request->getPost('link_verifikasi'),
        ];

        $this->sertifikatModel->update($id, $data);
        $this->logActivity('UPDATE', 'Mengupdate sertifikat: ' . $data['nama_sertifikat']);

        return redirect()->to(site_url('admin/sertifikat'))->with('success', 'Data berhasil diupdate');
    }

    public function delete($id)
    {
        $sertifikat = $this->sertifikatModel->find($id);

        if (!$sertifikat) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        if ($sertifikat['file_sertifikat'] && file_exists(WRITEPATH . 'uploads/sertifikat/' . $sertifikat['file_sertifikat'])) {
            unlink(WRITEPATH . 'uploads/sertifikat/' . $sertifikat['file_sertifikat']);
        }

        $this->sertifikatModel->delete($id);
        $this->logActivity('DELETE', 'Menghapus sertifikat: ' . $sertifikat['nama_sertifikat']);

        return redirect()->to(site_url('admin/sertifikat'))->with('success', 'Data berhasil dihapus');
    }
}
