<?= $this->extend('frontend/layout') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-md-10 mx-auto">
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?= session()->getFlashdata('error') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <!-- Header CV -->
                <div class="text-center mb-4 border-bottom pb-4">
                    <h1 class="mb-2"><?= esc($biodata['nama_lengkap']) ?></h1>
                    <div class="row justify-content-center">
                        <?php if (!empty($biodata['email'])): ?>
                            <div class="col-auto">
                                <i class="bi bi-envelope"></i> <?= esc($biodata['email']) ?>
                            </div>
                        <?php endif; ?>
                        <?php if (!empty($biodata['no_telepon'])): ?>
                            <div class="col-auto">
                                <i class="bi bi-telephone"></i> <?= esc($biodata['no_telepon']) ?>
                            </div>
                        <?php endif; ?>
                        <?php if (!empty($biodata['domisili'])): ?>
                            <div class="col-auto">
                                <i class="bi bi-geo-alt"></i> <?= esc($biodata['domisili']) ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="row justify-content-center mt-2">
                        <?php if (!empty($biodata['linkedin'])): ?>
                            <div class="col-auto">
                                <a href="<?= esc($biodata['linkedin']) ?>" target="_blank" class="text-decoration-none">
                                    <i class="bi bi-linkedin"></i> LinkedIn
                                </a>
                            </div>
                        <?php endif; ?>
                        <?php if (!empty($biodata['portofolio'])): ?>
                            <div class="col-auto">
                                <a href="<?= esc($biodata['portofolio']) ?>" target="_blank" class="text-decoration-none">
                                    <i class="bi bi-link-45deg"></i> Portofolio
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Ringkasan Profesional -->
                <?php if (!empty($biodata['ringkasan_profil'])): ?>
                <div class="mb-4">
                    <h4 class="border-bottom pb-2 mb-3">
                        <i class="bi bi-person-badge text-primary"></i> Ringkasan Profesional
                    </h4>
                    <p class="mb-0"><?= nl2br(esc($biodata['ringkasan_profil'])) ?></p>
                </div>
                <?php endif; ?>

                <!-- Pengalaman Kerja -->
                <?php if (!empty($pengalaman)): ?>
                <div class="mb-4">
                    <h4 class="border-bottom pb-2 mb-3">
                        <i class="bi bi-briefcase text-primary"></i> Pengalaman Kerja
                    </h4>
                    <?php foreach ($pengalaman as $exp): ?>
                        <div class="mb-4">
                            <h5 class="mb-1"><?= esc($exp['jabatan']) ?></h5>
                            <p class="text-muted mb-1">
                                <strong><?= esc($exp['nama_perusahaan']) ?></strong>
                                <?php if (!empty($exp['periode_mulai'])): ?>
                                    | <?= date('M Y', strtotime($exp['periode_mulai'])) ?>
                                    <?php if (!empty($exp['periode_selesai'])): ?>
                                        - <?= date('M Y', strtotime($exp['periode_selesai'])) ?>
                                    <?php else: ?>
                                        - Sekarang
                                    <?php endif; ?>
                                <?php endif; ?>
                            </p>
                            <?php if (!empty($exp['deskripsi_pekerjaan'])): ?>
                                <p class="mb-2"><?= nl2br(esc($exp['deskripsi_pekerjaan'])) ?></p>
                            <?php endif; ?>
                            <?php if (!empty($exp['pencapaian'])): ?>
                                <div class="ps-3 border-start border-3 border-success">
                                    <strong class="text-success">Pencapaian:</strong>
                                    <p class="mb-0"><?= nl2br(esc($exp['pencapaian'])) ?></p>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>

                <!-- Pendidikan -->
                <?php if (!empty($pendidikan)): ?>
                <div class="mb-4">
                    <h4 class="border-bottom pb-2 mb-3">
                        <i class="bi bi-mortarboard text-primary"></i> Pendidikan
                    </h4>
                    <?php foreach ($pendidikan as $edu): ?>
                        <div class="mb-3">
                            <h5 class="mb-1"><?= esc($edu['jenjang']) ?> - <?= esc($edu['nama_institusi']) ?></h5>
                            <?php if (!empty($edu['jurusan'])): ?>
                                <p class="mb-1"><strong>Jurusan:</strong> <?= esc($edu['jurusan']) ?></p>
                            <?php endif; ?>
                            <p class="text-muted mb-1">
                                <?php if (!empty($edu['tahun_lulus'])): ?>
                                    Lulus: <?= esc($edu['tahun_lulus']) ?>
                                <?php endif; ?>
                                <?php if (!empty($edu['ipk'])): ?>
                                    | IPK: <?= esc($edu['ipk']) ?>
                                <?php endif; ?>
                            </p>
                            <?php if (!empty($edu['penghargaan'])): ?>
                                <div class="ps-3 border-start border-3 border-warning">
                                    <strong class="text-warning">Penghargaan:</strong>
                                    <p class="mb-0"><?= nl2br(esc($edu['penghargaan'])) ?></p>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>

                <!-- Keterampilan -->
                <div class="mb-4">
                    <h4 class="border-bottom pb-2 mb-3">
                        <i class="bi bi-tools text-primary"></i> Keterampilan
                    </h4>
                    <div class="row">
                        <?php if (!empty($biodata['hard_skills'])): ?>
                            <div class="col-md-6 mb-3">
                                <strong>Hard Skills:</strong>
                                <div class="mt-2">
                                    <?php 
                                    $skills = array_map('trim', explode(',', $biodata['hard_skills']));
                                    foreach ($skills as $skill): 
                                        if (!empty($skill)):
                                    ?>
                                        <span class="badge bg-primary me-2 mb-2"><?= esc($skill) ?></span>
                                    <?php 
                                        endif;
                                    endforeach; 
                                    ?>
                                </div>
                            </div>
                        <?php endif; ?>
                        <?php if (!empty($biodata['soft_skills'])): ?>
                            <div class="col-md-6 mb-3">
                                <strong>Soft Skills:</strong>
                                <div class="mt-2">
                                    <?php 
                                    $skills = array_map('trim', explode(',', $biodata['soft_skills']));
                                    foreach ($skills as $skill): 
                                        if (!empty($skill)):
                                    ?>
                                        <span class="badge bg-success me-2 mb-2"><?= esc($skill) ?></span>
                                    <?php 
                                        endif;
                                    endforeach; 
                                    ?>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                    <?php if (!empty($biodata['bahasa'])): ?>
                        <div class="mt-3">
                            <strong>Bahasa:</strong>
                            <p class="mb-0 mt-2"><?= nl2br(esc($biodata['bahasa'])) ?></p>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Action Buttons -->
                <div class="mt-4 text-center">
                    <a href="<?= base_url('biodata-cv/download-pdf/' . $biodata['id']) ?>" class="btn btn-danger">
                        <i class="bi bi-file-earmark-pdf"></i> Download PDF
                    </a>
                    <a href="<?= base_url('biodata-cv') ?>" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Kembali ke Daftar
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
