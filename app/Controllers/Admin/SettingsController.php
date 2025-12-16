<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\SettingsModel;
use App\Models\ActivityLogModel;

class SettingsController extends BaseController
{
    protected $settingsModel;
    protected $activityLogModel;

    public function __construct()
    {
        $this->settingsModel = new SettingsModel();
        $this->activityLogModel = new ActivityLogModel();
    }

    private function logActivity($action, $description)
    {
        $session = session();
        $this->activityLogModel->insert([
            'admin_id' => $session->get('admin_id'),
            'action' => $action,
            'module' => 'Settings',
            'description' => $description,
            'ip_address' => $this->request->getIPAddress(),
            'user_agent' => $this->request->getUserAgent()->getAgentString(),
            'created_at' => date('Y-m-d H:i:s'),
        ]);
    }

    public function index()
    {
        $settings = $this->settingsModel->findAll();
        $settingsArray = [];
        foreach ($settings as $setting) {
            $settingsArray[$setting['key']] = $setting;
        }

        // Debug: Check profile photo setting
        $profilePhotoSetting = $this->settingsModel->where('key', 'profile_photo')->first();
        if ($profilePhotoSetting) {
            log_message('debug', 'Profile Photo Setting Found: ' . json_encode($profilePhotoSetting));
        } else {
            log_message('debug', 'Profile Photo Setting Not Found');
        }

        $data = [
            'title' => 'Pengaturan',
            'settings' => $settingsArray,
        ];

        return view('admin/settings/index', $data);
    }

    public function update()
    {
        $postData = $this->request->getPost();

        // Handle profile photo upload
        $file = $this->request->getFile('profile_photo');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            // Validate file type
            $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
            $mimeType = $file->getClientMimeType();
            
            if (in_array($mimeType, $allowedTypes)) {
                // Get old photo if exists
                $oldPhoto = $this->settingsModel->where('key', 'profile_photo')->first();
                
                // Generate unique filename
                $originalName = $file->getName();
                $extension = $file->getClientExtension();
                $fileName = 'profile_' . time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', pathinfo($originalName, PATHINFO_FILENAME)) . '.' . $extension;
                
                // Ensure upload directory exists
                $uploadPath = ROOTPATH . 'public/uploads/profile/';
                if (!is_dir($uploadPath)) {
                    mkdir($uploadPath, 0755, true);
                }
                
                // Move file to public/uploads/profile
                if ($file->move($uploadPath, $fileName)) {
                    // Save to settings
                    $setting = $this->settingsModel->where('key', 'profile_photo')->first();
                    if ($setting) {
                        // Delete old photo if exists
                        if (!empty($oldPhoto['value']) && file_exists($uploadPath . $oldPhoto['value'])) {
                            @unlink($uploadPath . $oldPhoto['value']);
                        }
                        $this->settingsModel->update($setting['id'], ['value' => $fileName]);
                    } else {
                        $this->settingsModel->insert([
                            'key' => 'profile_photo',
                            'value' => $fileName,
                            'type' => 'file',
                            'description' => 'Profile Photo',
                        ]);
                    }
                    
                    // Log success
                    log_message('info', 'Profile photo uploaded: ' . $fileName);
                } else {
                    log_message('error', 'Failed to move profile photo file');
                }
            } else {
                log_message('error', 'Invalid file type for profile photo: ' . $mimeType);
            }
        }

        // Handle other settings
        foreach ($postData as $key => $value) {
            // Skip profile_photo as it's handled above
            if ($key === 'profile_photo') {
                continue;
            }
            
            $setting = $this->settingsModel->where('key', $key)->first();
            
            if ($setting) {
                $this->settingsModel->update($setting['id'], ['value' => $value]);
            } else {
                // Create new setting
                $this->settingsModel->insert([
                    'key' => $key,
                    'value' => $value,
                    'type' => 'text',
                ]);
            }
        }

        $this->logActivity('UPDATE', 'Mengupdate pengaturan aplikasi');

        $message = 'Pengaturan berhasil disimpan';
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $message .= '. Foto profil berhasil diupload.';
        }

        return redirect()->to(site_url('admin/settings'))->with('success', $message);
    }
}
