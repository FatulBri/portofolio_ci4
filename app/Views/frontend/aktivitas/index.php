<?= $this->extend('frontend/layout') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-12">
        <div class="page-header mb-4">
            <h2 class="page-title"><i class="bi bi-calendar-check me-2"></i>Daily Activities</h2>
            <p class="text-muted">View and manage your daily activities</p>
        </div>

        <!-- Search & Filter -->
        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" action="<?= base_url('aktivitas') ?>" class="row g-3">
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
        <div class="card">
            <div class="card-body">
                <?php if (empty($aktivitas)): ?>
                    <p class="text-center text-muted">Tidak ada data aktivitas</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Tanggal</th>
                                    <th>Jam</th>
                                    <th>Nama Aktivitas</th>
                                    <th>Media</th>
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
                                                <a href="<?= base_url('uploads/aktivitas/' . urlencode($item['media'])) ?>" target="_blank" class="btn btn-sm btn-info">
                                                    <i class="bi bi-file-earmark-image"></i> Lihat
                                                </a>
                                            <?php else: ?>
                                                <span class="text-muted">-</span>
                                            <?php endif; ?>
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
