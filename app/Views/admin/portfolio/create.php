<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<!-- Page Header -->
<div class="page-header">
    <div>
        <h2 class="mb-1"><i class="bi bi-plus-circle me-2"></i>Tambah Portfolio</h2>
        <p class="text-muted mb-0">Tambah data portfolio baru</p>
    </div>
</div>

<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0 fw-semibold"><i class="bi bi-file-earmark-plus me-2"></i>Form Tambah Portfolio</h5>
            </div>
            <div class="card-body">
                <?php if (session()->getFlashdata('errors')): ?>
                    <div class="alert alert-danger">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        <strong>Terjadi kesalahan:</strong>
                        <ul class="mb-0 mt-2">
                            <?php foreach (session()->getFlashdata('errors') as $error): ?>
                                <li><?= $error ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form action="<?= base_url('admin/portfolio/store') ?>" method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label">Nama Project <span class="text-danger">*</span></label>
                        <input type="text" name="nama_project" class="form-control" value="<?= old('nama_project') ?>" placeholder="Masukkan nama project" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" rows="4" placeholder="Masukkan deskripsi project"><?= old('deskripsi') ?></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Teknologi yang Digunakan</label>
                        <input type="text" name="teknologi_digunakan" class="form-control" value="<?= old('teknologi_digunakan') ?>" placeholder="Contoh: PHP, MySQL, Bootstrap, JavaScript">
                        <small class="text-muted">Pisahkan dengan koma</small>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Link Demo</label>
                            <input type="url" name="link_demo" class="form-control" value="<?= old('link_demo') ?>" placeholder="https://example.com">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Link GitHub</label>
                            <input type="url" name="link_github" class="form-control" value="<?= old('link_github') ?>" placeholder="https://github.com/username/repo">
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Screenshot</label>
                        <input type="file" name="screenshot" class="form-control" accept="image/*">
                        <small class="text-muted">Format: JPG, PNG, GIF (Max: 2MB)</small>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Kategori <span class="text-danger">*</span></label>
                            <select name="kategori" class="form-select" required>
                                <option value="">Pilih Kategori</option>
                                <option value="Web App" <?= old('kategori') == 'Web App' ? 'selected' : '' ?>>Web App</option>
                                <option value="Mobile App" <?= old('kategori') == 'Mobile App' ? 'selected' : '' ?>>Mobile App</option>
                                <option value="Design" <?= old('kategori') == 'Design' ? 'selected' : '' ?>>Design</option>
                                <option value="Desktop App" <?= old('kategori') == 'Desktop App' ? 'selected' : '' ?>>Desktop App</option>
                                <option value="Other" <?= old('kategori') == 'Other' ? 'selected' : '' ?>>Other</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tahun Pembuatan</label>
                            <input type="number" name="tahun_pembuatan" class="form-control" value="<?= old('tahun_pembuatan') ?>" min="2000" max="<?= date('Y') ?>" placeholder="<?= date('Y') ?>">
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Status <span class="text-danger">*</span></label>
                        <select name="status" class="form-select" required>
                            <option value="Completed" <?= old('status') == 'Completed' ? 'selected' : '' ?>>Completed</option>
                            <option value="In Progress" <?= old('status') == 'In Progress' ? 'selected' : '' ?>>In Progress</option>
                            <option value="On Hold" <?= old('status') == 'On Hold' ? 'selected' : '' ?>>On Hold</option>
                        </select>
                    </div>
                    
                    <div class="d-flex gap-2 pt-3 border-top">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle me-2"></i>Simpan
                        </button>
                        <a href="<?= base_url('admin/portfolio') ?>" class="btn btn-secondary">
                            <i class="bi bi-x-circle me-2"></i>Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
