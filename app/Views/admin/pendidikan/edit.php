<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header">
                <h4>Edit Riwayat Pendidikan</h4>
            </div>
            <div class="card-body">
                <form action="<?= base_url('admin/pendidikan/update/' . $pendidikan['id']) ?>" method="POST">
                    <div class="mb-3">
                        <label class="form-label">Jenjang <span class="text-danger">*</span></label>
                        <select name="jenjang" class="form-select" required>
                            <option value="">Pilih Jenjang</option>
                            <option value="SD" <?= old('jenjang', $pendidikan['jenjang']) == 'SD' ? 'selected' : '' ?>>SD</option>
                            <option value="SMP" <?= old('jenjang', $pendidikan['jenjang']) == 'SMP' ? 'selected' : '' ?>>SMP</option>
                            <option value="SMA" <?= old('jenjang', $pendidikan['jenjang']) == 'SMA' ? 'selected' : '' ?>>SMA</option>
                            <option value="S1" <?= old('jenjang', $pendidikan['jenjang']) == 'S1' ? 'selected' : '' ?>>S1</option>
                            <option value="S2" <?= old('jenjang', $pendidikan['jenjang']) == 'S2' ? 'selected' : '' ?>>S2</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nama Sekolah <span class="text-danger">*</span></label>
                        <input type="text" name="nama_sekolah" class="form-control" value="<?= old('nama_sekolah', $pendidikan['nama_sekolah']) ?>" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tahun Masuk <span class="text-danger">*</span></label>
                            <input type="number" name="tahun_masuk" class="form-control" value="<?= old('tahun_masuk', $pendidikan['tahun_masuk']) ?>" min="1900" max="2100" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tahun Lulus <span class="text-danger">*</span></label>
                            <input type="number" name="tahun_lulus" class="form-control" value="<?= old('tahun_lulus', $pendidikan['tahun_lulus']) ?>" min="1900" max="2100" required>
                        </div>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Update</button>
                        <a href="<?= base_url('admin/pendidikan') ?>" class="btn btn-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
