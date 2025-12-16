<?= $this->extend('frontend/layout') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-12">
        <div class="page-header mb-4">
            <h2 class="page-title"><i class="bi bi-person-badge me-2"></i>CV Biodata</h2>
            <p class="text-muted">View professional CV with complete information</p>
        </div>

        <!-- Search & Filter -->
        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" action="<?= base_url('biodata-cv') ?>" class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Cari (Nama/Email/Domisili)</label>
                        <input type="text" name="search" class="form-control" value="<?= esc($search ?? '') ?>" placeholder="Cari...">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Filter Domisili</label>
                        <select name="filter_domisili" class="form-select">
                            <option value="">Semua</option>
                            <?php foreach ($domisiliList as $dom): ?>
                                <option value="<?= esc($dom['domisili']) ?>" <?= ($filterDomisili ?? '') == $dom['domisili'] ? 'selected' : '' ?>>
                                    <?= esc($dom['domisili']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Sort By</label>
                        <select name="sort_by" class="form-select">
                            <option value="nama_lengkap" <?= ($sortBy ?? 'nama_lengkap') == 'nama_lengkap' ? 'selected' : '' ?>>Nama</option>
                            <option value="email" <?= ($sortBy ?? '') == 'email' ? 'selected' : '' ?>>Email</option>
                            <option value="domisili" <?= ($sortBy ?? '') == 'domisili' ? 'selected' : '' ?>>Domisili</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Order</label>
                        <select name="sort_order" class="form-select">
                            <option value="ASC" <?= ($sortOrder ?? 'ASC') == 'ASC' ? 'selected' : '' ?>>ASC</option>
                            <option value="DESC" <?= ($sortOrder ?? 'ASC') == 'DESC' ? 'selected' : '' ?>>DESC</option>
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
                <?php if (empty($biodata)): ?>
                    <p class="text-center text-muted">Tidak ada data biodata CV</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Lengkap</th>
                                    <th>Email</th>
                                    <th>No. Telepon</th>
                                    <th>Domisili</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no = 1 + (($pager->getCurrentPage('default') - 1) * 10); ?>
                                <?php foreach ($biodata as $item): ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td><?= esc($item['nama_lengkap']) ?></td>
                                        <td><?= esc($item['email'] ?? '-') ?></td>
                                        <td><?= esc($item['no_telepon'] ?? '-') ?></td>
                                        <td><?= esc($item['domisili'] ?? '-') ?></td>
                                        <td>
                                            <a href="<?= base_url('biodata-cv/detail/' . $item['id']) ?>" class="btn btn-sm btn-primary">
                                                <i class="bi bi-eye"></i> Lihat CV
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
