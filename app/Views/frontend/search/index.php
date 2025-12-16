<?= $this->extend('frontend/layout') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-12">
        <div class="page-header mb-4">
            <h2 class="page-title"><i class="bi bi-search me-2"></i>Search Results: "<?= esc($query) ?>"</h2>
            <p class="text-muted">Found <?= $totalResults ?? 0 ?> results</p>
        </div>

        <?php 
        $totalResults = count($results['aktivitas']) + count($results['biodata_cv']) + count($results['pendidikan']) + 
                        count($results['portfolio']) + count($results['sertifikat']) + count($results['blog']);
        ?>

        <?php if ($totalResults == 0): ?>
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i> Tidak ada hasil ditemukan untuk "<?= esc($query) ?>"
            </div>
        <?php else: ?>
            <p class="text-muted mb-4">Ditemukan <?= $totalResults ?> hasil</p>

            <!-- Aktivitas -->
            <?php if (!empty($results['aktivitas'])): ?>
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-calendar-check"></i> Aktivitas (<?= count($results['aktivitas']) ?>)</h5>
                    </div>
                    <div class="card-body">
                        <ul class="list-group list-group-flush">
                            <?php foreach ($results['aktivitas'] as $item): ?>
                                <li class="list-group-item">
                                    <a href="<?= base_url('aktivitas') ?>"><?= esc($item['nama_aktivitas']) ?></a>
                                    <small class="text-muted d-block"><?= date('d/m/Y', strtotime($item['tanggal'])) ?></small>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Biodata CV -->
            <?php if (!empty($results['biodata_cv'])): ?>
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-person-badge"></i> Biodata CV (<?= count($results['biodata_cv']) ?>)</h5>
                    </div>
                    <div class="card-body">
                        <ul class="list-group list-group-flush">
                            <?php foreach ($results['biodata_cv'] as $item): ?>
                                <li class="list-group-item">
                                    <a href="<?= base_url('biodata-cv/detail/' . $item['id']) ?>"><?= esc($item['nama_lengkap']) ?></a>
                                    <small class="text-muted d-block"><?= esc($item['email']) ?></small>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Portfolio -->
            <?php if (!empty($results['portfolio'])): ?>
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-briefcase"></i> Portfolio (<?= count($results['portfolio']) ?>)</h5>
                    </div>
                    <div class="card-body">
                        <ul class="list-group list-group-flush">
                            <?php foreach ($results['portfolio'] as $item): ?>
                                <li class="list-group-item">
                                    <a href="<?= base_url('portfolio/detail/' . $item['id']) ?>"><?= esc($item['nama_project']) ?></a>
                                    <small class="text-muted d-block"><?= esc($item['kategori']) ?></small>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Sertifikat -->
            <?php if (!empty($results['sertifikat'])): ?>
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-award"></i> Sertifikat (<?= count($results['sertifikat']) ?>)</h5>
                    </div>
                    <div class="card-body">
                        <ul class="list-group list-group-flush">
                            <?php foreach ($results['sertifikat'] as $item): ?>
                                <li class="list-group-item">
                                    <?= esc($item['nama_sertifikat']) ?>
                                    <small class="text-muted d-block"><?= esc($item['penerbit']) ?></small>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Blog -->
            <?php if (!empty($results['blog'])): ?>
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-journal-text"></i> Blog (<?= count($results['blog']) ?>)</h5>
                    </div>
                    <div class="card-body">
                        <ul class="list-group list-group-flush">
                            <?php foreach ($results['blog'] as $item): ?>
                                <li class="list-group-item">
                                    <a href="<?= base_url('blog/' . $item['slug']) ?>"><?= esc($item['judul']) ?></a>
                                    <small class="text-muted d-block"><?= esc($item['kategori']) ?></small>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            <?php endif; ?>

            <div class="mt-4">
                <a href="<?= base_url('/') ?>" class="btn btn-secondary">
                    <i class="bi bi-arrow-left me-2"></i>Back to Home
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>
