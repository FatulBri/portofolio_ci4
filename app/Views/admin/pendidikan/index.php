<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Education History</h2>
            <a href="<?= base_url('admin/pendidikan/create') ?>" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Tambah Data
            </a>
        </div>

        <!-- Search & Filter -->
        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" action="<?= base_url('admin/pendidikan') ?>" class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">Cari (Sekolah/Jenjang)</label>
                        <input type="text" name="search" class="form-control" value="<?= esc($search ?? '') ?>" placeholder="Cari...">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Filter Jenjang</label>
                        <select name="filter_jenjang" class="form-select">
                            <option value="">Semua</option>
                            <option value="SD" <?= ($filterJenjang ?? '') == 'SD' ? 'selected' : '' ?>>SD</option>
                            <option value="SMP" <?= ($filterJenjang ?? '') == 'SMP' ? 'selected' : '' ?>>SMP</option>
                            <option value="SMA" <?= ($filterJenjang ?? '') == 'SMA' ? 'selected' : '' ?>>SMA</option>
                            <option value="S1" <?= ($filterJenjang ?? '') == 'S1' ? 'selected' : '' ?>>S1</option>
                            <option value="S2" <?= ($filterJenjang ?? '') == 'S2' ? 'selected' : '' ?>>S2</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Sort By</label>
                        <select name="sort_by" class="form-select">
                            <option value="tahun_masuk" <?= ($sortBy ?? 'tahun_masuk') == 'tahun_masuk' ? 'selected' : '' ?>>Tahun Masuk</option>
                            <option value="jenjang" <?= ($sortBy ?? '') == 'jenjang' ? 'selected' : '' ?>>Jenjang</option>
                            <option value="nama_sekolah" <?= ($sortBy ?? '') == 'nama_sekolah' ? 'selected' : '' ?>>Nama Sekolah</option>
                            <option value="tahun_lulus" <?= ($sortBy ?? '') == 'tahun_lulus' ? 'selected' : '' ?>>Tahun Lulus</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Order</label>
                        <select name="sort_order" class="form-select">
                            <option value="ASC" <?= ($sortOrder ?? 'DESC') == 'ASC' ? 'selected' : '' ?>>ASC</option>
                            <option value="DESC" <?= ($sortOrder ?? 'DESC') == 'DESC' ? 'selected' : '' ?>>DESC</option>
                        </select>
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Data Table -->
        <div class="card">
            <div class="card-body">
                <?php if (empty($pendidikan)): ?>
                    <p class="text-center text-muted">Tidak ada data pendidikan</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Jenjang</th>
                                    <th>Nama Sekolah</th>
                                    <th>Tahun Masuk</th>
                                    <th>Tahun Lulus</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no = 1 + (($pager->getCurrentPage('default') - 1) * 10); ?>
                                <?php foreach ($pendidikan as $item): ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td><?= esc($item['jenjang']) ?></td>
                                        <td><?= esc($item['nama_sekolah']) ?></td>
                                        <td><?= esc($item['tahun_masuk']) ?></td>
                                        <td><?= esc($item['tahun_lulus']) ?></td>
                                        <td>
                                            <a href="<?= base_url('admin/pendidikan/edit/' . $item['id']) ?>" class="btn btn-sm btn-warning">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <a href="<?= base_url('admin/pendidikan/delete/' . $item['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus data?')">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="mt-3">
                        <?= $pager->links('default', 'default_full') ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
