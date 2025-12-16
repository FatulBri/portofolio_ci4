<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-md-10 mx-auto">
        <div class="card">
            <div class="card-header">
                <h4>Edit Biodata CV</h4>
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

                <form action="<?= base_url('admin/biodata-cv/update/' . $biodata['id']) ?>" method="POST">
                    <!-- Informasi Pribadi -->
                    <h5 class="border-bottom pb-2 mb-3">Informasi Pribadi</h5>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" name="nama_lengkap" class="form-control" value="<?= old('nama_lengkap', $biodata['nama_lengkap']) ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">No. Telepon</label>
                            <input type="text" name="no_telepon" class="form-control" value="<?= old('no_telepon', $biodata['no_telepon'] ?? '') ?>">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" value="<?= old('email', $biodata['email'] ?? '') ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Domisili</label>
                            <input type="text" name="domisili" class="form-control" value="<?= old('domisili', $biodata['domisili'] ?? '') ?>">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">LinkedIn</label>
                            <input type="url" name="linkedin" class="form-control" value="<?= old('linkedin', $biodata['linkedin'] ?? '') ?>" placeholder="https://linkedin.com/in/...">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Portofolio</label>
                            <input type="url" name="portofolio" class="form-control" value="<?= old('portofolio', $biodata['portofolio'] ?? '') ?>" placeholder="https://...">
                        </div>
                    </div>

                    <!-- Ringkasan Profesional -->
                    <h5 class="border-bottom pb-2 mb-3 mt-4">Ringkasan Profesional</h5>
                    <div class="mb-3">
                        <label class="form-label">Ringkasan Profil</label>
                        <textarea name="ringkasan_profil" class="form-control" rows="4"><?= old('ringkasan_profil', $biodata['ringkasan_profil'] ?? '') ?></textarea>
                    </div>

                    <!-- Pengalaman Kerja -->
                    <h5 class="border-bottom pb-2 mb-3 mt-4">Pengalaman Kerja</h5>
                    <div id="pengalaman-container">
                        <?php if (empty($pengalaman)): ?>
                            <div class="pengalaman-item border p-3 mb-3">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Nama Perusahaan</label>
                                        <input type="text" name="pengalaman[0][nama_perusahaan]" class="form-control">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Jabatan</label>
                                        <input type="text" name="pengalaman[0][jabatan]" class="form-control">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Periode Mulai</label>
                                        <input type="date" name="pengalaman[0][periode_mulai]" class="form-control">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Periode Selesai</label>
                                        <input type="date" name="pengalaman[0][periode_selesai]" class="form-control">
                                        <small class="text-muted">Kosongkan jika masih bekerja</small>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Deskripsi Pekerjaan</label>
                                    <textarea name="pengalaman[0][deskripsi_pekerjaan]" class="form-control" rows="3"></textarea>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Pencapaian (Opsional)</label>
                                    <textarea name="pengalaman[0][pencapaian]" class="form-control" rows="2"></textarea>
                                </div>
                            </div>
                        <?php else: ?>
                            <?php foreach ($pengalaman as $index => $exp): ?>
                                <div class="pengalaman-item border p-3 mb-3">
                                    <?php if ($index > 0): ?>
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <strong>Pengalaman Kerja <?= $index + 1 ?></strong>
                                            <button type="button" class="btn btn-sm btn-danger" onclick="this.closest('.pengalaman-item').remove()">
                                                <i class="bi bi-trash"></i> Hapus
                                            </button>
                                        </div>
                                    <?php endif; ?>
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Nama Perusahaan</label>
                                            <input type="text" name="pengalaman[<?= $index ?>][nama_perusahaan]" class="form-control" value="<?= esc($exp['nama_perusahaan']) ?>">
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Jabatan</label>
                                            <input type="text" name="pengalaman[<?= $index ?>][jabatan]" class="form-control" value="<?= esc($exp['jabatan'] ?? '') ?>">
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Periode Mulai</label>
                                            <input type="date" name="pengalaman[<?= $index ?>][periode_mulai]" class="form-control" value="<?= $exp['periode_mulai'] ?? '' ?>">
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Periode Selesai</label>
                                            <input type="date" name="pengalaman[<?= $index ?>][periode_selesai]" class="form-control" value="<?= $exp['periode_selesai'] ?? '' ?>">
                                            <small class="text-muted">Kosongkan jika masih bekerja</small>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Deskripsi Pekerjaan</label>
                                        <textarea name="pengalaman[<?= $index ?>][deskripsi_pekerjaan]" class="form-control" rows="3"><?= esc($exp['deskripsi_pekerjaan'] ?? '') ?></textarea>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Pencapaian (Opsional)</label>
                                        <textarea name="pengalaman[<?= $index ?>][pencapaian]" class="form-control" rows="2"><?= esc($exp['pencapaian'] ?? '') ?></textarea>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                    <button type="button" class="btn btn-sm btn-secondary mb-3" onclick="addPengalaman()">
                        <i class="bi bi-plus"></i> Tambah Pengalaman
                    </button>

                    <!-- Pendidikan -->
                    <h5 class="border-bottom pb-2 mb-3 mt-4">Pendidikan</h5>
                    <div id="pendidikan-container">
                        <?php if (empty($pendidikan)): ?>
                            <div class="pendidikan-item border p-3 mb-3">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Nama Institusi</label>
                                        <input type="text" name="pendidikan[0][nama_institusi]" class="form-control">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Jenjang</label>
                                        <select name="pendidikan[0][jenjang]" class="form-select">
                                            <option value="">Pilih</option>
                                            <option value="SD">SD</option>
                                            <option value="SMP">SMP</option>
                                            <option value="SMA">SMA</option>
                                            <option value="D3">D3</option>
                                            <option value="S1">S1</option>
                                            <option value="S2">S2</option>
                                            <option value="S3">S3</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Jurusan</label>
                                        <input type="text" name="pendidikan[0][jurusan]" class="form-control">
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <label class="form-label">Tahun Lulus</label>
                                        <input type="number" name="pendidikan[0][tahun_lulus]" class="form-control" min="1950" max="2099">
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <label class="form-label">IPK</label>
                                        <input type="number" name="pendidikan[0][ipk]" class="form-control" step="0.01" min="0" max="4">
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Penghargaan (Opsional)</label>
                                    <textarea name="pendidikan[0][penghargaan]" class="form-control" rows="2"></textarea>
                                </div>
                            </div>
                        <?php else: ?>
                            <?php foreach ($pendidikan as $index => $edu): ?>
                                <div class="pendidikan-item border p-3 mb-3">
                                    <?php if ($index > 0): ?>
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <strong>Pendidikan <?= $index + 1 ?></strong>
                                            <button type="button" class="btn btn-sm btn-danger" onclick="this.closest('.pendidikan-item').remove()">
                                                <i class="bi bi-trash"></i> Hapus
                                            </button>
                                        </div>
                                    <?php endif; ?>
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Nama Institusi</label>
                                            <input type="text" name="pendidikan[<?= $index ?>][nama_institusi]" class="form-control" value="<?= esc($edu['nama_institusi']) ?>">
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Jenjang</label>
                                            <select name="pendidikan[<?= $index ?>][jenjang]" class="form-select">
                                                <option value="">Pilih</option>
                                                <option value="SD" <?= ($edu['jenjang'] ?? '') == 'SD' ? 'selected' : '' ?>>SD</option>
                                                <option value="SMP" <?= ($edu['jenjang'] ?? '') == 'SMP' ? 'selected' : '' ?>>SMP</option>
                                                <option value="SMA" <?= ($edu['jenjang'] ?? '') == 'SMA' ? 'selected' : '' ?>>SMA</option>
                                                <option value="D3" <?= ($edu['jenjang'] ?? '') == 'D3' ? 'selected' : '' ?>>D3</option>
                                                <option value="S1" <?= ($edu['jenjang'] ?? '') == 'S1' ? 'selected' : '' ?>>S1</option>
                                                <option value="S2" <?= ($edu['jenjang'] ?? '') == 'S2' ? 'selected' : '' ?>>S2</option>
                                                <option value="S3" <?= ($edu['jenjang'] ?? '') == 'S3' ? 'selected' : '' ?>>S3</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Jurusan</label>
                                            <input type="text" name="pendidikan[<?= $index ?>][jurusan]" class="form-control" value="<?= esc($edu['jurusan'] ?? '') ?>">
                                        </div>
                                        <div class="col-md-3 mb-3">
                                            <label class="form-label">Tahun Lulus</label>
                                            <input type="number" name="pendidikan[<?= $index ?>][tahun_lulus]" class="form-control" min="1950" max="2099" value="<?= $edu['tahun_lulus'] ?? '' ?>">
                                        </div>
                                        <div class="col-md-3 mb-3">
                                            <label class="form-label">IPK</label>
                                            <input type="number" name="pendidikan[<?= $index ?>][ipk]" class="form-control" step="0.01" min="0" max="4" value="<?= $edu['ipk'] ?? '' ?>">
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Penghargaan (Opsional)</label>
                                        <textarea name="pendidikan[<?= $index ?>][penghargaan]" class="form-control" rows="2"><?= esc($edu['penghargaan'] ?? '') ?></textarea>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                    <button type="button" class="btn btn-sm btn-secondary mb-3" onclick="addPendidikan()">
                        <i class="bi bi-plus"></i> Tambah Pendidikan
                    </button>

                    <!-- Keterampilan -->
                    <h5 class="border-bottom pb-2 mb-3 mt-4">Keterampilan</h5>
                    <div class="mb-3">
                        <label class="form-label">Hard Skills</label>
                        <textarea name="hard_skills" class="form-control" rows="2"><?= old('hard_skills', $biodata['hard_skills'] ?? '') ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Soft Skills</label>
                        <textarea name="soft_skills" class="form-control" rows="2"><?= old('soft_skills', $biodata['soft_skills'] ?? '') ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Bahasa</label>
                        <textarea name="bahasa" class="form-control" rows="2"><?= old('bahasa', $biodata['bahasa'] ?? '') ?></textarea>
                    </div>

                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary">Update</button>
                        <a href="<?= base_url('admin/biodata-cv') ?>" class="btn btn-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
