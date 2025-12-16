<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<!-- Page Header -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1"><i class="bi bi-plus-circle me-2"></i>Tambah Aktivitas</h2>
        <p class="text-muted mb-0">Tambah aktivitas harian baru</p>
    </div>
    <a href="<?= base_url('admin/aktivitas') ?>" class="btn btn-secondary">
        <i class="bi bi-arrow-left me-2"></i>Kembali
    </a>
</div>

<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0 fw-semibold">Form Tambah Aktivitas</h5>
            </div>
            <div class="card-body">
                <form action="<?= base_url('admin/aktivitas/store') ?>" method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label">Tanggal <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal" class="form-control" value="<?= old('tanggal') ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jam <span class="text-danger">*</span></label>
                        <input type="time" name="jam" class="form-control" value="<?= old('jam') ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nama Aktivitas <span class="text-danger">*</span></label>
                        <input type="text" name="nama_aktivitas" class="form-control" value="<?= old('nama_aktivitas') ?>" 
                               placeholder="Masukkan nama aktivitas" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Media (Foto/Video)</label>
                        <input type="file" name="media" class="form-control" accept="image/*,video/*">
                        <small class="text-muted">Format: JPG, PNG, GIF, MP4, AVI (Maks: 10MB)</small>
                    </div>
                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle me-2"></i>Simpan
                        </button>
                        <a href="<?= base_url('admin/aktivitas') ?>" class="btn btn-secondary">
                            <i class="bi bi-x-circle me-2"></i>Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
