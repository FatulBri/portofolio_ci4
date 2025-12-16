<?= $this->include('layout/header') ?>

<?= $this->include('layout/navbar') ?>
<?= $this->include('layout/sidebar') ?>

<!-- Main Content -->
<div class="main-content" style="margin-left: var(--sidebar-width); padding-top: 56px; min-height: 100vh; background-color: #f8f9fa;">
    <div class="container-fluid p-4">
        <!-- Flash Messages -->
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-2"></i>
                <?= session()->getFlashdata('success') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle me-2"></i>
                <?= session()->getFlashdata('error') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('errors')): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle me-2"></i>
                <strong>Terjadi kesalahan:</strong>
                <ul class="mb-0 mt-2">
                    <?php foreach (session()->getFlashdata('errors') as $error): ?>
                        <li><?= $error ?></li>
                    <?php endforeach; ?>
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?= $this->renderSection('content') ?>
    </div>
</div>

<style>
    /* Sidebar responsive */
    @media (max-width: 991.98px) {
        .sidebar {
            transform: translateX(-100%);
            transition: transform 0.3s ease;
        }
        
        .sidebar.show {
            transform: translateX(0);
            box-shadow: 2px 0 12px rgba(0,0,0,0.15);
        }
        
        .main-content {
            margin-left: 0 !important;
        }
        
        .navbar {
            padding-left: 1rem !important;
        }
    }
    
    @media (min-width: 992px) {
        .sidebar {
            transform: translateX(0);
        }
    }
</style>

<?= $this->include('layout/footer') ?>
