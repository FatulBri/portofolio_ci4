<?php

namespace App\Controllers\Frontend;

use App\Controllers\BaseController;
use App\Models\RiwayatPendidikanModel;

class PendidikanController extends BaseController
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

        // Build query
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
            'title' => 'Riwayat Pendidikan',
            'pendidikan' => $pendidikan,
            'pager' => $pager,
            'search' => $search,
            'filterJenjang' => $filterJenjang,
            'sortBy' => $sortBy,
            'sortOrder' => $sortOrder,
        ];

        return view('frontend/pendidikan/index', $data);
    }
}
