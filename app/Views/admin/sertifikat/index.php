<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Certificates</h2>
            <a href="<?= base_url('admin/sertifikat/create') ?>" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Tambah Data
            </a>
        </div>

        <!-- Search & Filter -->
        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" action="<?= base_url('admin/sertifikat') ?>" class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Cari Sertifikat</label>
                        <input type="text" name="search" class="form-control" value="<?= esc($search ?? '') ?>" placeholder="Nama sertifikat, penerbit...">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Filter Kategori</label>
                        <select name="filter_kategori" class="form-select">
                            <option value="">Semua Kategori</option>
                            <?php foreach ($kategoriList as $kat): ?>
                                <option value="<?= esc($kat['kategori']) ?>" <?= ($filterKategori ?? '') == $kat['kategori'] ? 'selected' : '' ?>>
                                    <?= esc($kat['kategori']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Sort By</label>
                        <select name="sort_by" class="form-select">
                            <option value="tanggal_diterbitkan" <?= ($sortBy ?? 'tanggal_diterbitkan') == 'tanggal_diterbitkan' ? 'selected' : '' ?>>Tanggal</option>
                            <option value="nama_sertifikat" <?= ($sortBy ?? '') == 'nama_sertifikat' ? 'selected' : '' ?>>Nama</option>
                            <option value="penerbit" <?= ($sortBy ?? '') == 'penerbit' ? 'selected' : '' ?>>Penerbit</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Order</label>
                        <select name="sort_order" class="form-select">
                            <option value="DESC" <?= ($sortOrder ?? 'DESC') == 'DESC' ? 'selected' : '' ?>>DESC</option>
                            <option value="ASC" <?= ($sortOrder ?? 'DESC') == 'ASC' ? 'selected' : '' ?>>ASC</option>
                        </select>
                    </div>
                    <div class="col-md-1 d-flex align-items-end">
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
                <?php if (empty($sertifikat)): ?>
                    <p class="text-center text-muted">Tidak ada data sertifikat</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Sertifikat</th>
                                    <th>Penerbit</th>
                                    <th>Tanggal</th>
                                    <th>Kategori</th>
                                    <th>File</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no = 1 + (($pager->getCurrentPage('default') - 1) * 10); ?>
                                <?php foreach ($sertifikat as $item): ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td><?= esc($item['nama_sertifikat']) ?></td>
                                        <td><?= esc($item['penerbit']) ?></td>
                                        <td><?= date('d/m/Y', strtotime($item['tanggal_diterbitkan'])) ?></td>
                                        <td><span class="badge bg-info"><?= esc($item['kategori']) ?></span></td>
                                        <td>
                                            <?php if ($item['file_sertifikat']): ?>
                                                <a href="<?= base_url('uploads/sertifikat/' . urlencode($item['file_sertifikat'])) ?>" target="_blank" class="btn btn-sm btn-info">
                                                    <i class="bi bi-file-earmark-pdf"></i>
                                                </a>
                                            <?php else: ?>
                                                <span class="text-muted">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <a href="<?= base_url('admin/sertifikat/edit/' . $item['id']) ?>" class="btn btn-sm btn-warning">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <a href="<?= base_url('admin/sertifikat/delete/' . $item['id']) ?>" 
                                               class="btn btn-sm btn-danger" 
                                               onclick="return confirm('Yakin ingin menghapus?')">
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
