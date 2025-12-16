<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\BiodataCvModel;
use App\Models\PengalamanKerjaModel;
use App\Models\PendidikanCvModel;

class BiodataCvAdminController extends BaseController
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
                ->orLike('no_telepon', $search)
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
                ->orLike('no_telepon', $search)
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

        return view('admin/biodata_cv/index', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Tambah Biodata CV',
            'validation' => \Config\Services::validation(),
        ];

        return view('admin/biodata_cv/create', $data);
    }

    public function store()
    {
        $rules = [
            'nama_lengkap' => 'required|min_length[3]',
            'email' => 'valid_email',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $biodataData = [
            'nama_lengkap' => $this->request->getPost('nama_lengkap'),
            'no_telepon' => $this->request->getPost('no_telepon'),
            'email' => $this->request->getPost('email'),
            'linkedin' => $this->request->getPost('linkedin'),
            'portofolio' => $this->request->getPost('portofolio'),
            'domisili' => $this->request->getPost('domisili'),
            'ringkasan_profil' => $this->request->getPost('ringkasan_profil'),
            'hard_skills' => $this->request->getPost('hard_skills'),
            'soft_skills' => $this->request->getPost('soft_skills'),
            'bahasa' => $this->request->getPost('bahasa'),
        ];

        $biodataCvId = $this->biodataCvModel->insert($biodataData);

        // Simpan Pengalaman Kerja
        $pengalaman = $this->request->getPost('pengalaman');
        if (!empty($pengalaman) && is_array($pengalaman)) {
            foreach ($pengalaman as $exp) {
                if (!empty($exp['nama_perusahaan'])) {
                    $this->pengalamanKerjaModel->insert([
                        'biodata_cv_id' => $biodataCvId,
                        'nama_perusahaan' => $exp['nama_perusahaan'],
                        'jabatan' => $exp['jabatan'] ?? '',
                        'periode_mulai' => $exp['periode_mulai'] ?? null,
                        'periode_selesai' => $exp['periode_selesai'] ?? null,
                        'deskripsi_pekerjaan' => $exp['deskripsi_pekerjaan'] ?? '',
                        'pencapaian' => $exp['pencapaian'] ?? '',
                    ]);
                }
            }
        }

        // Simpan Pendidikan
        $pendidikan = $this->request->getPost('pendidikan');
        if (!empty($pendidikan) && is_array($pendidikan)) {
            foreach ($pendidikan as $edu) {
                if (!empty($edu['nama_institusi'])) {
                    $this->pendidikanCvModel->insert([
                        'biodata_cv_id' => $biodataCvId,
                        'nama_institusi' => $edu['nama_institusi'],
                        'jurusan' => $edu['jurusan'] ?? '',
                        'jenjang' => $edu['jenjang'] ?? '',
                        'tahun_lulus' => $edu['tahun_lulus'] ?? null,
                        'ipk' => $edu['ipk'] ?? null,
                        'penghargaan' => $edu['penghargaan'] ?? '',
                    ]);
                }
            }
        }

        return redirect()->to(site_url('admin/biodata-cv'))->with('success', 'Data berhasil ditambahkan');
    }

    public function edit($id)
    {
        $biodata = $this->biodataCvModel->find($id);

        if (!$biodata) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $pengalaman = $this->pengalamanKerjaModel->where('biodata_cv_id', $id)->findAll();
        $pendidikan = $this->pendidikanCvModel->where('biodata_cv_id', $id)->findAll();

        $data = [
            'title' => 'Edit Biodata CV',
            'biodata' => $biodata,
            'pengalaman' => $pengalaman,
            'pendidikan' => $pendidikan,
            'validation' => \Config\Services::validation(),
        ];

        return view('admin/biodata_cv/edit', $data);
    }

    public function update($id)
    {
        $biodata = $this->biodataCvModel->find($id);

        if (!$biodata) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $rules = [
            'nama_lengkap' => 'required|min_length[3]',
            'email' => 'valid_email',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $biodataData = [
            'nama_lengkap' => $this->request->getPost('nama_lengkap'),
            'no_telepon' => $this->request->getPost('no_telepon'),
            'email' => $this->request->getPost('email'),
            'linkedin' => $this->request->getPost('linkedin'),
            'portofolio' => $this->request->getPost('portofolio'),
            'domisili' => $this->request->getPost('domisili'),
            'ringkasan_profil' => $this->request->getPost('ringkasan_profil'),
            'hard_skills' => $this->request->getPost('hard_skills'),
            'soft_skills' => $this->request->getPost('soft_skills'),
            'bahasa' => $this->request->getPost('bahasa'),
        ];

        $this->biodataCvModel->update($id, $biodataData);

        // Hapus pengalaman lama
        $this->pengalamanKerjaModel->where('biodata_cv_id', $id)->delete();

        // Simpan Pengalaman Kerja baru
        $pengalaman = $this->request->getPost('pengalaman');
        if (!empty($pengalaman) && is_array($pengalaman)) {
            foreach ($pengalaman as $exp) {
                if (!empty($exp['nama_perusahaan'])) {
                    $this->pengalamanKerjaModel->insert([
                        'biodata_cv_id' => $id,
                        'nama_perusahaan' => $exp['nama_perusahaan'],
                        'jabatan' => $exp['jabatan'] ?? '',
                        'periode_mulai' => $exp['periode_mulai'] ?? null,
                        'periode_selesai' => $exp['periode_selesai'] ?? null,
                        'deskripsi_pekerjaan' => $exp['deskripsi_pekerjaan'] ?? '',
                        'pencapaian' => $exp['pencapaian'] ?? '',
                    ]);
                }
            }
        }

        // Hapus pendidikan lama
        $this->pendidikanCvModel->where('biodata_cv_id', $id)->delete();

        // Simpan Pendidikan baru
        $pendidikan = $this->request->getPost('pendidikan');
        if (!empty($pendidikan) && is_array($pendidikan)) {
            foreach ($pendidikan as $edu) {
                if (!empty($edu['nama_institusi'])) {
                    $this->pendidikanCvModel->insert([
                        'biodata_cv_id' => $id,
                        'nama_institusi' => $edu['nama_institusi'],
                        'jurusan' => $edu['jurusan'] ?? '',
                        'jenjang' => $edu['jenjang'] ?? '',
                        'tahun_lulus' => $edu['tahun_lulus'] ?? null,
                        'ipk' => $edu['ipk'] ?? null,
                        'penghargaan' => $edu['penghargaan'] ?? '',
                    ]);
                }
            }
        }

        return redirect()->to(site_url('admin/biodata-cv'))->with('success', 'Data berhasil diupdate');
    }

    public function delete($id)
    {
        $biodata = $this->biodataCvModel->find($id);

        if (!$biodata) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $this->pengalamanKerjaModel->where('biodata_cv_id', $id)->delete();
        $this->pendidikanCvModel->where('biodata_cv_id', $id)->delete();
        $this->biodataCvModel->delete($id);

        return redirect()->to(site_url('admin/biodata-cv'))->with('success', 'Data berhasil dihapus');
    }
}
