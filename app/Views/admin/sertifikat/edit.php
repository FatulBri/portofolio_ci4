<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header">
                <h4>Edit Sertifikat</h4>
            </div>
            <div class="card-body">
                <form action="<?= base_url('admin/sertifikat/update/' . $sertifikat['id']) ?>" method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label">Nama Sertifikat <span class="text-danger">*</span></label>
                        <input type="text" name="nama_sertifikat" class="form-control" value="<?= old('nama_sertifikat', $sertifikat['nama_sertifikat']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Penerbit <span class="text-danger">*</span></label>
                        <input type="text" name="penerbit" class="form-control" value="<?= old('penerbit', $sertifikat['penerbit']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tanggal Diterbitkan <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal_diterbitkan" class="form-control" value="<?= old('tanggal_diterbitkan', $sertifikat['tanggal_diterbitkan']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tanggal Berlaku</label>
                        <input type="date" name="tanggal_berlaku" class="form-control" value="<?= old('tanggal_berlaku', $sertifikat['tanggal_berlaku']) ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nomor Sertifikat</label>
                        <input type="text" name="nomor_sertifikat" class="form-control" value="<?= old('nomor_sertifikat', $sertifikat['nomor_sertifikat']) ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">File Sertifikat</label>
                        <?php if ($sertifikat['file_sertifikat']): ?>
                            <div class="mb-2">
                                <small class="text-muted">File saat ini: <?= esc($sertifikat['file_sertifikat']) ?></small>
                            </div>
                        <?php endif; ?>
                        <input type="file" name="file_sertifikat" class="form-control" accept="image/*,.pdf">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kategori <span class="text-danger">*</span></label>
                        <select name="kategori" class="form-select" required>
                            <option value="">Pilih Kategori</option>
                            <option value="Programming" <?= old('kategori', $sertifikat['kategori']) == 'Programming' ? 'selected' : '' ?>>Programming</option>
                            <option value="Design" <?= old('kategori', $sertifikat['kategori']) == 'Design' ? 'selected' : '' ?>>Design</option>
                            <option value="Language" <?= old('kategori', $sertifikat['kategori']) == 'Language' ? 'selected' : '' ?>>Language</option>
                            <option value="Other" <?= old('kategori', $sertifikat['kategori']) == 'Other' ? 'selected' : '' ?>>Other</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Link Verifikasi</label>
                        <input type="url" name="link_verifikasi" class="form-control" value="<?= old('link_verifikasi', $sertifikat['link_verifikasi']) ?>" placeholder="https://...">
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Update</button>
                        <a href="<?= base_url('admin/sertifikat') ?>" class="btn btn-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
