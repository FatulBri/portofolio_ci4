<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-12">
        <h2 class="mb-4">Activity Log</h2>

        <!-- Filter -->
        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" action="<?= base_url('admin/activity-log') ?>" class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Filter Module</label>
                        <select name="filter_module" class="form-select">
                            <option value="">Semua Module</option>
                            <?php foreach ($moduleList as $mod): ?>
                                <option value="<?= esc($mod['module']) ?>" <?= ($filterModule ?? '') == $mod['module'] ? 'selected' : '' ?>>
                                    <?= esc($mod['module']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Filter Action</label>
                        <select name="filter_action" class="form-select">
                            <option value="">Semua Action</option>
                            <?php foreach ($actionList as $act): ?>
                                <option value="<?= esc($act['action']) ?>" <?= ($filterAction ?? '') == $act['action'] ? 'selected' : '' ?>>
                                    <?= esc($act['action']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Sort By</label>
                        <select name="sort_by" class="form-select">
                            <option value="created_at" <?= ($sortBy ?? 'created_at') == 'created_at' ? 'selected' : '' ?>>Tanggal</option>
                            <option value="module" <?= ($sortBy ?? '') == 'module' ? 'selected' : '' ?>>Module</option>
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
                <?php if (empty($logs)): ?>
                    <p class="text-center text-muted">Tidak ada activity log</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Module</th>
                                    <th>Action</th>
                                    <th>Description</th>
                                    <th>IP Address</th>
                                    <th>Tanggal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no = 1 + (($pager->getCurrentPage('default') - 1) * 50); ?>
                                <?php foreach ($logs as $log): ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td><span class="badge bg-primary"><?= esc($log['module']) ?></span></td>
                                        <td>
                                            <span class="badge bg-<?= $log['action'] == 'CREATE' ? 'success' : ($log['action'] == 'UPDATE' ? 'warning' : 'danger') ?>">
                                                <?= esc($log['action']) ?>
                                            </span>
                                        </td>
                                        <td><?= esc($log['description']) ?></td>
                                        <td><small class="text-muted"><?= esc($log['ip_address']) ?></small></td>
                                        <td><?= date('d/m/Y H:i:s', strtotime($log['created_at'])) ?></td>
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
