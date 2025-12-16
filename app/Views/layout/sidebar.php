<!-- Sidebar -->
<div class="sidebar bg-dark text-white" style="width: var(--sidebar-width); min-height: 100vh; position: fixed; left: 0; top: 0; z-index: 1000; padding-top: 56px; box-shadow: 2px 0 8px rgba(0,0,0,0.1);">
    <div class="d-flex flex-column h-100">
        <!-- Sidebar Brand -->
        <div class="p-3 border-bottom border-secondary">
            <h5 class="mb-0 text-white fw-bold">
                <i class="bi bi-speedometer2 me-2"></i> Admin Panel
            </h5>
            <small class="text-muted">Dashboard Management</small>
        </div>
        
        <!-- Sidebar Navigation -->
        <nav class="flex-grow-1 p-3" style="overflow-y: auto;">
            <ul class="nav nav-pills flex-column gap-1">
                <li class="nav-item">
                    <a class="nav-link text-white <?= (uri_string() == 'admin/dashboard' || uri_string() == 'admin') ? 'active bg-primary' : '' ?>" 
                       href="<?= base_url('admin/dashboard') ?>">
                        <i class="bi bi-speedometer2 me-2"></i> Dashboard
                    </a>
                </li>
                
                <li class="nav-item mt-3">
                    <small class="text-muted text-uppercase px-2 d-block" style="font-size: 0.7rem; letter-spacing: 1px; font-weight: 600;">Data Management</small>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link text-white <?= strpos(uri_string(), 'admin/aktivitas') !== false ? 'active bg-primary' : '' ?>" 
                       href="<?= base_url('admin/aktivitas') ?>">
                        <i class="bi bi-calendar-check me-2"></i> Daily Activities
                    </a>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link text-white <?= strpos(uri_string(), 'admin/biodata-cv') !== false ? 'active bg-primary' : '' ?>" 
                       href="<?= base_url('admin/biodata-cv') ?>">
                        <i class="bi bi-person-badge me-2"></i> CV Biodata
                    </a>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link text-white <?= strpos(uri_string(), 'admin/pendidikan') !== false ? 'active bg-primary' : '' ?>" 
                       href="<?= base_url('admin/pendidikan') ?>">
                        <i class="bi bi-mortarboard me-2"></i> Education History
                    </a>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link text-white <?= strpos(uri_string(), 'admin/portfolio') !== false ? 'active bg-primary' : '' ?>" 
                       href="<?= base_url('admin/portfolio') ?>">
                        <i class="bi bi-briefcase me-2"></i> Portfolio
                    </a>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link text-white <?= strpos(uri_string(), 'admin/sertifikat') !== false ? 'active bg-primary' : '' ?>" 
                       href="<?= base_url('admin/sertifikat') ?>">
                        <i class="bi bi-award me-2"></i> Certificates
                    </a>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link text-white <?= strpos(uri_string(), 'admin/blog') !== false ? 'active bg-primary' : '' ?>" 
                       href="<?= base_url('admin/blog') ?>">
                        <i class="bi bi-journal-text me-2"></i> Blog
                    </a>
                </li>
                
                <li class="nav-item mt-3">
                    <small class="text-muted text-uppercase px-2 d-block" style="font-size: 0.7rem; letter-spacing: 1px; font-weight: 600;">Communication</small>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link text-white <?= strpos(uri_string(), 'admin/contact') !== false ? 'active bg-primary' : '' ?>" 
                       href="<?= base_url('admin/contact') ?>">
                        <i class="bi bi-envelope me-2"></i> Contact
                        <?php if (isset($stats['contact_unread']) && $stats['contact_unread'] > 0): ?>
                            <span class="badge bg-danger ms-2"><?= $stats['contact_unread'] ?></span>
                        <?php endif; ?>
                    </a>
                </li>
                
                <li class="nav-item mt-3">
                    <small class="text-muted text-uppercase px-2 d-block" style="font-size: 0.7rem; letter-spacing: 1px; font-weight: 600;">System</small>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link text-white <?= strpos(uri_string(), 'admin/activity-log') !== false ? 'active bg-primary' : '' ?>" 
                       href="<?= base_url('admin/activity-log') ?>">
                        <i class="bi bi-clock-history me-2"></i> Activity Log
                    </a>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link text-white <?= strpos(uri_string(), 'admin/settings') !== false ? 'active bg-primary' : '' ?>" 
                       href="<?= base_url('admin/settings') ?>">
                        <i class="bi bi-gear me-2"></i> Settings
                    </a>
                </li>
            </ul>
        </nav>
        
        <!-- Sidebar Footer -->
        <div class="p-3 border-top border-secondary">
            <a href="<?= base_url('/') ?>" class="nav-link text-white text-decoration-none" target="_blank">
                <i class="bi bi-box-arrow-up-right me-2"></i> View Frontend
            </a>
        </div>
    </div>
</div>

<style>
    .sidebar .nav-link {
        border-radius: 0.375rem;
        padding: 0.625rem 0.75rem;
        margin-bottom: 0.25rem;
        transition: all 0.2s ease;
        color: rgba(255, 255, 255, 0.85) !important;
    }
    
    .sidebar .nav-link:hover {
        background-color: rgba(255, 255, 255, 0.1);
        color: #ffffff !important;
    }
    
    .sidebar .nav-link.active {
        background-color: var(--primary-color) !important;
        color: #ffffff !important;
        font-weight: 500;
    }
    
    .sidebar .nav-link i {
        width: 20px;
        text-align: center;
    }
</style>
