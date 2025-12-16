<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-12">
        <h2 class="mb-4">Contact Form</h2>

        <!-- Search & Filter -->
        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" action="<?= base_url('admin/contact') ?>" class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Cari Pesan</label>
                        <input type="text" name="search" class="form-control" value="<?= esc($search ?? '') ?>" placeholder="Nama, email, subjek...">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Filter Status</label>
                        <select name="filter_status" class="form-select">
                            <option value="">Semua Status</option>
                            <option value="Unread" <?= ($filterStatus ?? '') == 'Unread' ? 'selected' : '' ?>>Unread</option>
                            <option value="Read" <?= ($filterStatus ?? '') == 'Read' ? 'selected' : '' ?>>Read</option>
                            <option value="Replied" <?= ($filterStatus ?? '') == 'Replied' ? 'selected' : '' ?>>Replied</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Sort By</label>
                        <select name="sort_by" class="form-select">
                            <option value="created_at" <?= ($sortBy ?? 'created_at') == 'created_at' ? 'selected' : '' ?>>Tanggal</option>
                            <option value="nama_pengirim" <?= ($sortBy ?? '') == 'nama_pengirim' ? 'selected' : '' ?>>Nama</option>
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

        <!-- Data Table -->
        <div class="card">
            <div class="card-body">
                <?php if (empty($contacts)): ?>
                    <p class="text-center text-muted">Tidak ada pesan</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama</th>
                                    <th>Email</th>
                                    <th>Subjek</th>
                                    <th>Status</th>
                                    <th>Tanggal</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no = 1 + (($pager->getCurrentPage('default') - 1) * 10); ?>
                                <?php foreach ($contacts as $item): ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td><?= esc($item['nama_pengirim']) ?></td>
                                        <td><?= esc($item['email']) ?></td>
                                        <td><?= esc($item['subjek']) ?></td>
                                        <td>
                                            <span class="badge bg-<?= $item['status'] == 'Unread' ? 'danger' : ($item['status'] == 'Read' ? 'warning' : 'success') ?>">
                                                <?= esc($item['status']) ?>
                                            </span>
                                        </td>
                                        <td><?= date('d/m/Y H:i', strtotime($item['created_at'])) ?></td>
                                        <td>
                                            <a href="<?= base_url('admin/contact/detail/' . $item['id']) ?>" class="btn btn-sm btn-info">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <a href="<?= base_url('admin/contact/delete/' . $item['id']) ?>" 
                                               class="btn btn-sm btn-danger" 
                                               onclick="return confirm('Yakin ingin menghapus?')">
                                                <i class="bi bi-trash"></i>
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
