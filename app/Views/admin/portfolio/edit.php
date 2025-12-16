<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header">
                <h4>Edit Portfolio</h4>
            </div>
            <div class="card-body">
                <?php if (session()->getFlashdata('errors')): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            <?php foreach (session()->getFlashdata('errors') as $error): ?>
                                <li><?= $error ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form action="<?= base_url('admin/portfolio/update/' . $portfolio['id']) ?>" method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label">Nama Project <span class="text-danger">*</span></label>
                        <input type="text" name="nama_project" class="form-control" value="<?= old('nama_project', $portfolio['nama_project']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" rows="4"><?= old('deskripsi', $portfolio['deskripsi']) ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Teknologi yang Digunakan (pisahkan dengan koma)</label>
                        <input type="text" name="teknologi_digunakan" class="form-control" value="<?= old('teknologi_digunakan', $portfolio['teknologi_digunakan']) ?>" placeholder="PHP, MySQL, Bootstrap, dll">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Link Demo</label>
                        <input type="url" name="link_demo" class="form-control" value="<?= old('link_demo', $portfolio['link_demo']) ?>" placeholder="https://...">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Link GitHub</label>
                        <input type="url" name="link_github" class="form-control" value="<?= old('link_github', $portfolio['link_github']) ?>" placeholder="https://github.com/...">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Screenshot</label>
                        <?php if ($portfolio['screenshot']): ?>
                            <div class="mb-2">
                                <img src="<?= base_url('uploads/portfolio/' . urlencode($portfolio['screenshot'])) ?>" 
                                     alt="Current screenshot" 
                                     style="max-width: 200px; height: auto;" 
                                     class="img-thumbnail">
                                <br>
                                <small class="text-muted">File saat ini: <?= esc($portfolio['screenshot']) ?></small>
                            </div>
                        <?php endif; ?>
                        <input type="file" name="screenshot" class="form-control" accept="image/*">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kategori <span class="text-danger">*</span></label>
                        <select name="kategori" class="form-select" required>
                            <option value="">Pilih Kategori</option>
                            <option value="Web App" <?= old('kategori', $portfolio['kategori']) == 'Web App' ? 'selected' : '' ?>>Web App</option>
                            <option value="Mobile App" <?= old('kategori', $portfolio['kategori']) == 'Mobile App' ? 'selected' : '' ?>>Mobile App</option>
                            <option value="Design" <?= old('kategori', $portfolio['kategori']) == 'Design' ? 'selected' : '' ?>>Design</option>
                            <option value="Desktop App" <?= old('kategori', $portfolio['kategori']) == 'Desktop App' ? 'selected' : '' ?>>Desktop App</option>
                            <option value="Other" <?= old('kategori', $portfolio['kategori']) == 'Other' ? 'selected' : '' ?>>Other</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tahun Pembuatan</label>
                        <input type="number" name="tahun_pembuatan" class="form-control" value="<?= old('tahun_pembuatan', $portfolio['tahun_pembuatan']) ?>" min="2000" max="<?= date('Y') ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status <span class="text-danger">*</span></label>
                        <select name="status" class="form-select" required>
                            <option value="Completed" <?= old('status', $portfolio['status']) == 'Completed' ? 'selected' : '' ?>>Completed</option>
                            <option value="In Progress" <?= old('status', $portfolio['status']) == 'In Progress' ? 'selected' : '' ?>>In Progress</option>
                            <option value="On Hold" <?= old('status', $portfolio['status']) == 'On Hold' ? 'selected' : '' ?>>On Hold</option>
                        </select>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Update</button>
                        <a href="<?= base_url('admin/portfolio') ?>" class="btn btn-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
