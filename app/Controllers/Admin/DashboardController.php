<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AktivitasHarianModel;
use App\Models\BiodataCvModel;
use App\Models\RiwayatPendidikanModel;
use App\Models\PortfolioModel;
use App\Models\SertifikatModel;
use App\Models\ContactFormModel;
use App\Models\BlogModel;
use App\Models\ActivityLogModel;

class DashboardController extends BaseController
{
    public function index()
    {
        $aktivitasModel = new AktivitasHarianModel();
        $biodataCvModel = new BiodataCvModel();
        $pendidikanModel = new RiwayatPendidikanModel();
        $portfolioModel = new PortfolioModel();
        $sertifikatModel = new SertifikatModel();
        $contactModel = new ContactFormModel();
        $blogModel = new BlogModel();
        $activityLogModel = new ActivityLogModel();

        // Get counts
        $stats = [
            'aktivitas' => $aktivitasModel->countAllResults(),
            'biodata_cv' => $biodataCvModel->countAllResults(),
            'pendidikan' => $pendidikanModel->countAllResults(),
            'portfolio' => $portfolioModel->countAllResults(),
            'sertifikat' => $sertifikatModel->countAllResults(),
            'contact_unread' => $contactModel->where('status', 'Unread')->countAllResults(),
            'blog_published' => $blogModel->where('status', 'Published')->countAllResults(),
        ];

        // Recent activities (last 10)
        $recentActivities = $activityLogModel->orderBy('created_at', 'DESC')->findAll(10);

        // Recent contacts (last 5)
        $recentContacts = $contactModel->orderBy('created_at', 'DESC')->findAll(5);

        $data = [
            'title' => 'Dashboard Admin',
            'stats' => $stats,
            'recentActivities' => $recentActivities,
            'recentContacts' => $recentContacts,
        ];

        return view('admin/dashboard/index', $data);
    }
}