let pengalamanIndex = <?= count($pengalaman ?? []) ?>;
let pendidikanIndex = <?= count($pendidikan ?? []) ?>;

function addPengalaman() {
    const container = document.getElementById('pengalaman-container');
    const newItem = document.createElement('div');
    newItem.className = 'pengalaman-item border p-3 mb-3';
    newItem.innerHTML = `
        <div class="d-flex justify-content-between align-items-center mb-2">
            <strong>Pengalaman Kerja ${pengalamanIndex + 1}</strong>
            <button type="button" class="btn btn-sm btn-danger" onclick="this.closest('.pengalaman-item').remove()">
                <i class="bi bi-trash"></i> Hapus
            </button>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Nama Perusahaan</label>
                <input type="text" name="pengalaman[${pengalamanIndex}][nama_perusahaan]" class="form-control">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Jabatan</label>
                <input type="text" name="pengalaman[${pengalamanIndex}][jabatan]" class="form-control">
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Periode Mulai</label>
                <input type="date" name="pengalaman[${pengalamanIndex}][periode_mulai]" class="form-control">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Periode Selesai</label>
                <input type="date" name="pengalaman[${pengalamanIndex}][periode_selesai]" class="form-control">
                <small class="text-muted">Kosongkan jika masih bekerja</small>
            </div>
        </div>
        <div class="mb-3">
            <label class="form-label">Deskripsi Pekerjaan</label>
            <textarea name="pengalaman[${pengalamanIndex}][deskripsi_pekerjaan]" class="form-control" rows="3"></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Pencapaian (Opsional)</label>
            <textarea name="pengalaman[${pengalamanIndex}][pencapaian]" class="form-control" rows="2"></textarea>
        </div>
    `;
    container.appendChild(newItem);
    pengalamanIndex++;
}

