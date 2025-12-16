<?php

namespace App\Controllers;

use App\Models\BiodataCvModel;

class Home extends BaseController
{
    public function index(): string
    {
        // Get profile photo from settings first (priority)
        $settingsModel = new \App\Models\SettingsModel();
        $profilePhotoSetting = $settingsModel->where('key', 'profile_photo')->first();
        
        $profilePhoto = null;
        
        // If profile photo exists in settings, use it
        if ($profilePhotoSetting && !empty($profilePhotoSetting['value'])) {
            $photoFileName = trim($profilePhotoSetting['value']);
            $photoFile = ROOTPATH . 'public/uploads/profile/' . $photoFileName;
            
            // Debug: Log untuk troubleshooting
            // log_message('debug', 'Looking for profile photo: ' . $photoFileName);
            // log_message('debug', 'Full path: ' . $photoFile);
            // log_message('debug', 'File exists: ' . (file_exists($photoFile) ? 'yes' : 'no'));
            
            if (file_exists($photoFile)) {
                $profilePhoto = $photoFileName;
            } else {
                // File not found, try to find file with "profile_" prefix (most recent upload)
                $profilePath = ROOTPATH . 'public/uploads/profile/';
                if (is_dir($profilePath)) {
                    $files = scandir($profilePath);
                    $imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
                    $profileFiles = [];
                    
                    // Collect all profile_ files with their modification time
                    foreach ($files as $file) {
                        if ($file != '.' && $file != '..' && $file != '.gitkeep' && strpos($file, 'profile_') === 0) {
                            $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                            if (in_array($ext, $imageExtensions)) {
                                $filePath = $profilePath . $file;
                                if (file_exists($filePath)) {
                                    $profileFiles[$file] = filemtime($filePath);
                                }
                            }
                        }
                    }
                    
                    // Get most recent file
                    if (!empty($profileFiles)) {
                        arsort($profileFiles);
                        $profilePhoto = array_key_first($profileFiles);
                        // Update database with correct filename
                        $settingsModel->update($profilePhotoSetting['id'], ['value' => $profilePhoto]);
                    }
                }
            }
        }
        
        // Fallback: Check for profile photo in uploads/profile folder (any image)
        if (empty($profilePhoto)) {
            $profilePath = ROOTPATH . 'public/uploads/profile/';
            
            if (is_dir($profilePath)) {
                $files = scandir($profilePath);
                $imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
                $allImages = [];
                
                // Collect all images with their modification time
                foreach ($files as $file) {
                    if ($file != '.' && $file != '..' && $file != '.gitkeep') {
                        $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                        if (in_array($ext, $imageExtensions)) {
                            $filePath = $profilePath . $file;
                            $allImages[$file] = filemtime($filePath);
                        }
                    }
                }
                
                // Get most recent image
                if (!empty($allImages)) {
                    arsort($allImages);
                    $profilePhoto = array_key_first($allImages);
                }
            }
        }
        
        $data = [
            'title' => 'Portofolio - Muhamad Fathul Bari',
            'profilePhoto' => $profilePhoto,
        ];
        
        return view('home', $data);
    }
}
