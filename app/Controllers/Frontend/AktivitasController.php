<?php

namespace App\Controllers\Frontend;

use App\Controllers\BaseController;
use App\Models\AktivitasHarianModel;

class AktivitasController extends BaseController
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

        // Build query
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
            'title' => 'Aktivitas Harian',
            'aktivitas' => $aktivitas,
            'pager' => $pager,
            'search' => $search,
            'filterTanggal' => $filterTanggal,
            'sortBy' => $sortBy,
            'sortOrder' => $sortOrder,
        ];

        return view('frontend/aktivitas/index', $data);
    }
}
