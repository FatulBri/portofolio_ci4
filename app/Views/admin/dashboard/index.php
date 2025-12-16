<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<!-- Page Header -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1"><i class="bi bi-speedometer2 me-2"></i>Dashboard</h2>
        <p class="text-muted mb-0">Overview sistem dan statistik data</p>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row g-3 mb-4">
    <div class="col-md-3 col-sm-6">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1 small text-uppercase">Daily Activities</p>
                        <h3 class="mb-0 fw-bold"><?= number_format($stats['aktivitas']) ?></h3>
                    </div>
                    <div class="bg-primary bg-opacity-10 rounded-circle p-3">
                        <i class="bi bi-calendar-check text-primary fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1 small text-uppercase">CV Biodata</p>
                        <h3 class="mb-0 fw-bold"><?= number_format($stats['biodata_cv']) ?></h3>
                    </div>
                    <div class="bg-success bg-opacity-10 rounded-circle p-3">
                        <i class="bi bi-person-badge text-success fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1 small text-uppercase">Portfolio</p>
                        <h3 class="mb-0 fw-bold"><?= number_format($stats['portfolio']) ?></h3>
                    </div>
                    <div class="bg-info bg-opacity-10 rounded-circle p-3">
                        <i class="bi bi-briefcase text-info fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1 small text-uppercase">New Message</p>
                        <h3 class="mb-0 fw-bold"><?= number_format($stats['contact_unread']) ?></h3>
                    </div>
                    <div class="bg-warning bg-opacity-10 rounded-circle p-3">
                        <i class="bi bi-envelope text-warning fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3 col-sm-6">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1 small text-uppercase">Education History</p>
                        <h3 class="mb-0 fw-bold"><?= number_format($stats['pendidikan']) ?></h3>
                    </div>
                    <div class="bg-secondary bg-opacity-10 rounded-circle p-3">
                        <i class="bi bi-mortarboard text-secondary fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1 small text-uppercase">Certificates</p>
                        <h3 class="mb-0 fw-bold"><?= number_format($stats['sertifikat']) ?></h3>
                    </div>
                    <div class="bg-danger bg-opacity-10 rounded-circle p-3">
                        <i class="bi bi-award text-danger fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1 small text-uppercase">Blog</p>
                        <h3 class="mb-0 fw-bold"><?= number_format($stats['blog_published']) ?></h3>
                    </div>
                    <div class="bg-primary bg-opacity-10 rounded-circle p-3">
                        <i class="bi bi-journal-text text-primary fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1 small text-uppercase">Total Contact</p>
                        <h3 class="mb-0 fw-bold"><?= number_format($stats['contact_total'] ?? 0) ?></h3>
                    </div>
                    <div class="bg-secondary bg-opacity-10 rounded-circle p-3">
                        <i class="bi bi-envelope text-secondary fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Activities & Contacts -->
