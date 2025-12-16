<?php

namespace App\Controllers\Frontend;

use App\Controllers\BaseController;
use App\Models\BlogModel;

class BlogController extends BaseController
{
    protected $blogModel;

    public function __construct()
    {
        $this->blogModel = new BlogModel();
    }

    public function index()
    {
        $search = $this->request->getGet('search');
        $filterKategori = $this->request->getGet('filter_kategori');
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

        $builder->where('status', 'Published');

        $allowedSort = ['judul', 'kategori', 'created_at', 'views_count'];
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
        $builder->where('status', 'Published');
        if (in_array($sortBy, $allowedSort)) {
            $builder->orderBy($sortBy, $sortOrder);
        } else {
            $builder->orderBy('created_at', 'DESC');
        }
        $blog = $builder->get($perPage, $offset)->getResultArray();

        $pager = \Config\Services::pager();
        $pager->store('default', $page, $perPage, $total);

        $kategoriList = $this->blogModel->select('kategori')->distinct()->where('status', 'Published')->findAll();

        $data = [
            'title' => 'Blog',
            'blog' => $blog,
            'pager' => $pager,
            'search' => $search,
            'filterKategori' => $filterKategori,
            'sortBy' => $sortBy,
            'sortOrder' => $sortOrder,
            'kategoriList' => $kategoriList,
        ];

        return view('frontend/blog/index', $data);
    }

    private function formatBlogContent($content)
    {
        if (empty($content)) {
            return '';
        }

        // Escape XSS terlebih dahulu
        $content = esc($content);
        
        // Split menjadi baris
        $lines = explode("\n", $content);
        $formatted = [];
        $inList = false;
        $inNumberedList = false;
        $currentParagraph = [];
        
        foreach ($lines as $line) {
            $line = rtrim($line);
            
            // Baris kosong = tutup list jika ada, lalu paragraf baru
            if (empty($line)) {
                if ($inList) {
                    $formatted[] = '</ul>';
                    $inList = false;
                }
                if ($inNumberedList) {
                    $formatted[] = '</ol>';
                    $inNumberedList = false;
                }
                // Simpan paragraf yang sedang dikumpulkan
                if (!empty($currentParagraph)) {
                    $formatted[] = '<p>' . implode(' ', $currentParagraph) . '</p>';
                    $currentParagraph = [];
                }
                continue;
            }
            
            // Cek bullet list (dimulai dengan "-" atau "*")
            if (preg_match('/^[-*]\s+(.+)$/', $line, $matches)) {
                // Simpan paragraf yang sedang dikumpulkan
                if (!empty($currentParagraph)) {
                    $formatted[] = '<p>' . implode(' ', $currentParagraph) . '</p>';
                    $currentParagraph = [];
                }
                if ($inNumberedList) {
                    $formatted[] = '</ol>';
                    $inNumberedList = false;
                }
                if (!$inList) {
                    $formatted[] = '<ul>';
                    $inList = true;
                }
                $formatted[] = '<li>' . trim($matches[1]) . '</li>';
                continue;
            }
            
            // Cek numbered list (dimulai dengan angka diikuti titik dan spasi)
            if (preg_match('/^(\d+)\.\s+(.+)$/', $line, $matches)) {
                // Simpan paragraf yang sedang dikumpulkan
                if (!empty($currentParagraph)) {
                    $formatted[] = '<p>' . implode(' ', $currentParagraph) . '</p>';
                    $currentParagraph = [];
                }
                if ($inList) {
                    $formatted[] = '</ul>';
                    $inList = false;
                }
                if (!$inNumberedList) {
                    $formatted[] = '<ol>';
                    $inNumberedList = true;
                }
                $formatted[] = '<li>' . trim($matches[2]) . '</li>';
                continue;
            }
            
            // Baris biasa - tutup list jika ada
            if ($inList) {
                $formatted[] = '</ul>';
                $inList = false;
            }
            if ($inNumberedList) {
                $formatted[] = '</ol>';
                $inNumberedList = false;
            }
            
            // Kumpulkan baris untuk paragraf (gabungkan dengan spasi)
            $currentParagraph[] = $line;
        }
        
        // Simpan paragraf terakhir jika ada
        if (!empty($currentParagraph)) {
            $formatted[] = '<p>' . implode(' ', $currentParagraph) . '</p>';
        }
        
        // Tutup list yang masih terbuka
        if ($inList) {
            $formatted[] = '</ul>';
        }
        if ($inNumberedList) {
            $formatted[] = '</ol>';
        }
        
        return implode("\n", $formatted);
    }

    public function detail($slug)
    {
        $blog = $this->blogModel->where('slug', $slug)->where('status', 'Published')->first();

        if (!$blog) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        // Update views count
        $this->blogModel->update($blog['id'], [
            'views_count' => $blog['views_count'] + 1
        ]);
        $blog['views_count'] = $blog['views_count'] + 1;

        // Format konten menggunakan method private
        $blog['formatted_konten'] = $this->formatBlogContent($blog['konten']);

        $data = [
            'title' => $blog['judul'],
            'blog' => $blog,
        ];

        return view('frontend/blog/detail', $data);
    }
}
