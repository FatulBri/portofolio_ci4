<?php

namespace App\Controllers\Frontend;

use App\Controllers\BaseController;
use App\Models\AktivitasHarianModel;
use App\Models\BiodataCvModel;
use App\Models\RiwayatPendidikanModel;
use App\Models\PortfolioModel;
use App\Models\SertifikatModel;
use App\Models\BlogModel;

class SearchController extends BaseController
{
    public function index()
    {
        $query = $this->request->getGet('q');
        
        if (empty($query)) {
            return redirect()->to(base_url('/'));
        }

        $results = [
            'aktivitas' => [],
            'biodata_cv' => [],
            'pendidikan' => [],
            'portfolio' => [],
            'sertifikat' => [],
            'blog' => [],
        ];

        // Search Aktivitas
        $aktivitasModel = new AktivitasHarianModel();
        $results['aktivitas'] = $aktivitasModel->like('nama_aktivitas', $query)->findAll(5);

        // Search Biodata CV
        $biodataCvModel = new BiodataCvModel();
        $results['biodata_cv'] = $biodataCvModel->groupStart()
            ->like('nama_lengkap', $query)
            ->orLike('email', $query)
            ->groupEnd()
            ->findAll(5);

        // Search Pendidikan
        $pendidikanModel = new RiwayatPendidikanModel();
        $results['pendidikan'] = $pendidikanModel->groupStart()
            ->like('nama_sekolah', $query)
            ->orLike('jenjang', $query)
            ->groupEnd()
            ->findAll(5);

        // Search Portfolio
        $portfolioModel = new PortfolioModel();
        $results['portfolio'] = $portfolioModel->groupStart()
            ->like('nama_project', $query)
            ->orLike('deskripsi', $query)
            ->groupEnd()
            ->where('status', 'Completed')
            ->findAll(5);

        // Search Sertifikat
        $sertifikatModel = new SertifikatModel();
        $results['sertifikat'] = $sertifikatModel->groupStart()
            ->like('nama_sertifikat', $query)
            ->orLike('penerbit', $query)
            ->groupEnd()
            ->findAll(5);

        // Search Blog
        $blogModel = new BlogModel();
        $results['blog'] = $blogModel->groupStart()
            ->like('judul', $query)
            ->orLike('konten', $query)
            ->groupEnd()
            ->where('status', 'Published')
            ->findAll(5);

        $data = [
            'title' => 'Hasil Pencarian: ' . $query,
            'query' => $query,
            'results' => $results,
        ];

        return view('frontend/search/index', $data);
    }
}
