<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<!-- Page Header -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1"><i class="bi bi-calendar-check me-2"></i>Daily Activites</h2>
        <p class="text-muted mb-0">Kelola aktivitas harian Anda</p>
    </div>
    <a href="<?= base_url('admin/aktivitas/create') ?>" class="btn btn-primary">
        <i class="bi bi-plus-circle me-2"></i>Tambah Data
    </a>
</div>

<!-- Search & Filter -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white">
        <h6 class="mb-0 fw-semibold"><i class="bi bi-funnel me-2"></i>Filter & Pencarian</h6>
    </div>
    <div class="card-body">
        <form method="GET" action="<?= base_url('admin/aktivitas') ?>" class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Cari Aktivitas</label>
                <input type="text" name="search" class="form-control" value="<?= esc($search ?? '') ?>" placeholder="Nama aktivitas...">
            </div>
            <div class="col-md-3">
                <label class="form-label">Filter Tanggal</label>
                <input type="date" name="filter_tanggal" class="form-control" value="<?= esc($filterTanggal ?? '') ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label">Sort By</label>
                <select name="sort_by" class="form-select">
                    <option value="tanggal" <?= ($sortBy ?? 'tanggal') == 'tanggal' ? 'selected' : '' ?>>Tanggal</option>
                    <option value="nama_aktivitas" <?= ($sortBy ?? '') == 'nama_aktivitas' ? 'selected' : '' ?>>Nama Aktivitas</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Order</label>
                <select name="sort_order" class="form-select">
                    <option value="ASC" <?= ($sortOrder ?? 'DESC') == 'ASC' ? 'selected' : '' ?>>ASC</option>
                    <option value="DESC" <?= ($sortOrder ?? 'DESC') == 'DESC' ? 'selected' : '' ?>>DESC</option>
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
        <h6 class="mb-0 fw-semibold"><i class="bi bi-list-ul me-2"></i>Daftar Aktivitas</h6>
    </div>
    <div class="card-body">
        <?php if (empty($aktivitas)): ?>
            <div class="text-center py-5">
                <i class="bi bi-inbox text-muted" style="font-size: 3rem;"></i>
                <p class="text-muted mt-3 mb-0">Tidak ada data aktivitas</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th width="50">No</th>
                            <th width="120">Tanggal</th>
                            <th width="80">Jam</th>
                            <th>Nama Aktivitas</th>
                            <th width="100">Media</th>
                            <th width="150" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1 + (($pager->getCurrentPage('default') - 1) * 10); ?>
                        <?php foreach ($aktivitas as $item): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= date('d/m/Y', strtotime($item['tanggal'])) ?></td>
                                <td><?= date('H:i', strtotime($item['jam'])) ?></td>
                                <td><?= esc($item['nama_aktivitas']) ?></td>
                                <td>
                                    <?php if ($item['media']): ?>
                                        <a href="<?= base_url('uploads/aktivitas/' . urlencode($item['media'])) ?>" 
                                           target="_blank" 
                                           class="btn btn-sm btn-outline-info" 
                                           title="Lihat Media">
                                            <i class="bi bi-file-earmark-image"></i>
                                        </a>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm" role="group">
                                        <a href="<?= base_url('admin/aktivitas/edit/' . $item['id']) ?>" 
                                           class="btn btn-outline-warning" 
                                           title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <a href="<?= base_url('admin/aktivitas/delete/' . $item['id']) ?>" 
                                           class="btn btn-outline-danger" 
                                           onclick="return confirm('Yakin hapus data?')"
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
