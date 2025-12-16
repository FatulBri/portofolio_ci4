<?= $this->extend('frontend/layout') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-12">
        <div class="page-header mb-4">
            <h2 class="page-title"><i class="bi bi-journal-text me-2"></i>Blog</h2>
            <p class="text-muted">Read articles and writings about technology, tips, and tutorials</p>
        </div>

        <!-- Search & Filter -->
        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" action="<?= base_url('blog') ?>" class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Cari Artikel</label>
                        <input type="text" name="search" class="form-control" value="<?= esc($search ?? '') ?>" placeholder="Judul, konten...">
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
                            <option value="created_at" <?= ($sortBy ?? 'created_at') == 'created_at' ? 'selected' : '' ?>>Tanggal</option>
                            <option value="judul" <?= ($sortBy ?? '') == 'judul' ? 'selected' : '' ?>>Judul</option>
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

        <!-- Blog List -->
        <div class="row g-4">
            <?php if (empty($blog)): ?>
                <div class="col-12">
                    <p class="text-center text-muted">Tidak ada artikel blog</p>
                </div>
            <?php else: ?>
                <?php foreach ($blog as $item): ?>
                    <div class="col-md-6">
                        <div class="card h-100 shadow-sm">
                            <?php if ($item['thumbnail']): ?>
                                <img src="<?= base_url('uploads/blog/' . urlencode($item['thumbnail'])) ?>" 
                                     class="card-img-top" 
                                     alt="<?= esc($item['judul']) ?>"
                                     style="height: 200px; object-fit: cover;">
                            <?php else: ?>
                                <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                                    <i class="bi bi-image text-muted" style="font-size: 3rem;"></i>
                                </div>
                            <?php endif; ?>
                            <div class="card-body">
                                <span class="badge bg-primary mb-2"><?= esc($item['kategori']) ?></span>
                                <h5 class="card-title"><?= esc($item['judul']) ?></h5>
                                <p class="card-text text-muted">
                                    <?= esc(substr($item['konten'], 0, 150)) ?><?= strlen($item['konten']) > 150 ? '...' : '' ?>
                                </p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <small class="text-muted">
                                        <i class="bi bi-calendar"></i> <?= date('d/m/Y', strtotime($item['created_at'])) ?>
                                        <i class="bi bi-eye ms-2"></i> <?= number_format($item['views_count']) ?> views
                                    </small>
                                    <a href="<?= base_url('blog/' . $item['slug']) ?>" class="btn btn-primary btn-sm">
                                        Baca Selengkapnya <i class="bi bi-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <!-- Pagination -->
        <?php if (!empty($blog)): ?>
            <div class="mt-4">
                <?= $pager->links('default', 'default_full') ?>
            </div>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>
