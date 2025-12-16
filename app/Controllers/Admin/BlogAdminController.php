<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\BlogModel;
use App\Models\ActivityLogModel;

class BlogAdminController extends BaseController
{
    protected $blogModel;
    protected $activityLogModel;

    public function __construct()
    {
        $this->blogModel = new BlogModel();
        $this->activityLogModel = new ActivityLogModel();
    }

    private function logActivity($action, $description)
    {
        $session = session();
        $this->activityLogModel->insert([
            'admin_id' => $session->get('admin_id'),
            'action' => $action,
            'module' => 'Blog',
            'description' => $description,
            'ip_address' => $this->request->getIPAddress(),
            'user_agent' => $this->request->getUserAgent()->getAgentString(),
            'created_at' => date('Y-m-d H:i:s'),
        ]);
    }

    private function generateSlug($text)
    {
        $text = strtolower($text);
        $text = preg_replace('/[^a-z0-9]+/', '-', $text);
        $text = trim($text, '-');
        return $text;
    }

    public function index()
    {
        $search = $this->request->getGet('search');
        $filterKategori = $this->request->getGet('filter_kategori');
        $filterStatus = $this->request->getGet('filter_status');
        $sortBy = $this->request->getGet('sort_by') ?? 'created_at';
        $sortOrder = $this->request->getGet('sort_order') ?? 'DESC';

        $builder = $this->blogModel->builder();

        if (!empty($search)) {
            $builder->groupStart()
                ->like('judul', $search)
                ->orLike('konten', $search)
                ->groupEnd();
        }

        if (!empty($filterKategori)) {
            $builder->where('kategori', $filterKategori);
        }

        if (!empty($filterStatus)) {
            $builder->where('status', $filterStatus);
        }

        $allowedSort = ['judul', 'kategori', 'status', 'views_count', 'created_at'];
        if (in_array($sortBy, $allowedSort)) {
            $builder->orderBy($sortBy, $sortOrder);
        } else {
            $builder->orderBy('created_at', 'DESC');
        }

        $total = $builder->countAllResults(false);

        $page = (int) ($this->request->getGet('page') ?? 1);
        $perPage = 10;
        $offset = ($page - 1) * $perPage;

        $builder = $this->blogModel->builder();
        if (!empty($search)) {
            $builder->groupStart()
                ->like('judul', $search)
                ->orLike('konten', $search)
                ->groupEnd();
        }
        if (!empty($filterKategori)) {
            $builder->where('kategori', $filterKategori);
        }
        if (!empty($filterStatus)) {
            $builder->where('status', $filterStatus);
        }
        if (in_array($sortBy, $allowedSort)) {
            $builder->orderBy($sortBy, $sortOrder);
        } else {
            $builder->orderBy('created_at', 'DESC');
        }
        $blog = $builder->get($perPage, $offset)->getResultArray();

        $pager = \Config\Services::pager();
        $pager->store('default', $page, $perPage, $total);

        $kategoriList = $this->blogModel->select('kategori')->distinct()->findAll();

        $data = [
            'title' => 'Admin - Blog',
            'blog' => $blog,
            'pager' => $pager,
            'search' => $search,
            'filterKategori' => $filterKategori,
            'filterStatus' => $filterStatus,
            'sortBy' => $sortBy,
            'sortOrder' => $sortOrder,
            'kategoriList' => $kategoriList,
        ];

        return view('admin/blog/index', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Tambah Artikel',
            'validation' => \Config\Services::validation(),
        ];

        return view('admin/blog/create', $data);
    }

