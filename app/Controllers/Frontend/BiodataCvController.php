<?php

namespace App\Controllers\Frontend;

use App\Controllers\BaseController;
use App\Models\BiodataCvModel;
use App\Models\PengalamanKerjaModel;
use App\Models\PendidikanCvModel;

class BiodataCvController extends BaseController
{
    protected $biodataCvModel;
    protected $pengalamanKerjaModel;
    protected $pendidikanCvModel;

    public function __construct()
    {
        $this->biodataCvModel = new BiodataCvModel();
        $this->pengalamanKerjaModel = new PengalamanKerjaModel();
        $this->pendidikanCvModel = new PendidikanCvModel();
    }

    public function index()
    {
        $search = $this->request->getGet('search');
        $filterDomisili = $this->request->getGet('filter_domisili');
        $sortBy = $this->request->getGet('sort_by') ?? 'nama_lengkap';
        $sortOrder = $this->request->getGet('sort_order') ?? 'ASC';

        $builder = $this->biodataCvModel->builder();

        if (!empty($search)) {
            $builder->groupStart()
                ->like('nama_lengkap', $search)
                ->orLike('email', $search)
                ->orLike('domisili', $search)
                ->groupEnd();
        }

        if (!empty($filterDomisili)) {
            $builder->where('domisili', $filterDomisili);
        }

        $allowedSort = ['nama_lengkap', 'email', 'domisili', 'created_at'];
        if (in_array($sortBy, $allowedSort)) {
            $builder->orderBy($sortBy, $sortOrder);
        } else {
            $builder->orderBy('nama_lengkap', 'ASC');
        }

        $total = $builder->countAllResults(false);

        $page = (int) ($this->request->getGet('page') ?? 1);
        $perPage = 10;
        $offset = ($page - 1) * $perPage;

        $builder = $this->biodataCvModel->builder();
        if (!empty($search)) {
            $builder->groupStart()
                ->like('nama_lengkap', $search)
                ->orLike('email', $search)
                ->orLike('domisili', $search)
                ->groupEnd();
        }
        if (!empty($filterDomisili)) {
            $builder->where('domisili', $filterDomisili);
        }
        if (in_array($sortBy, $allowedSort)) {
            $builder->orderBy($sortBy, $sortOrder);
        } else {
            $builder->orderBy('nama_lengkap', 'ASC');
        }
        $biodata = $builder->get($perPage, $offset)->getResultArray();

        $pager = \Config\Services::pager();
        $pager->store('default', $page, $perPage, $total);

        $domisiliList = $this->biodataCvModel->select('domisili')->distinct()->where('domisili IS NOT NULL')->where('domisili !=', '')->findAll();

        $data = [
            'title' => 'Biodata CV',
            'biodata' => $biodata,
            'pager' => $pager,
            'search' => $search,
            'filterDomisili' => $filterDomisili,
            'sortBy' => $sortBy,
            'sortOrder' => $sortOrder,
            'domisiliList' => $domisiliList,
        ];

        return view('frontend/biodata_cv/index', $data);
    }

    public function detail($id)
    {
        $biodata = $this->biodataCvModel->find($id);

        if (!$biodata) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $pengalaman = $this->pengalamanKerjaModel->where('biodata_cv_id', $id)->orderBy('periode_mulai', 'DESC')->findAll();
        $pendidikan = $this->pendidikanCvModel->where('biodata_cv_id', $id)->orderBy('tahun_lulus', 'DESC')->findAll();

        $data = [
            'title' => 'CV - ' . esc($biodata['nama_lengkap']),
            'biodata' => $biodata,
            'pengalaman' => $pengalaman,
            'pendidikan' => $pendidikan,
        ];

        return view('frontend/biodata_cv/detail', $data);
    }

    public function downloadPDF($id)
    {
        $biodata = $this->biodataCvModel->find($id);

        if (!$biodata) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $pengalaman = $this->pengalamanKerjaModel->where('biodata_cv_id', $id)->orderBy('periode_mulai', 'DESC')->findAll();
        $pendidikan = $this->pendidikanCvModel->where('biodata_cv_id', $id)->orderBy('tahun_lulus', 'DESC')->findAll();

        // Check if DomPDF is installed
        $dompdfPath = ROOTPATH . 'vendor/dompdf/dompdf/src/Dompdf.php';
        if (!file_exists($dompdfPath)) {
            $zipFile = ROOTPATH . 'vendor/dompdf.zip';
            $errorMsg = 'Library DomPDF belum terinstall. ';
            if (file_exists($zipFile)) {
                $errorMsg .= 'File zip sudah tersedia di: vendor/dompdf.zip. ';
                $errorMsg .= 'Silakan extract manual atau ikuti instruksi di file CARA_INSTALL_DOMPDF.md';
            } else {
                $errorMsg .= 'Silakan ikuti instruksi di file CARA_INSTALL_DOMPDF.md atau jalankan: composer require dompdf/dompdf';
            }
            return redirect()->back()->with('error', $errorMsg);
        }

        // Load DomPDF autoloader
        $dompdfAutoload = ROOTPATH . 'vendor/dompdf_autoload.php';
        if (file_exists($dompdfAutoload)) {
            require_once $dompdfAutoload;
        } else {
            // Fallback: try composer autoload
            if (file_exists(ROOTPATH . 'vendor/autoload.php')) {
                require_once ROOTPATH . 'vendor/autoload.php';
            }
        }

        // Check if class exists after autoload
        if (!class_exists('\Dompdf\Options')) {
            return redirect()->back()->with('error', 'Gagal memuat library DomPDF. Pastikan semua file DomPDF sudah terinstall dengan benar.');
        }

        try {
            $options = new \Dompdf\Options();
            $options->set('isRemoteEnabled', true);
            $options->set('isHtml5ParserEnabled', true);
            $options->set('defaultFont', 'Arial');
            $options->set('chroot', ROOTPATH);
            $options->set('tempDir', WRITEPATH . 'cache/');
            $options->set('fontDir', ROOTPATH . 'vendor/dompdf/dompdf/lib/fonts/');
            $options->set('fontCache', WRITEPATH . 'cache/fonts/');

            $dompdf = new \Dompdf\Dompdf($options);

            // Render view untuk PDF
            $html = view('frontend/biodata_cv/pdf', [
                'biodata' => $biodata,
                'pengalaman' => $pengalaman,
                'pendidikan' => $pendidikan,
            ]);

            $dompdf->loadHtml($html);
            $dompdf->setPaper('A4', 'portrait');
            $dompdf->render();

            // Generate filename
            $filename = 'CV_' . preg_replace('/[^a-zA-Z0-9_-]/', '_', $biodata['nama_lengkap']) . '_' . date('Ymd') . '.pdf';

            // Output PDF
            $dompdf->stream($filename, ['Attachment' => true]);
        } catch (\Exception $e) {
            log_message('error', 'DomPDF Error: ' . $e->getMessage() . ' | Trace: ' . $e->getTraceAsString());
            return redirect()->back()->with('error', 'Error generate PDF: ' . $e->getMessage());
        }
    }
}
