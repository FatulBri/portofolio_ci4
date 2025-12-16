<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<!-- Page Header -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1"><i class="bi bi-plus-circle me-2"></i>Tambah Artikel</h2>
        <p class="text-muted mb-0">Buat artikel blog baru</p>
    </div>
    <a href="<?= base_url('admin/blog') ?>" class="btn btn-secondary">
        <i class="bi bi-arrow-left me-2"></i>Kembali
    </a>
</div>

<div class="row">
    <div class="col-lg-10 mx-auto">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0 fw-semibold">Form Tambah Artikel</h5>
            </div>
            <div class="card-body">
                <form action="<?= base_url('admin/blog/store') ?>" method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label">Judul <span class="text-danger">*</span></label>
                        <input type="text" name="judul" class="form-control" value="<?= old('judul') ?>" required>
                        <small class="text-muted">Slug akan dibuat otomatis dari judul</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Konten <span class="text-danger">*</span></label>
                        <textarea name="konten" class="form-control" rows="15" required placeholder="Tulis konten artikel di sini..."><?= old('konten') ?></textarea>
                        <small class="text-muted">
                            <strong>Format Konten:</strong><br>
                            • Baris kosong = paragraf baru<br>
                            • Tanda "-" di awal baris = bullet list (contoh: - Item 1)<br>
                            • Tanda "1." "2." "3." = numbered list (contoh: 1. Item pertama)<br>
                            • Jangan gunakan HTML, tulis plain text saja
                        </small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Thumbnail</label>
                        <input type="file" name="thumbnail" class="form-control" accept="image/*">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kategori <span class="text-danger">*</span></label>
                        <select name="kategori" class="form-select" required>
                            <option value="">Pilih Kategori</option>
                            <option value="Tutorial" <?= old('kategori') == 'Tutorial' ? 'selected' : '' ?>>Tutorial</option>
                            <option value="Tips" <?= old('kategori') == 'Tips' ? 'selected' : '' ?>>Tips</option>
                            <option value="News" <?= old('kategori') == 'News' ? 'selected' : '' ?>>News</option>
                            <option value="Review" <?= old('kategori') == 'Review' ? 'selected' : '' ?>>Review</option>
                            <option value="Other" <?= old('kategori') == 'Other' ? 'selected' : '' ?>>Other</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status <span class="text-danger">*</span></label>
                        <select name="status" class="form-select" required>
                            <option value="Draft" <?= old('status') == 'Draft' ? 'selected' : '' ?>>Draft</option>
                            <option value="Published" <?= old('status') == 'Published' ? 'selected' : '' ?>>Published</option>
                        </select>
                    </div>
                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle me-2"></i>Simpan Artikel
                        </button>
                        <a href="<?= base_url('admin/blog') ?>" class="btn btn-secondary">
                            <i class="bi bi-x-circle me-2"></i>Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
