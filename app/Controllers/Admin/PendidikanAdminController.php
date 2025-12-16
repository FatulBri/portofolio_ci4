<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\RiwayatPendidikanModel;

class PendidikanAdminController extends BaseController
{
    protected $pendidikanModel;

    public function __construct()
    {
        $this->pendidikanModel = new RiwayatPendidikanModel();
    }

    public function index()
    {
        $search = $this->request->getGet('search');
        $filterJenjang = $this->request->getGet('filter_jenjang');
        $sortBy = $this->request->getGet('sort_by') ?? 'tahun_masuk';
        $sortOrder = $this->request->getGet('sort_order') ?? 'DESC';

        $builder = $this->pendidikanModel->builder();

        // Search
        if (!empty($search)) {
            $builder->groupStart()
                ->like('nama_sekolah', $search)
                ->orLike('jenjang', $search)
                ->groupEnd();
        }

        // Filter jenjang
        if (!empty($filterJenjang)) {
            $builder->where('jenjang', $filterJenjang);
        }

        // Sorting
        $allowedSort = ['jenjang', 'nama_sekolah', 'tahun_masuk', 'tahun_lulus'];
        if (in_array($sortBy, $allowedSort)) {
            $builder->orderBy($sortBy, $sortOrder);
        } else {
            $builder->orderBy('tahun_masuk', 'DESC');
        }

        // Get total count
        $total = $builder->countAllResults(false);

        // Get data with pagination
        $page = (int) ($this->request->getGet('page') ?? 1);
        $perPage = 10;
        $offset = ($page - 1) * $perPage;

        // Rebuild query for data
        $builder = $this->pendidikanModel->builder();
        if (!empty($search)) {
            $builder->groupStart()
                ->like('nama_sekolah', $search)
                ->orLike('jenjang', $search)
                ->groupEnd();
        }
        if (!empty($filterJenjang)) {
            $builder->where('jenjang', $filterJenjang);
        }
        if (in_array($sortBy, $allowedSort)) {
            $builder->orderBy($sortBy, $sortOrder);
        } else {
            $builder->orderBy('tahun_masuk', 'DESC');
        }
        $pendidikan = $builder->get($perPage, $offset)->getResultArray();

        // Create pager manually
        $pager = \Config\Services::pager();
        $pager->store('default', $page, $perPage, $total);

        $data = [
            'title' => 'Admin - Riwayat Pendidikan',
            'pendidikan' => $pendidikan,
            'pager' => $pager,
            'search' => $search,
            'filterJenjang' => $filterJenjang,
            'sortBy' => $sortBy,
            'sortOrder' => $sortOrder,
        ];

        return view('admin/pendidikan/index', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Tambah Riwayat Pendidikan',
            'validation' => \Config\Services::validation(),
        ];

        return view('admin/pendidikan/create', $data);
    }

    public function store()
    {
        $rules = [
            'jenjang' => 'required',
            'nama_sekolah' => 'required|min_length[3]',
            'tahun_masuk' => 'required|numeric|min_length[4]|max_length[4]',
            'tahun_lulus' => 'required|numeric|min_length[4]|max_length[4]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'jenjang' => $this->request->getPost('jenjang'),
            'nama_sekolah' => $this->request->getPost('nama_sekolah'),
            'tahun_masuk' => $this->request->getPost('tahun_masuk'),
            'tahun_lulus' => $this->request->getPost('tahun_lulus'),
        ];

        $this->pendidikanModel->insert($data);

        return redirect()->to(site_url('admin/pendidikan'))->with('success', 'Data berhasil ditambahkan');
    }

    public function edit($id)
    {
        $pendidikan = $this->pendidikanModel->find($id);

        if (!$pendidikan) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $data = [
            'title' => 'Edit Riwayat Pendidikan',
            'pendidikan' => $pendidikan,
            'validation' => \Config\Services::validation(),
        ];

        return view('admin/pendidikan/edit', $data);
    }

    public function update($id)
    {
        $pendidikan = $this->pendidikanModel->find($id);

        if (!$pendidikan) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $rules = [
            'jenjang' => 'required',
            'nama_sekolah' => 'required|min_length[3]',
            'tahun_masuk' => 'required|numeric|min_length[4]|max_length[4]',
            'tahun_lulus' => 'required|numeric|min_length[4]|max_length[4]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'jenjang' => $this->request->getPost('jenjang'),
            'nama_sekolah' => $this->request->getPost('nama_sekolah'),
            'tahun_masuk' => $this->request->getPost('tahun_masuk'),
            'tahun_lulus' => $this->request->getPost('tahun_lulus'),
        ];

        $this->pendidikanModel->update($id, $data);

        return redirect()->to(site_url('admin/pendidikan'))->with('success', 'Data berhasil diupdate');
    }

    public function delete($id)
    {
        $pendidikan = $this->pendidikanModel->find($id);

        if (!$pendidikan) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $this->pendidikanModel->delete($id);

        return redirect()->to(site_url('admin/pendidikan'))->with('success', 'Data berhasil dihapus');
    }
}
