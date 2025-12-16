<?= $this->extend('frontend/layout') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-12">
        <div class="page-header mb-4">
            <h2 class="page-title"><i class="bi bi-briefcase me-2"></i>Portfolio</h2>
            <p class="text-muted">View projects and works created with various technologies</p>
        </div>

        <!-- Search & Filter -->
        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" action="<?= base_url('portfolio') ?>" class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Cari Project</label>
                        <input type="text" name="search" class="form-control" value="<?= esc($search ?? '') ?>" placeholder="Nama project, teknologi...">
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
                            <option value="nama_project" <?= ($sortBy ?? '') == 'nama_project' ? 'selected' : '' ?>>Nama Project</option>
                            <option value="kategori" <?= ($sortBy ?? '') == 'kategori' ? 'selected' : '' ?>>Kategori</option>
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

        <!-- Portfolio Grid -->
        <div class="row g-4">
            <?php if (empty($portfolio)): ?>
                <div class="col-12">
                    <p class="text-center text-muted">Tidak ada data portfolio</p>
                </div>
            <?php else: ?>
                <?php foreach ($portfolio as $item): ?>
                    <div class="col-md-4">
                        <div class="card h-100 shadow-sm">
                            <?php if ($item['screenshot']): ?>
                                <img src="<?= base_url('uploads/portfolio/' . urlencode($item['screenshot'])) ?>" 
                                     class="card-img-top" 
                                     alt="<?= esc($item['nama_project']) ?>"
                                     style="height: 200px; object-fit: cover;">
                            <?php else: ?>
                                <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                                    <i class="bi bi-image text-muted" style="font-size: 3rem;"></i>
                                </div>
                            <?php endif; ?>
                            <div class="card-body">
                                <h5 class="card-title"><?= esc($item['nama_project']) ?></h5>
                                <p class="card-text text-muted small">
                                    <span class="badge bg-primary"><?= esc($item['kategori']) ?></span>
                                    <?php if ($item['tahun_pembuatan']): ?>
                                        <span class="badge bg-secondary"><?= esc($item['tahun_pembuatan']) ?></span>
                                    <?php endif; ?>
                                </p>
                                <?php if ($item['deskripsi']): ?>
                                    <p class="card-text"><?= esc(substr($item['deskripsi'], 0, 100)) ?><?= strlen($item['deskripsi']) > 100 ? '...' : '' ?></p>
                                <?php endif; ?>
                                <?php if ($item['teknologi_digunakan']): ?>
                                    <p class="card-text">
                                        <small class="text-muted">
                                            <strong>Teknologi:</strong> <?= esc(substr($item['teknologi_digunakan'], 0, 50)) ?><?= strlen($item['teknologi_digunakan']) > 50 ? '...' : '' ?>
                                        </small>
                                    </p>
                                <?php endif; ?>
                            </div>
                            <div class="card-footer bg-white">
                                <a href="<?= base_url('portfolio/detail/' . $item['id']) ?>" class="btn btn-primary btn-sm">
                                    <i class="bi bi-eye"></i> Lihat Detail
                                </a>
                                <?php if ($item['link_demo']): ?>
                                    <a href="<?= esc($item['link_demo']) ?>" target="_blank" class="btn btn-success btn-sm">
                                        <i class="bi bi-box-arrow-up-right"></i> Demo
                                    </a>
                                <?php endif; ?>
                                <?php if ($item['link_github']): ?>
                                    <a href="<?= esc($item['link_github']) ?>" target="_blank" class="btn btn-dark btn-sm">
                                        <i class="bi bi-github"></i> GitHub
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <!-- Pagination -->
        <?php if (!empty($portfolio)): ?>
            <div class="mt-4">
                <?= $pager->links('default', 'default_full') ?>
            </div>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>