<div class="row g-3">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0 fw-semibold">
                    <i class="bi bi-clock-history me-2 text-primary"></i>Recent Activities
                </h5>
            </div>
            <div class="card-body">
                <?php if (empty($recentActivities)): ?>
                    <p class="text-muted text-center py-3 mb-0">
                        <i class="bi bi-inbox"></i> Tidak ada aktivitas
                    </p>
                <?php else: ?>
                    <div class="list-group list-group-flush">
                        <?php foreach ($recentActivities as $activity): ?>
                            <div class="list-group-item px-0 border-bottom">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div class="flex-grow-1">
                                        <strong class="d-block"><?= esc($activity['module']) ?></strong>
                                        <small class="text-muted d-block"><?= esc($activity['action']) ?></small>
                                        <small class="text-muted"><?= esc($activity['description']) ?></small>
                                    </div>
                                    <div class="text-end ms-2">
                                        <?php
                                        // Validasi dan format waktu
                                        $createdAtStr = $activity['created_at'] ?? null;
                                        $createdAt = null;
                                        
                                        if (!empty($createdAtStr)) {
                                            $createdAt = strtotime($createdAtStr);
                                            // Cek jika strtotime gagal (mengembalikan false) atau timestamp 0
                                            if ($createdAt === false || $createdAt <= 0) {
                                                $createdAt = null;
                                            }
                                        }
                                        
                                        if ($createdAt !== null):
                                            $now = time();
                                            $diff = $now - $createdAt;
                                            $fullDate = date('d M Y, H:i:s', $createdAt);
                                        ?>
                                            <small class="text-muted d-block" title="<?= $fullDate ?>">
                                                <?php
                                                if ($diff < 60) {
                                                    echo 'Just now';
                                                } elseif ($diff < 3600) {
                                                    $minutes = floor($diff / 60);
                                                    echo $minutes . ' minute' . ($minutes > 1 ? 's' : '') . ' ago';
                                                } elseif ($diff < 86400) {
                                                    $hours = floor($diff / 3600);
                                                    echo $hours . ' hour' . ($hours > 1 ? 's' : '') . ' ago';
                                                } elseif ($diff < 604800) {
                                                    $days = floor($diff / 86400);
                                                    if ($days == 1) {
                                                        echo 'Yesterday';
                                                    } else {
                                                        echo $days . ' days ago';
                                                    }
                                                } elseif ($diff < 2592000) {
                                                    $weeks = floor($diff / 604800);
                                                    echo $weeks . ' week' . ($weeks > 1 ? 's' : '') . ' ago';
                                                } elseif ($diff < 31536000) {
                                                    $months = floor($diff / 2592000);
                                                    echo $months . ' month' . ($months > 1 ? 's' : '') . ' ago';
                                                } else {
                                                    echo date('d M Y', $createdAt);
                                                }
                                                ?>
                                            </small>
                                            <small class="text-muted d-block" style="font-size: 0.7rem;">
                                                <?= date('H:i', $createdAt) ?>
                                            </small>
                                        <?php else: ?>
                                            <small class="text-muted d-block">-</small>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0 fw-semibold">
                    <i class="bi bi-envelope me-2 text-primary"></i>Recent Contacts
                </h5>
            </div>
            <div class="card-body">
                <?php if (empty($recentContacts)): ?>
                    <p class="text-muted text-center py-3 mb-0">
                        <i class="bi bi-inbox"></i> Tidak ada pesan
                    </p>
                <?php else: ?>
                    <div class="list-group list-group-flush">
                        <?php foreach ($recentContacts as $contact): ?>
                            <div class="list-group-item px-0 border-bottom">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div class="flex-grow-1">
                                        <strong class="d-block"><?= esc($contact['nama_pengirim']) ?></strong>
                                        <small class="text-muted d-block"><?= esc($contact['subjek']) ?></small>
                                    </div>
                                    <div class="text-end ms-2">
                                        <span class="badge bg-<?= $contact['status'] == 'Unread' ? 'danger' : 'success' ?> mb-1">
                                            <?= esc($contact['status']) ?>
                                        </span>
                                        <br>
                                        <?php
                                        // Validasi dan format waktu
                                        $createdAtStr = $contact['created_at'] ?? null;
                                        $createdAt = null;
                                        
                                        if (!empty($createdAtStr)) {
                                            $createdAt = strtotime($createdAtStr);
                                            // Cek jika strtotime gagal (mengembalikan false) atau timestamp 0
                                            if ($createdAt === false || $createdAt <= 0) {
                                                $createdAt = null;
                                            }
                                        }
                                        
                                        if ($createdAt !== null):
                                            $now = time();
                                            $diff = $now - $createdAt;
                                            $fullDate = date('d M Y, H:i:s', $createdAt);
                                        ?>
                                            <small class="text-muted d-block" title="<?= $fullDate ?>">
                                                <?php
                                                if ($diff < 60) {
                                                    echo 'Just now';
                                                } elseif ($diff < 3600) {
                                                    $minutes = floor($diff / 60);
                                                    echo $minutes . ' minute' . ($minutes > 1 ? 's' : '') . ' ago';
                                                } elseif ($diff < 86400) {
                                                    $hours = floor($diff / 3600);
                                                    echo $hours . ' hour' . ($hours > 1 ? 's' : '') . ' ago';
                                                } elseif ($diff < 604800) {
                                                    $days = floor($diff / 86400);
                                                    if ($days == 1) {
                                                        echo 'Yesterday';
                                                    } else {
                                                        echo $days . ' days ago';
                                                    }
                                                } elseif ($diff < 2592000) {
                                                    $weeks = floor($diff / 604800);
                                                    echo $weeks . ' week' . ($weeks > 1 ? 's' : '') . ' ago';
                                                } elseif ($diff < 31536000) {
                                                    $months = floor($diff / 2592000);
                                                    echo $months . ' month' . ($months > 1 ? 's' : '') . ' ago';
                                                } else {
                                                    echo date('d M Y', $createdAt);
                                                }
                                                ?>
                                            </small>
                                            <small class="text-muted d-block" style="font-size: 0.7rem;">
                                                <?= date('H:i', $createdAt) ?>
                                            </small>
                                        <?php else: ?>
                                            <small class="text-muted d-block">-</small>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
