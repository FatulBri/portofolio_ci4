<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AktivitasHarianModel;
use App\Models\BiodataCvModel;
use App\Models\RiwayatPendidikanModel;
use App\Models\PortfolioModel;
use App\Models\SertifikatModel;

class ExportController extends BaseController
{
    public function aktivitas()
    {
        $model = new AktivitasHarianModel();
        $data = $model->findAll();

        $filename = 'aktivitas_' . date('Ymd_His') . '.csv';
        
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        
        $output = fopen('php://output', 'w');
        
        // BOM untuk UTF-8
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
        
        // Header
        fputcsv($output, ['ID', 'Tanggal', 'Jam', 'Nama Aktivitas', 'Media', 'Created At']);
        
        // Data
        foreach ($data as $row) {
            fputcsv($output, [
                $row['id'],
                $row['tanggal'],
                $row['jam'],
                $row['nama_aktivitas'],
                $row['media'],
                $row['created_at'],
            ]);
        }
        
        fclose($output);
        exit;
    }

    public function biodataCv()
    {
        $model = new BiodataCvModel();
        $data = $model->findAll();

        $filename = 'biodata_cv_' . date('Ymd_His') . '.csv';
        
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        
        $output = fopen('php://output', 'w');
        
        // BOM untuk UTF-8
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
        
        // Header
        fputcsv($output, ['ID', 'Nama Lengkap', 'No Telepon', 'Email', 'LinkedIn', 'Portofolio', 'Domisili', 'Created At']);
        
        // Data
        foreach ($data as $row) {
            fputcsv($output, [
                $row['id'],
                $row['nama_lengkap'],
                $row['no_telepon'],
                $row['email'],
                $row['linkedin'],
                $row['portofolio'],
                $row['domisili'],
                $row['created_at'],
            ]);
        }
        
        fclose($output);
        exit;
    }

    public function portfolio()
    {
        $model = new PortfolioModel();
        $data = $model->findAll();

        $filename = 'portfolio_' . date('Ymd_His') . '.csv';
        
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        
        $output = fopen('php://output', 'w');
        
        // BOM untuk UTF-8
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
        
        // Header
        fputcsv($output, ['ID', 'Nama Project', 'Kategori', 'Tahun Pembuatan', 'Status', 'Link Demo', 'Link GitHub', 'Created At']);
        
        // Data
        foreach ($data as $row) {
            fputcsv($output, [
                $row['id'],
                $row['nama_project'],
                $row['kategori'],
                $row['tahun_pembuatan'],
                $row['status'],
                $row['link_demo'],
                $row['link_github'],
                $row['created_at'],
            ]);
        }
        
        fclose($output);
        exit;
    }
}
