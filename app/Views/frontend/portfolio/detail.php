<?= $this->extend('frontend/layout') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-12">
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= base_url('/') ?>">Home</a></li>
                <li class="breadcrumb-item"><a href="<?= base_url('portfolio') ?>">Portfolio</a></li>
                <li class="breadcrumb-item active"><?= esc($portfolio['nama_project']) ?></li>
            </ol>
        </nav>

        <div class="card">
            <div class="card-body">
                <?php if ($portfolio['screenshot']): ?>
                    <img src="<?= base_url('uploads/portfolio/' . urlencode($portfolio['screenshot'])) ?>" 
                         class="img-fluid rounded mb-4" 
                         alt="<?= esc($portfolio['nama_project']) ?>">
                <?php endif; ?>

                <h2 class="mb-3"><?= esc($portfolio['nama_project']) ?></h2>
                
                <div class="mb-3">
                    <span class="badge bg-primary me-2"><?= esc($portfolio['kategori']) ?></span>
                    <?php if ($portfolio['tahun_pembuatan']): ?>
                        <span class="badge bg-secondary me-2"><?= esc($portfolio['tahun_pembuatan']) ?></span>
                    <?php endif; ?>
                    <span class="badge bg-<?= $portfolio['status'] == 'Completed' ? 'success' : 'warning' ?>">
                        <?= esc($portfolio['status']) ?>
                    </span>
                </div>

                <?php if ($portfolio['deskripsi']): ?>
                    <div class="mb-4">
                        <h5>Deskripsi</h5>
                        <p class="text-muted"><?= nl2br(esc($portfolio['deskripsi'])) ?></p>
                    </div>
                <?php endif; ?>

                <?php if ($portfolio['teknologi_digunakan']): ?>
                    <div class="mb-4">
                        <h5>Teknologi yang Digunakan</h5>
                        <p class="text-muted"><?= esc($portfolio['teknologi_digunakan']) ?></p>
                    </div>
                <?php endif; ?>

                <div class="d-flex gap-2 mb-4">
                    <?php if ($portfolio['link_demo']): ?>
                        <a href="<?= esc($portfolio['link_demo']) ?>" target="_blank" class="btn btn-success">
                            <i class="bi bi-box-arrow-up-right"></i> Lihat Demo
                        </a>
                    <?php endif; ?>
                    <?php if ($portfolio['link_github']): ?>
                        <a href="<?= esc($portfolio['link_github']) ?>" target="_blank" class="btn btn-dark">
                            <i class="bi bi-github"></i> GitHub Repository
                        </a>
                    <?php endif; ?>
                    <a href="<?= base_url('portfolio') ?>" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
