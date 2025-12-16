<?php

namespace App\Controllers\Frontend;

use App\Controllers\BaseController;
use App\Models\PortfolioModel;

class PortfolioController extends BaseController
{
    protected $portfolioModel;

    public function __construct()
    {
        $this->portfolioModel = new PortfolioModel();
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
                ->orLike('teknologi_digunakan', $search)
                ->groupEnd();
        }

        if (!empty($filterKategori)) {
            $builder->where('kategori', $filterKategori);
        }

        $builder->where('status', 'Completed');

        $allowedSort = ['nama_project', 'kategori', 'tahun_pembuatan', 'created_at'];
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
                ->orLike('teknologi_digunakan', $search)
                ->groupEnd();
        }
        if (!empty($filterKategori)) {
            $builder->where('kategori', $filterKategori);
        }
        $builder->where('status', 'Completed');
        if (in_array($sortBy, $allowedSort)) {
            $builder->orderBy($sortBy, $sortOrder);
        } else {
            $builder->orderBy('tahun_pembuatan', 'DESC');
        }
        $portfolio = $builder->get($perPage, $offset)->getResultArray();

        $pager = \Config\Services::pager();
        $pager->store('default', $page, $perPage, $total);

        $kategoriList = $this->portfolioModel->select('kategori')->distinct()->where('status', 'Completed')->findAll();

        $data = [
            'title' => 'Portfolio',
            'portfolio' => $portfolio,
            'pager' => $pager,
            'search' => $search,
            'filterKategori' => $filterKategori,
            'sortBy' => $sortBy,
            'sortOrder' => $sortOrder,
            'kategoriList' => $kategoriList,
        ];

        return view('frontend/portfolio/index', $data);
    }

    public function detail($id)
    {
        $portfolio = $this->portfolioModel->find($id);

        if (!$portfolio || $portfolio['status'] !== 'Completed') {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $data = [
            'title' => $portfolio['nama_project'],
            'portfolio' => $portfolio,
        ];

        return view('frontend/portfolio/detail', $data);
    }
}
