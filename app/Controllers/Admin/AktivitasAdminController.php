<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AktivitasHarianModel;

class AktivitasAdminController extends BaseController
{
    protected $aktivitasModel;

    public function __construct()
    {
        $this->aktivitasModel = new AktivitasHarianModel();
    }

    public function index()
    {
        $search = $this->request->getGet('search');
        $filterTanggal = $this->request->getGet('filter_tanggal');
        $sortBy = $this->request->getGet('sort_by') ?? 'tanggal';
        $sortOrder = $this->request->getGet('sort_order') ?? 'DESC';

        $builder = $this->aktivitasModel->builder();

        // Search
        if (!empty($search)) {
            $builder->like('nama_aktivitas', $search);
        }

        // Filter tanggal
        if (!empty($filterTanggal)) {
            $builder->where('tanggal', $filterTanggal);
        }

        // Sorting
        $allowedSort = ['tanggal', 'nama_aktivitas'];
        if (in_array($sortBy, $allowedSort)) {
            $builder->orderBy($sortBy, $sortOrder);
        } else {
            $builder->orderBy('tanggal', 'DESC');
        }

        // Get total count
        $total = $builder->countAllResults(false);

        // Get data with pagination
        $page = (int) ($this->request->getGet('page') ?? 1);
        $perPage = 10;
        $offset = ($page - 1) * $perPage;

        // Rebuild query for data
        $builder = $this->aktivitasModel->builder();
        if (!empty($search)) {
            $builder->like('nama_aktivitas', $search);
        }
        if (!empty($filterTanggal)) {
            $builder->where('tanggal', $filterTanggal);
        }
        if (in_array($sortBy, $allowedSort)) {
            $builder->orderBy($sortBy, $sortOrder);
        } else {
            $builder->orderBy('tanggal', 'DESC');
        }
        $aktivitas = $builder->get($perPage, $offset)->getResultArray();

        // Create pager manually
        $pager = \Config\Services::pager();
        $pager->store('default', $page, $perPage, $total);

        $data = [
            'title' => 'Admin - Aktivitas Harian',
            'aktivitas' => $aktivitas,
            'pager' => $pager,
            'search' => $search,
            'filterTanggal' => $filterTanggal,
            'sortBy' => $sortBy,
            'sortOrder' => $sortOrder,
        ];

        return view('admin/aktivitas/index', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Tambah Aktivitas Harian',
            'validation' => \Config\Services::validation(),
        ];

        return view('admin/aktivitas/create', $data);
    }

    public function store()
    {
        $rules = [
            'tanggal' => 'required',
            'jam' => 'required',
            'nama_aktivitas' => 'required|min_length[3]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $file = $this->request->getFile('media');
        $mediaName = null;

        if ($file && $file->isValid() && !$file->hasMoved()) {
            // Generate unique filename untuk avoid conflict
            $originalName = $file->getName();
            $extension = $file->getClientExtension();
            $mediaName = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', pathinfo($originalName, PATHINFO_FILENAME)) . '.' . $extension;
            $file->move(WRITEPATH . 'uploads/aktivitas', $mediaName);
        }

        $data = [
            'tanggal' => $this->request->getPost('tanggal'),
            'jam' => $this->request->getPost('jam'),
            'nama_aktivitas' => $this->request->getPost('nama_aktivitas'),
            'media' => $mediaName,
        ];

        $this->aktivitasModel->insert($data);

        return redirect()->to(site_url('admin/aktivitas'))->with('success', 'Data berhasil ditambahkan');
    }

    public function edit($id)
    {
        $aktivitas = $this->aktivitasModel->find($id);

        if (!$aktivitas) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $data = [
            'title' => 'Edit Aktivitas Harian',
            'aktivitas' => $aktivitas,
            'validation' => \Config\Services::validation(),
        ];

        return view('admin/aktivitas/edit', $data);
    }

    public function update($id)
    {
        $aktivitas = $this->aktivitasModel->find($id);

        if (!$aktivitas) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $rules = [
            'tanggal' => 'required',
            'jam' => 'required',
            'nama_aktivitas' => 'required|min_length[3]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $file = $this->request->getFile('media');
        $mediaName = $aktivitas['media'];

        if ($file && $file->isValid() && !$file->hasMoved()) {
            if ($mediaName && file_exists(WRITEPATH . 'uploads/aktivitas/' . $mediaName)) {
                unlink(WRITEPATH . 'uploads/aktivitas/' . $mediaName);
            }
            // Generate unique filename untuk avoid conflict
            $originalName = $file->getName();
            $extension = $file->getClientExtension();
            $mediaName = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', pathinfo($originalName, PATHINFO_FILENAME)) . '.' . $extension;
            $file->move(WRITEPATH . 'uploads/aktivitas', $mediaName);
        }

        $data = [
            'tanggal' => $this->request->getPost('tanggal'),
            'jam' => $this->request->getPost('jam'),
            'nama_aktivitas' => $this->request->getPost('nama_aktivitas'),
            'media' => $mediaName,
        ];

        $this->aktivitasModel->update($id, $data);

        return redirect()->to(site_url('admin/aktivitas'))->with('success', 'Data berhasil diupdate');
    }

    public function delete($id)
    {
        $aktivitas = $this->aktivitasModel->find($id);

        if (!$aktivitas) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        if ($aktivitas['media'] && file_exists(WRITEPATH . 'uploads/aktivitas/' . $aktivitas['media'])) {
            unlink(WRITEPATH . 'uploads/aktivitas/' . $aktivitas['media']);
        }

        $this->aktivitasModel->delete($id);

        return redirect()->to(site_url('admin/aktivitas'))->with('success', 'Data berhasil dihapus');
    }
}
