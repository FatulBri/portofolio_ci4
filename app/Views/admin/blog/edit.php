<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-md-10 mx-auto">
        <div class="card">
            <div class="card-header">
                <h4>Edit Artikel</h4>
            </div>
            <div class="card-body">
                <form action="<?= base_url('admin/blog/update/' . $blog['id']) ?>" method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label">Judul <span class="text-danger">*</span></label>
                        <input type="text" name="judul" class="form-control" value="<?= old('judul', $blog['judul']) ?>" required>
                        <small class="text-muted">Slug: <?= esc($blog['slug']) ?></small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Konten <span class="text-danger">*</span></label>
                        <textarea name="konten" class="form-control" rows="15" required><?= old('konten', $blog['konten']) ?></textarea>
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
                        <?php if ($blog['thumbnail']): ?>
                            <div class="mb-2">
                                <img src="<?= base_url('uploads/blog/' . urlencode($blog['thumbnail'])) ?>" 
                                     alt="Current thumbnail" 
                                     style="max-width: 200px; height: auto;" 
                                     class="img-thumbnail">
                                <br>
                                <small class="text-muted">File saat ini: <?= esc($blog['thumbnail']) ?></small>
                            </div>
                        <?php endif; ?>
                        <input type="file" name="thumbnail" class="form-control" accept="image/*">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kategori <span class="text-danger">*</span></label>
                        <select name="kategori" class="form-select" required>
                            <option value="">Pilih Kategori</option>
                            <option value="Tutorial" <?= old('kategori', $blog['kategori']) == 'Tutorial' ? 'selected' : '' ?>>Tutorial</option>
                            <option value="Tips" <?= old('kategori', $blog['kategori']) == 'Tips' ? 'selected' : '' ?>>Tips</option>
                            <option value="News" <?= old('kategori', $blog['kategori']) == 'News' ? 'selected' : '' ?>>News</option>
                            <option value="Review" <?= old('kategori', $blog['kategori']) == 'Review' ? 'selected' : '' ?>>Review</option>
                            <option value="Other" <?= old('kategori', $blog['kategori']) == 'Other' ? 'selected' : '' ?>>Other</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status <span class="text-danger">*</span></label>
                        <select name="status" class="form-select" required>
                            <option value="Draft" <?= old('status', $blog['status']) == 'Draft' ? 'selected' : '' ?>>Draft</option>
                            <option value="Published" <?= old('status', $blog['status']) == 'Published' ? 'selected' : '' ?>>Published</option>
                        </select>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Update</button>
                        <a href="<?= base_url('admin/blog') ?>" class="btn btn-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
