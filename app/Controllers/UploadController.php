<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class UploadController extends BaseController
{
    public function aktivitas($filename)
    {
        // Decode filename dari URL (handle spasi dan karakter khusus)
        $filename = urldecode($filename);
        
        // Security: Remove path traversal attempts
        $filename = basename($filename);
        
        // Remove null bytes and dangerous characters
        $filename = str_replace(["\0", '../', '..\\'], '', $filename);
        
        $filePath = WRITEPATH . 'uploads/aktivitas/' . $filename;
        
        // Security: Ensure file is within uploads directory
        $realPath = realpath($filePath);
        $uploadsPath = realpath(WRITEPATH . 'uploads/aktivitas');
        
        if (!$realPath || !$uploadsPath || strpos($realPath, $uploadsPath) !== 0) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        
        if (!file_exists($filePath) || !is_file($filePath)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        // Get file info
        $mimeType = mime_content_type($filePath);
        if (!$mimeType) {
            $mimeType = 'application/octet-stream';
        }
        
        $fileSize = filesize($filePath);
        
        // Set headers
        $this->response->setHeader('Content-Type', $mimeType);
        $this->response->setHeader('Content-Length', (string) $fileSize);
        $this->response->setHeader('Content-Disposition', 'inline; filename="' . basename($filename) . '"');
        $this->response->setHeader('Cache-Control', 'public, max-age=3600');
        
        // Output file
        $this->response->setBody(file_get_contents($filePath));
        
        return $this->response;
    }

    public function portfolio($filename)
    {
        $filename = urldecode($filename);
        $filename = basename($filename);
        $filename = str_replace(["\0", '../', '..\\'], '', $filename);
        
        $filePath = WRITEPATH . 'uploads/portfolio/' . $filename;
        $realPath = realpath($filePath);
        $uploadsPath = realpath(WRITEPATH . 'uploads/portfolio');
        
        if (!$realPath || !$uploadsPath || strpos($realPath, $uploadsPath) !== 0) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        
        if (!file_exists($filePath) || !is_file($filePath)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $mimeType = mime_content_type($filePath) ?: 'application/octet-stream';
        $fileSize = filesize($filePath);
        
        $this->response->setHeader('Content-Type', $mimeType);
        $this->response->setHeader('Content-Length', (string) $fileSize);
        $this->response->setHeader('Content-Disposition', 'inline; filename="' . basename($filename) . '"');
        $this->response->setHeader('Cache-Control', 'public, max-age=3600');
        $this->response->setBody(file_get_contents($filePath));
        
        return $this->response;
    }

    public function sertifikat($filename)
    {
        $filename = urldecode($filename);
        $filename = basename($filename);
        $filename = str_replace(["\0", '../', '..\\'], '', $filename);
        
        $filePath = WRITEPATH . 'uploads/sertifikat/' . $filename;
        $realPath = realpath($filePath);
        $uploadsPath = realpath(WRITEPATH . 'uploads/sertifikat');
        
        if (!$realPath || !$uploadsPath || strpos($realPath, $uploadsPath) !== 0) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        
        if (!file_exists($filePath) || !is_file($filePath)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $mimeType = mime_content_type($filePath) ?: 'application/octet-stream';
        $fileSize = filesize($filePath);
        
        $this->response->setHeader('Content-Type', $mimeType);
        $this->response->setHeader('Content-Length', (string) $fileSize);
        $this->response->setHeader('Content-Disposition', 'inline; filename="' . basename($filename) . '"');
        $this->response->setHeader('Cache-Control', 'public, max-age=3600');
        $this->response->setBody(file_get_contents($filePath));
        
        return $this->response;
    }

    public function blog($filename)
    {
        $filename = urldecode($filename);
        $filename = basename($filename);
        $filename = str_replace(["\0", '../', '..\\'], '', $filename);
        
        $filePath = WRITEPATH . 'uploads/blog/' . $filename;
        $realPath = realpath($filePath);
        $uploadsPath = realpath(WRITEPATH . 'uploads/blog');
        
        if (!$realPath || !$uploadsPath || strpos($realPath, $uploadsPath) !== 0) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        
        if (!file_exists($filePath) || !is_file($filePath)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $mimeType = mime_content_type($filePath) ?: 'application/octet-stream';
        $fileSize = filesize($filePath);
        
        $this->response->setHeader('Content-Type', $mimeType);
        $this->response->setHeader('Content-Length', (string) $fileSize);
        $this->response->setHeader('Content-Disposition', 'inline; filename="' . basename($filename) . '"');
        $this->response->setHeader('Cache-Control', 'public, max-age=3600');
        $this->response->setBody(file_get_contents($filePath));
        
        return $this->response;
    }

    public function profile($filename)
    {
        $filename = urldecode($filename);
        $filename = basename($filename);
        $filename = str_replace(["\0", '../', '..\\'], '', $filename);
        
        // Profile photos are in public/uploads/profile (not writable/uploads)
        $filePath = ROOTPATH . 'public/uploads/profile/' . $filename;
        $realPath = realpath($filePath);
        $uploadsPath = realpath(ROOTPATH . 'public/uploads/profile');
        
        if (!$realPath || !$uploadsPath || strpos($realPath, $uploadsPath) !== 0) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        
        if (!file_exists($filePath) || !is_file($filePath)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $mimeType = mime_content_type($filePath) ?: 'application/octet-stream';
        $fileSize = filesize($filePath);
        
        $this->response->setHeader('Content-Type', $mimeType);
        $this->response->setHeader('Content-Length', (string) $fileSize);
        $this->response->setHeader('Content-Disposition', 'inline; filename="' . basename($filename) . '"');
        $this->response->setHeader('Cache-Control', 'public, max-age=3600');
        $this->response->setBody(file_get_contents($filePath));
        
        return $this->response;
    }
}
