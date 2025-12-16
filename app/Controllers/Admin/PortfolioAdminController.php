<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PortfolioModel;
use App\Models\ActivityLogModel;

class PortfolioAdminController extends BaseController
{
    protected $portfolioModel;
    protected $activityLogModel;

    public function __construct()
    {
        $this->portfolioModel = new PortfolioModel();
        $this->activityLogModel = new ActivityLogModel();
    }

    private function logActivity($action, $description)
    {
        $session = session();
        $this->activityLogModel->insert([
            'admin_id' => $session->get('admin_id'),
            'action' => $action,
            'module' => 'Portfolio',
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
        $sortBy = $this->request->getGet('sort_by') ?? 'tahun_pembuatan';
        $sortOrder = $this->request->getGet('sort_order') ?? 'DESC';

        $builder = $this->portfolioModel->builder();

        if (!empty($search)) {
            $builder->groupStart()
                ->like('nama_project', $search)
                ->orLike('deskripsi', $search)
                ->groupEnd();
        }

        if (!empty($filterKategori)) {
            $builder->where('kategori', $filterKategori);
        }

        $allowedSort = ['nama_project', 'kategori', 'tahun_pembuatan', 'status', 'created_at'];
        if (in_array($sortBy, $allowedSort)) {
            $builder->orderBy($sortBy, $sortOrder);
        } else {
            $builder->orderBy('tahun_pembuatan', 'DESC');
        }

        $total = $builder->countAllResults(false);

        $page = (int) ($this->request->getGet('page') ?? 1);
        $perPage = 10;
        $offset = ($page - 1) * $perPage;

        $builder = $this->portfolioModel->builder();
        if (!empty($search)) {
            $builder->groupStart()
                ->like('nama_project', $search)
                ->orLike('deskripsi', $search)
                ->groupEnd();
        }
        if (!empty($filterKategori)) {
            $builder->where('kategori', $filterKategori);
        }
        if (in_array($sortBy, $allowedSort)) {
            $builder->orderBy($sortBy, $sortOrder);
        } else {
            $builder->orderBy('tahun_pembuatan', 'DESC');
        }
        $portfolio = $builder->get($perPage, $offset)->getResultArray();

        $pager = \Config\Services::pager();
        $pager->store('default', $page, $perPage, $total);

        $kategoriList = $this->portfolioModel->select('kategori')->distinct()->findAll();

        $data = [
            'title' => 'Admin - Portfolio',
            'portfolio' => $portfolio,
            'pager' => $pager,
            'search' => $search,
            'filterKategori' => $filterKategori,
            'sortBy' => $sortBy,
            'sortOrder' => $sortOrder,
            'kategoriList' => $kategoriList,
        ];

        return view('admin/portfolio/index', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Tambah Portfolio',
            'validation' => \Config\Services::validation(),
        ];

        return view('admin/portfolio/create', $data);
    }

    public function store()
    {
        $rules = [
            'nama_project' => 'required|min_length[3]',
            'kategori' => 'required',
            'tahun_pembuatan' => 'permit_empty|integer',
            'status' => 'required',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $file = $this->request->getFile('screenshot');
        $screenshotName = null;

        if ($file && $file->isValid() && !$file->hasMoved()) {
            $originalName = $file->getName();
            $extension = $file->getClientExtension();
            $screenshotName = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', pathinfo($originalName, PATHINFO_FILENAME)) . '.' . $extension;
            $file->move(WRITEPATH . 'uploads/portfolio', $screenshotName);
        }

        $data = [
            'nama_project' => $this->request->getPost('nama_project'),
            'deskripsi' => $this->request->getPost('deskripsi'),
            'teknologi_digunakan' => $this->request->getPost('teknologi_digunakan'),
            'link_demo' => $this->request->getPost('link_demo'),
            'link_github' => $this->request->getPost('link_github'),
            'screenshot' => $screenshotName,
            'kategori' => $this->request->getPost('kategori'),
            'tahun_pembuatan' => $this->request->getPost('tahun_pembuatan') ?: null,
            'status' => $this->request->getPost('status'),
        ];

        $this->portfolioModel->insert($data);
        $this->logActivity('CREATE', 'Menambah portfolio: ' . $data['nama_project']);

        return redirect()->to(site_url('admin/portfolio'))->with('success', 'Data berhasil ditambahkan');
    }

    public function edit($id)
    {
        $portfolio = $this->portfolioModel->find($id);

        if (!$portfolio) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $data = [
            'title' => 'Edit Portfolio',
            'portfolio' => $portfolio,
            'validation' => \Config\Services::validation(),
        ];

        return view('admin/portfolio/edit', $data);
    }

    public function update($id)
    {
        $portfolio = $this->portfolioModel->find($id);

        if (!$portfolio) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $rules = [
            'nama_project' => 'required|min_length[3]',
            'kategori' => 'required',
            'tahun_pembuatan' => 'permit_empty|integer',
            'status' => 'required',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $file = $this->request->getFile('screenshot');
        $screenshotName = $portfolio['screenshot'];

        if ($file && $file->isValid() && !$file->hasMoved()) {
            if ($screenshotName && file_exists(WRITEPATH . 'uploads/portfolio/' . $screenshotName)) {
                unlink(WRITEPATH . 'uploads/portfolio/' . $screenshotName);
            }
            $originalName = $file->getName();
            $extension = $file->getClientExtension();
            $screenshotName = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', pathinfo($originalName, PATHINFO_FILENAME)) . '.' . $extension;
            $file->move(WRITEPATH . 'uploads/portfolio', $screenshotName);
        }

        $data = [
            'nama_project' => $this->request->getPost('nama_project'),
            'deskripsi' => $this->request->getPost('deskripsi'),
            'teknologi_digunakan' => $this->request->getPost('teknologi_digunakan'),
            'link_demo' => $this->request->getPost('link_demo'),
            'link_github' => $this->request->getPost('link_github'),
            'screenshot' => $screenshotName,
            'kategori' => $this->request->getPost('kategori'),
            'tahun_pembuatan' => $this->request->getPost('tahun_pembuatan') ?: null,
            'status' => $this->request->getPost('status'),
        ];

        $this->portfolioModel->update($id, $data);
        $this->logActivity('UPDATE', 'Mengupdate portfolio: ' . $data['nama_project']);

        return redirect()->to(site_url('admin/portfolio'))->with('success', 'Data berhasil diupdate');
    }

    public function delete($id)
    {
        $portfolio = $this->portfolioModel->find($id);

        if (!$portfolio) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        if ($portfolio['screenshot'] && file_exists(WRITEPATH . 'uploads/portfolio/' . $portfolio['screenshot'])) {
            unlink(WRITEPATH . 'uploads/portfolio/' . $portfolio['screenshot']);
        }

        $this->portfolioModel->delete($id);
        $this->logActivity('DELETE', 'Menghapus portfolio: ' . $portfolio['nama_project']);

        return redirect()->to(site_url('admin/portfolio'))->with('success', 'Data berhasil dihapus');
    }
}