    public function store()
    {
        $rules = [
            'judul' => 'required|min_length[5]',
            'konten' => 'required|min_length[50]',
            'kategori' => 'required',
            'status' => 'required',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $file = $this->request->getFile('thumbnail');
        $thumbnailName = null;

        if ($file && $file->isValid() && !$file->hasMoved()) {
            $originalName = $file->getName();
            $extension = $file->getClientExtension();
            $thumbnailName = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', pathinfo($originalName, PATHINFO_FILENAME)) . '.' . $extension;
            $file->move(WRITEPATH . 'uploads/blog', $thumbnailName);
        }

        $judul = $this->request->getPost('judul');
        $slug = $this->generateSlug($judul);
        
        // Ensure unique slug
        $counter = 1;
        $originalSlug = $slug;
        while ($this->blogModel->where('slug', $slug)->first()) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        // Ambil konten dan strip HTML jika ada (untuk keamanan)
        $konten = $this->request->getPost('konten');
        $konten = strip_tags($konten); // Hapus HTML tags jika ada
        
        $data = [
            'judul' => $judul,
            'slug' => $slug,
            'konten' => $konten,
            'kategori' => $this->request->getPost('kategori'),
            'thumbnail' => $thumbnailName,
            'status' => $this->request->getPost('status'),
            'views_count' => 0,
        ];

        $this->blogModel->insert($data);
        $this->logActivity('CREATE', 'Menambah artikel: ' . $data['judul']);

        return redirect()->to(site_url('admin/blog'))->with('success', 'Data berhasil ditambahkan');
    }

    public function edit($id)
    {
        $blog = $this->blogModel->find($id);

        if (!$blog) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $data = [
            'title' => 'Edit Artikel',
            'blog' => $blog,
            'validation' => \Config\Services::validation(),
        ];

        return view('admin/blog/edit', $data);
    }

    public function update($id)
    {
        $blog = $this->blogModel->find($id);

        if (!$blog) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $rules = [
            'judul' => 'required|min_length[5]',
            'konten' => 'required|min_length[50]',
            'kategori' => 'required',
            'status' => 'required',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $file = $this->request->getFile('thumbnail');
        $thumbnailName = $blog['thumbnail'];

        if ($file && $file->isValid() && !$file->hasMoved()) {
            if ($thumbnailName && file_exists(WRITEPATH . 'uploads/blog/' . $thumbnailName)) {
                unlink(WRITEPATH . 'uploads/blog/' . $thumbnailName);
            }
            $originalName = $file->getName();
            $extension = $file->getClientExtension();
            $thumbnailName = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', pathinfo($originalName, PATHINFO_FILENAME)) . '.' . $extension;
            $file->move(WRITEPATH . 'uploads/blog', $thumbnailName);
        }

        $judul = $this->request->getPost('judul');
        $slug = $this->generateSlug($judul);
        
        // Ensure unique slug (skip current blog)
        if ($slug !== $blog['slug']) {
            $counter = 1;
            $originalSlug = $slug;
            while ($this->blogModel->where('slug', $slug)->where('id !=', $id)->first()) {
                $slug = $originalSlug . '-' . $counter;
                $counter++;
            }
        }

        // Ambil konten dan strip HTML jika ada (untuk keamanan)
        $konten = $this->request->getPost('konten');
        $konten = strip_tags($konten); // Hapus HTML tags jika ada
        
        $data = [
            'judul' => $judul,
            'slug' => $slug,
            'konten' => $konten,
            'kategori' => $this->request->getPost('kategori'),
            'thumbnail' => $thumbnailName,
            'status' => $this->request->getPost('status'),
        ];

        $this->blogModel->update($id, $data);
        $this->logActivity('UPDATE', 'Mengupdate artikel: ' . $data['judul']);

        return redirect()->to(site_url('admin/blog'))->with('success', 'Data berhasil diupdate');
    }

    public function delete($id)
    {
        $blog = $this->blogModel->find($id);

        if (!$blog) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        if ($blog['thumbnail'] && file_exists(WRITEPATH . 'uploads/blog/' . $blog['thumbnail'])) {
            unlink(WRITEPATH . 'uploads/blog/' . $blog['thumbnail']);
        }

        $this->blogModel->delete($id);
        $this->logActivity('DELETE', 'Menghapus artikel: ' . $blog['judul']);

        return redirect()->to(site_url('admin/blog'))->with('success', 'Data berhasil dihapus');
    }
}
