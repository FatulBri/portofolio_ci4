<?php

namespace App\Controllers\Frontend;

use App\Controllers\BaseController;
use App\Models\SertifikatModel;

class SertifikatController extends BaseController
{
    protected $sertifikatModel;

    public function __construct()
    {
        $this->sertifikatModel = new SertifikatModel();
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
            'title' => 'Sertifikat',
            'sertifikat' => $sertifikat,
            'pager' => $pager,
            'search' => $search,
            'filterKategori' => $filterKategori,
            'sortBy' => $sortBy,
            'sortOrder' => $sortOrder,
            'kategoriList' => $kategoriList,
        ];

        return view('frontend/sertifikat/index', $data);
    }
}
