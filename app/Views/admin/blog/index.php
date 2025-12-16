<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<!-- Page Header -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1"><i class="bi bi-journal-text me-2"></i>Blog Management</h2>
        <p class="text-muted mb-0">Kelola artikel blog Anda</p>
    </div>
    <a href="<?= base_url('admin/blog/create') ?>" class="btn btn-primary">
        <i class="bi bi-plus-circle me-2"></i>Tambah Artikel
    </a>
</div>

<!-- Search & Filter -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white">
        <h6 class="mb-0 fw-semibold"><i class="bi bi-funnel me-2"></i>Filter & Pencarian</h6>
    </div>
    <div class="card-body">
        <form method="GET" action="<?= base_url('admin/blog') ?>" class="row g-3">
            <div class="col-md-3">
                <label class="form-label">Cari Artikel</label>
                <input type="text" name="search" class="form-control" value="<?= esc($search ?? '') ?>" placeholder="Judul, konten...">
            </div>
            <div class="col-md-2">
                <label class="form-label">Kategori</label>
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
                <label class="form-label">Status</label>
                <select name="filter_status" class="form-select">
                    <option value="">Semua Status</option>
                    <option value="Published" <?= ($filterStatus ?? '') == 'Published' ? 'selected' : '' ?>>Published</option>
                    <option value="Draft" <?= ($filterStatus ?? '') == 'Draft' ? 'selected' : '' ?>>Draft</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Sort By</label>
                <select name="sort_by" class="form-select">
                    <option value="created_at" <?= ($sortBy ?? 'created_at') == 'created_at' ? 'selected' : '' ?>>Tanggal</option>
                    <option value="views_count" <?= ($sortBy ?? '') == 'views_count' ? 'selected' : '' ?>>Views</option>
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
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white">
        <h6 class="mb-0 fw-semibold"><i class="bi bi-list-ul me-2"></i>Daftar Artikel</h6>
    </div>
    <div class="card-body">
        <?php if (empty($blog)): ?>
            <div class="text-center py-5">
                <i class="bi bi-inbox text-muted" style="font-size: 3rem;"></i>
                <p class="text-muted mt-3 mb-0">Tidak ada artikel blog</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th width="50">No</th>
                            <th>Judul</th>
                            <th width="120">Kategori</th>
                            <th width="100">Status</th>
                            <th width="80">Views</th>
                            <th width="100">Tanggal</th>
                            <th width="150" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1 + (($pager->getCurrentPage('default') - 1) * 10); ?>
                        <?php foreach ($blog as $item): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td>
                                    <strong><?= esc($item['judul']) ?></strong>
                                </td>
                                <td>
                                    <span class="badge bg-primary"><?= esc($item['kategori']) ?></span>
                                </td>
                                <td>
                                    <span class="badge bg-<?= $item['status'] == 'Published' ? 'success' : 'secondary' ?>">
                                        <?= esc($item['status']) ?>
                                    </span>
                                </td>
                                <td>
                                    <small class="text-muted">
                                        <i class="bi bi-eye"></i> <?= number_format($item['views_count']) ?>
                                    </small>
                                </td>
                                <td>
                                    <small class="text-muted"><?= date('d/m/Y', strtotime($item['created_at'])) ?></small>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm" role="group">
                                        <a href="<?= base_url('blog/' . $item['slug']) ?>" 
                                           target="_blank" 
                                           class="btn btn-outline-info" 
                                           title="Lihat">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="<?= base_url('admin/blog/edit/' . $item['id']) ?>" 
                                           class="btn btn-outline-warning" 
                                           title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <a href="<?= base_url('admin/blog/delete/' . $item['id']) ?>" 
                                           class="btn btn-outline-danger" 
                                           onclick="return confirm('Yakin ingin menghapus artikel ini?')"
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
