<!-- Top Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary fixed-top shadow-sm" style="z-index: 1030; padding-left: calc(var(--sidebar-width) + 1rem);">
    <div class="container-fluid">
        <button class="btn btn-link text-white d-lg-none" type="button" id="sidebarToggle" style="text-decoration: none;">
            <i class="bi bi-list fs-5"></i>
        </button>
        
        <a class="navbar-brand ms-2 fw-bold" href="<?= base_url('admin/dashboard') ?>" style="text-decoration: none;">
            <i class="bi bi-speedometer2 me-2"></i> Admin Panel
        </a>
        
        <div class="ms-auto d-flex align-items-center gap-3">
            <a href="<?= base_url('/') ?>" class="btn btn-sm btn-outline-light" target="_blank" style="text-decoration: none;">
                <i class="bi bi-box-arrow-up-right me-1"></i> Frontend
            </a>
            
            <div class="dropdown">
                <button class="btn btn-link text-white dropdown-toggle d-flex align-items-center" type="button" data-bs-toggle="dropdown" style="text-decoration: none; border: none;">
                    <i class="bi bi-person-circle me-2 fs-5"></i> 
                    <span><?= esc(session()->get('admin_nama') ?: session()->get('admin_username')) ?></span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                    <li>
                        <a class="dropdown-item" href="<?= base_url('auth/logout') ?>">
                            <i class="bi bi-box-arrow-right me-2"></i> Logout
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</nav>

<style>
    .navbar {
        min-height: 56px;
    }
    
    .navbar .dropdown-menu {
        border: none;
        border-radius: 0.5rem;
        margin-top: 0.5rem;
    }
    
    .navbar .dropdown-item {
        padding: 0.5rem 1rem;
        transition: background-color 0.2s ease;
    }
    
    .navbar .dropdown-item:hover {
        background-color: #f8f9fa;
    }
</style>
