<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header">
                <h4>Edit Aktivitas Harian</h4>
            </div>
            <div class="card-body">
                <form action="<?= base_url('admin/aktivitas/update/' . $aktivitas['id']) ?>" method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label">Tanggal <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal" class="form-control" value="<?= old('tanggal', $aktivitas['tanggal']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jam <span class="text-danger">*</span></label>
                        <input type="time" name="jam" class="form-control" value="<?= old('jam', $aktivitas['jam']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nama Aktivitas <span class="text-danger">*</span></label>
                        <input type="text" name="nama_aktivitas" class="form-control" value="<?= old('nama_aktivitas', $aktivitas['nama_aktivitas']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Media (Foto/Video)</label>
                        <?php if ($aktivitas['media']): ?>
                            <div class="mb-2">
                                <small class="text-muted">File saat ini: <?= esc($aktivitas['media']) ?></small>
                            </div>
                        <?php endif; ?>
                        <input type="file" name="media" class="form-control" accept="image/*,video/*">
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Update</button>
                        <a href="<?= base_url('admin/aktivitas') ?>" class="btn btn-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
