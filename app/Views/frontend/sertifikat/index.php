<?= $this->extend('frontend/layout') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-12">
        <div class="page-header mb-4">
            <h2 class="page-title"><i class="bi bi-award me-2"></i>Certificates</h2>
            <p class="text-muted">View all certificates and certifications</p>
        </div>

        <!-- Search & Filter -->
        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" action="<?= base_url('sertifikat') ?>" class="row g-3">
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

        <!-- Sertifikat Grid -->
        <div class="row g-4">
            <?php if (empty($sertifikat)): ?>
                <div class="col-12">
                    <p class="text-center text-muted">Tidak ada data sertifikat</p>
                </div>
            <?php else: ?>
                <?php foreach ($sertifikat as $item): ?>
                    <div class="col-md-4">
                        <div class="card h-100 shadow-sm">
                            <div class="card-body">
                                <h5 class="card-title">
                                    <i class="bi bi-award-fill text-warning"></i> <?= esc($item['nama_sertifikat']) ?>
                                </h5>
                                <p class="card-text">
                                    <strong>Penerbit:</strong> <?= esc($item['penerbit']) ?><br>
                                    <strong>Tanggal:</strong> <?= date('d/m/Y', strtotime($item['tanggal_diterbitkan'])) ?><br>
                                    <?php if ($item['tanggal_berlaku']): ?>
                                        <strong>Berlaku hingga:</strong> <?= date('d/m/Y', strtotime($item['tanggal_berlaku'])) ?><br>
                                    <?php endif; ?>
                                    <?php if ($item['nomor_sertifikat']): ?>
                                        <strong>No. Sertifikat:</strong> <?= esc($item['nomor_sertifikat']) ?><br>
                                    <?php endif; ?>
                                    <span class="badge bg-info mt-2"><?= esc($item['kategori']) ?></span>
                                </p>
                            </div>
                            <div class="card-footer bg-white">
                                <?php if ($item['file_sertifikat']): ?>
                                    <a href="<?= base_url('uploads/sertifikat/' . urlencode($item['file_sertifikat'])) ?>" 
                                       target="_blank" 
                                       class="btn btn-primary btn-sm">
                                        <i class="bi bi-file-earmark-pdf"></i> Lihat Sertifikat
                                    </a>
                                <?php endif; ?>
                                <?php if ($item['link_verifikasi']): ?>
                                    <a href="<?= esc($item['link_verifikasi']) ?>" 
                                       target="_blank" 
                                       class="btn btn-success btn-sm">
                                        <i class="bi bi-shield-check"></i> Verifikasi
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <!-- Pagination -->
        <?php if (!empty($sertifikat)): ?>
            <div class="mt-4">
                <?= $pager->links('default', 'default_full') ?>
            </div>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>
