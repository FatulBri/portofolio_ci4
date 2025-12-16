<?= $this->extend('frontend/layout') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="page-header mb-4">
            <h2 class="page-title"><i class="bi bi-envelope me-2"></i>Contact Me</h2>
            <p class="text-muted">Send a message to contact me through the contact form</p>
        </div>

        <div class="card">
            <div class="card-body">
                <?php if (session()->getFlashdata('errors')): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            <?php foreach (session()->getFlashdata('errors') as $error): ?>
                                <li><?= $error ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form method="POST" action="<?= base_url('contact/store') ?>">
                    <div class="mb-3">
                        <label for="nama_pengirim" class="form-label">Nama <span class="text-danger">*</span></label>
                        <input type="text" 
                               class="form-control" 
                               id="nama_pengirim" 
                               name="nama_pengirim" 
                               value="<?= old('nama_pengirim') ?>" 
                               required 
                               minlength="3">
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                        <input type="email" 
                               class="form-control" 
                               id="email" 
                               name="email" 
                               value="<?= old('email') ?>" 
                               required>
                    </div>

                    <div class="mb-3">
                        <label for="subjek" class="form-label">Subjek <span class="text-danger">*</span></label>
                        <input type="text" 
                               class="form-control" 
                               id="subjek" 
                               name="subjek" 
                               value="<?= old('subjek') ?>" 
                               required 
                               minlength="5">
                    </div>

                    <div class="mb-3">
                        <label for="pesan" class="form-label">Pesan <span class="text-danger">*</span></label>
                        <textarea class="form-control" 
                                  id="pesan" 
                                  name="pesan" 
                                  rows="6" 
                                  required 
                                  minlength="10"><?= old('pesan') ?></textarea>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-send"></i> Kirim Pesan
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card mt-4">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-info-circle"></i> Informasi Kontak</h5>
                <p class="card-text">
                    Silakan isi form di atas untuk menghubungi saya. Saya akan merespons pesan Anda secepat mungkin.
                </p>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
