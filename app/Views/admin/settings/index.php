<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header">
                <h4>Pengaturan Aplikasi</h4>
            </div>
            <div class="card-body">
                <form action="<?= base_url('admin/settings/update') ?>" method="POST" enctype="multipart/form-data">
                    <!-- Profile Photo Upload -->
                    <div class="mb-4">
                        <label class="form-label fw-bold">Profile Photo</label>
                        <div class="row align-items-center">
                            <div class="col-md-4 mb-3 mb-md-0">
                                <?php 
                                $currentPhoto = $settings['profile_photo']['value'] ?? null;
                                $photoPath = null;
                                if (!empty($currentPhoto)) {
                                    $currentPhoto = trim($currentPhoto);
                                    $photoFile = ROOTPATH . 'public/uploads/profile/' . $currentPhoto;
                                    
                                    if (file_exists($photoFile)) {
                                        // Use direct path to public folder with urlencode for special characters
                                        $encodedPhoto = urlencode($currentPhoto);
                                        // Build URL - file ada di public/uploads/profile/
                                        $photoPath = base_url('uploads/profile/' . $encodedPhoto);
                                    } else {
                                        // Try to find file with similar name
                                        $profilePath = ROOTPATH . 'public/uploads/profile/';
                                        if (is_dir($profilePath)) {
                                            $files = scandir($profilePath);
                                            $imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
                                            foreach ($files as $file) {
                                                if ($file != '.' && $file != '..' && $file != '.gitkeep' && strpos($file, 'profile_') === 0) {
                                                    $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                                                    if (in_array($ext, $imageExtensions)) {
                                                        $currentPhoto = $file;
                                                        $photoPath = base_url('uploads/profile/' . urlencode($file));
                                                        break;
                                                    }
                                                }
                                            }
                                        }
                                    }
                                }
                                ?>
                                <?php if ($photoPath): ?>
                                    <div class="text-center">
                                        <img src="<?= esc($photoPath) ?>" 
                                             alt="Profile Photo" 
                                             class="img-thumbnail rounded-circle mb-2"
                                             style="width: 150px; height: 150px; object-fit: cover; border: 3px solid var(--border-color);"
                                             onerror="this.onerror=null; this.src='data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' width=\'150\' height=\'150\'%3E%3Crect width=\'150\' height=\'150\' fill=\'%23f0f0f0\'/%3E%3Ctext x=\'50%25\' y=\'50%25\' text-anchor=\'middle\' dy=\'.3em\' fill=\'%23999\'%3EImage%3C/text%3E%3C/svg%3E';">
                                        <p class="small text-muted mb-0">Current Photo</p>
                                        <p class="small text-success mb-0 mt-1">
                                            <i class="bi bi-check-circle"></i> <?= esc($currentPhoto) ?>
                                        </p>
                                        <p class="small text-info mb-0 mt-1" style="font-size: 0.7rem; word-break: break-all;">
                                            <i class="bi bi-link-45deg"></i> <?= esc($photoPath) ?>
                                        </p>
                                    </div>
                                <?php else: ?>
                                    <div class="text-center border rounded p-4" style="background: var(--bg-light);">
                                        <i class="bi bi-person-circle" style="font-size: 5rem; color: var(--text-muted);"></i>
                                        <p class="small text-muted mb-0 mt-2">No photo uploaded</p>
                                        <?php if (!empty($currentPhoto)): ?>
                                            <p class="small text-danger mb-0 mt-1">
                                                <i class="bi bi-exclamation-triangle"></i> File not found: <?= esc($currentPhoto) ?>
                                            </p>
                                            <p class="small text-info mb-0 mt-1" style="font-size: 0.7rem;">
                                                Expected path: <?= esc(ROOTPATH . 'public/uploads/profile/' . $currentPhoto) ?>
                                            </p>
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="col-md-8">
                                <input type="file" 
                                       name="profile_photo" 
                                       class="form-control" 
                                       accept="image/jpeg,image/jpg,image/png,image/gif,image/webp"
                                       id="profilePhotoInput">
                                <small class="text-muted d-block mt-2">
                                    <i class="bi bi-info-circle"></i> 
                                    Format: JPG, PNG, GIF, WEBP. Max size: 2MB. Recommended: Square image (400x400px or larger)
                                </small>
                                <?php if ($photoPath): ?>
                                    <small class="text-muted d-block mt-1">
                                        <i class="bi bi-check-circle text-success"></i> 
                                        Upload new photo to replace current one
                                    </small>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">

                    <div class="mb-3">
                        <label class="form-label">Site Title</label>
                        <input type="text" name="site_title" class="form-control" value="<?= esc($settings['site_title']['value'] ?? '') ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Site Description</label>
                        <textarea name="site_description" class="form-control" rows="3"><?= esc($settings['site_description']['value'] ?? '') ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="<?= esc($settings['email']['value'] ?? '') ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Phone</label>
                        <input type="text" name="phone" class="form-control" value="<?= esc($settings['phone']['value'] ?? '') ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Facebook URL</label>
                        <input type="url" name="facebook_url" class="form-control" value="<?= esc($settings['facebook_url']['value'] ?? '') ?>" placeholder="https://facebook.com/...">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Twitter URL</label>
                        <input type="url" name="twitter_url" class="form-control" value="<?= esc($settings['twitter_url']['value'] ?? '') ?>" placeholder="https://twitter.com/...">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">LinkedIn URL</label>
                        <input type="url" name="linkedin_url" class="form-control" value="<?= esc($settings['linkedin_url']['value'] ?? '') ?>" placeholder="https://linkedin.com/in/...">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Instagram URL</label>
                        <input type="url" name="instagram_url" class="form-control" value="<?= esc($settings['instagram_url']['value'] ?? '') ?>" placeholder="https://instagram.com/...">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">GitHub URL</label>
                        <input type="url" name="github_url" class="form-control" value="<?= esc($settings['github_url']['value'] ?? '') ?>" placeholder="https://github.com/...">
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-2"></i>Simpan Pengaturan
                        </button>
                        <a href="<?= base_url('admin/dashboard') ?>" class="btn btn-secondary">
                            <i class="bi bi-x-circle me-2"></i>Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    #profilePhotoInput {
        cursor: pointer;
    }
    
    #profilePhotoInput:hover {
        border-color: var(--primary-color);
    }
    
    .img-thumbnail {
        transition: var(--transition);
    }
    
    .img-thumbnail:hover {
        transform: scale(1.05);
        box-shadow: var(--shadow-md);
    }
</style>

<script>
    // Preview image before upload
    document.getElementById('profilePhotoInput')?.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const preview = document.querySelector('.img-thumbnail, .border.rounded');
                if (preview) {
                    if (preview.tagName === 'IMG') {
                        preview.src = e.target.result;
                    } else {
                        // Replace placeholder with image
                        preview.innerHTML = `
                            <img src="${e.target.result}" 
                                 alt="Preview" 
                                 class="img-thumbnail rounded-circle mb-2"
                                 style="width: 150px; height: 150px; object-fit: cover; border: 3px solid var(--border-color);">
                            <p class="small text-muted mb-0">Preview</p>
                        `;
                    }
                }
            };
            reader.readAsDataURL(file);
        }
    });
</script>

<?= $this->endSection() ?>