function addPendidikan() {
    const container = document.getElementById('pendidikan-container');
    const newItem = document.createElement('div');
    newItem.className = 'pendidikan-item border p-3 mb-3';
    newItem.innerHTML = `
        <div class="d-flex justify-content-between align-items-center mb-2">
            <strong>Pendidikan ${pendidikanIndex + 1}</strong>
            <button type="button" class="btn btn-sm btn-danger" onclick="this.closest('.pendidikan-item').remove()">
                <i class="bi bi-trash"></i> Hapus
            </button>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Nama Institusi</label>
                <input type="text" name="pendidikan[${pendidikanIndex}][nama_institusi]" class="form-control">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Jenjang</label>
                <select name="pendidikan[${pendidikanIndex}][jenjang]" class="form-select">
                    <option value="">Pilih</option>
                    <option value="SD">SD</option>
                    <option value="SMP">SMP</option>
                    <option value="SMA">SMA</option>
                    <option value="D3">D3</option>
                    <option value="S1">S1</option>
                    <option value="S2">S2</option>
                    <option value="S3">S3</option>
                </select>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Jurusan</label>
                <input type="text" name="pendidikan[${pendidikanIndex}][jurusan]" class="form-control">
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label">Tahun Lulus</label>
                <input type="number" name="pendidikan[${pendidikanIndex}][tahun_lulus]" class="form-control" min="1950" max="2099">
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label">IPK</label>
                <input type="number" name="pendidikan[${pendidikanIndex}][ipk]" class="form-control" step="0.01" min="0" max="4">
            </div>
        </div>
        <div class="mb-3">
            <label class="form-label">Penghargaan (Opsional)</label>
            <textarea name="pendidikan[${pendidikanIndex}][penghargaan]" class="form-control" rows="2"></textarea>
        </div>
    `;
    container.appendChild(newItem);
    pendidikanIndex++;
}
</script>
<?= $this->endSection() ?>
