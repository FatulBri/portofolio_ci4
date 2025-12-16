<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<!-- Page Header -->
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h2 class="mb-1"><i class="bi bi-briefcase me-2"></i>Portfolio</h2>
            <p class="text-muted mb-0">Kelola data portfolio dan project</p>
        </div>
        <a href="<?= base_url('admin/portfolio/create') ?>" class="btn btn-primary">
            <i class="bi bi-plus-circle me-2"></i>Tambah Data
        </a>
    </div>
</div>

<!-- Search & Filter -->
<div class="card mb-4">
    <div class="card-header">
        <h6 class="mb-0 fw-semibold"><i class="bi bi-funnel me-2"></i>Filter & Pencarian</h6>
    </div>
    <div class="card-body">
        <form method="GET" action="<?= base_url('admin/portfolio') ?>" class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Cari Project</label>
                <input type="text" name="search" class="form-control" value="<?= esc($search ?? '') ?>" placeholder="Nama project...">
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
                    <option value="tahun_pembuatan" <?= ($sortBy ?? 'tahun_pembuatan') == 'tahun_pembuatan' ? 'selected' : '' ?>>Tahun</option>
                    <option value="nama_project" <?= ($sortBy ?? '') == 'nama_project' ? 'selected' : '' ?>>Nama</option>
                    <option value="status" <?= ($sortBy ?? '') == 'status' ? 'selected' : '' ?>>Status</option>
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
    <div class="card-header">
        <h6 class="mb-0 fw-semibold"><i class="bi bi-list-ul me-2"></i>Daftar Portfolio</h6>
    </div>
    <div class="card-body">
        <?php if (empty($portfolio)): ?>
            <div class="text-center py-5">
                <i class="bi bi-inbox text-muted" style="font-size: 3rem;"></i>
                <p class="text-muted mt-3 mb-0">Tidak ada data portfolio</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th width="50">No</th>
                            <th>Nama Project</th>
                            <th width="120">Kategori</th>
                            <th width="100">Tahun</th>
                            <th width="120">Status</th>
                            <th width="100" class="text-center">Screenshot</th>
                            <th width="150" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1 + (($pager->getCurrentPage('default') - 1) * 10); ?>
                        <?php foreach ($portfolio as $item): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><strong><?= esc($item['nama_project']) ?></strong></td>
                                <td><span class="badge bg-primary"><?= esc($item['kategori']) ?></span></td>
                                <td><?= esc($item['tahun_pembuatan'] ?? '-') ?></td>
                                <td>
                                    <span class="badge bg-<?= $item['status'] == 'Completed' ? 'success' : ($item['status'] == 'In Progress' ? 'warning' : 'secondary') ?>">
                                        <?= esc($item['status']) ?>
                                    </span>
                                </td>
                                <td class="text-center">
                                    <?php if ($item['screenshot']): ?>
                                        <a href="<?= base_url('uploads/portfolio/' . urlencode($item['screenshot'])) ?>" 
                                           target="_blank" 
                                           class="btn btn-sm btn-outline-info" 
                                           title="Lihat Screenshot">
                                            <i class="bi bi-image"></i>
                                        </a>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm" role="group">
                                        <a href="<?= base_url('admin/portfolio/edit/' . $item['id']) ?>" 
                                           class="btn btn-outline-warning" 
                                           title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <a href="<?= base_url('admin/portfolio/delete/' . $item['id']) ?>" 
                                           class="btn btn-outline-danger" 
                                           onclick="return confirm('Yakin ingin menghapus data ini?')"
                                           title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </div>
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
<?= $this->endSection() ?>
