<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="mb-0">Detail Pesan</h4>
                <a href="<?= base_url('admin/contact') ?>" class="btn btn-secondary btn-sm">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <strong>Nama:</strong> <?= esc($contact['nama_pengirim']) ?>
                </div>
                <div class="mb-3">
                    <strong>Email:</strong> <a href="mailto:<?= esc($contact['email']) ?>"><?= esc($contact['email']) ?></a>
                </div>
                <div class="mb-3">
                    <strong>Subjek:</strong> <?= esc($contact['subjek']) ?>
                </div>
                <div class="mb-3">
                    <strong>Status:</strong> 
                    <span class="badge bg-<?= $contact['status'] == 'Unread' ? 'danger' : ($contact['status'] == 'Read' ? 'warning' : 'success') ?>">
                        <?= esc($contact['status']) ?>
                    </span>
                </div>
                <div class="mb-3">
                    <strong>Tanggal:</strong> <?= date('d/m/Y H:i', strtotime($contact['created_at'])) ?>
                </div>
                <hr>
                <div class="mb-3">
                    <strong>Pesan:</strong>
                    <div class="mt-2 p-3 bg-light rounded">
                        <?= nl2br(esc($contact['pesan'])) ?>
                    </div>
                </div>

                <form action="<?= base_url('admin/contact/update-status/' . $contact['id']) ?>" method="POST" class="mt-4">
                    <div class="mb-3">
                        <label class="form-label">Update Status</label>
                        <select name="status" class="form-select">
                            <option value="Unread" <?= $contact['status'] == 'Unread' ? 'selected' : '' ?>>Unread</option>
                            <option value="Read" <?= $contact['status'] == 'Read' ? 'selected' : '' ?>>Read</option>
                            <option value="Replied" <?= $contact['status'] == 'Replied' ? 'selected' : '' ?>>Replied</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary">Update Status</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
