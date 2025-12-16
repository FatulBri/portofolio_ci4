<?= $this->include('layout/header') ?>

<!-- Navigation - Consistent with Home Page -->
<nav class="navbar navbar-expand-lg navbar-dark sticky-top">
    <div class="container">
        <a class="navbar-brand" href="<?= base_url('/') ?>">
            <i class="bi bi-house-door"></i> FATHUL BARI
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link <?= (uri_string() == '' || uri_string() == '/') ? 'active' : '' ?>" 
                       href="<?= base_url('/') ?>">
                        <i class="bi bi-house me-1"></i>Home
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= strpos(uri_string(), 'aktivitas') !== false ? 'active' : '' ?>" 
                       href="<?= base_url('aktivitas') ?>">
                        <i class="bi bi-calendar-check me-1"></i>Daily Activities
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= strpos(uri_string(), 'biodata-cv') !== false ? 'active' : '' ?>" 
                       href="<?= base_url('biodata-cv') ?>">
                        <i class="bi bi-person-badge me-1"></i>CV Biodata
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= strpos(uri_string(), 'pendidikan') !== false ? 'active' : '' ?>" 
                       href="<?= base_url('pendidikan') ?>">
                        <i class="bi bi-mortarboard me-1"></i>Education
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= strpos(uri_string(), 'portfolio') !== false ? 'active' : '' ?>" 
                       href="<?= base_url('portfolio') ?>">
                        <i class="bi bi-briefcase me-1"></i>Portfolio
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= strpos(uri_string(), 'sertifikat') !== false ? 'active' : '' ?>" 
                       href="<?= base_url('sertifikat') ?>">
                        <i class="bi bi-award me-1"></i>Certificates
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= strpos(uri_string(), 'blog') !== false ? 'active' : '' ?>" 
                       href="<?= base_url('blog') ?>">
                        <i class="bi bi-journal-text me-1"></i>Blog
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= strpos(uri_string(), 'contact') !== false ? 'active' : '' ?>" 
                       href="<?= base_url('contact') ?>">
                        <i class="bi bi-envelope me-1"></i>Contact
                    </a>
                </li>
            </ul>
            <form class="d-flex me-2" method="GET" action="<?= base_url('search') ?>">
                <input class="form-control form-control-sm me-2" type="search" name="q" 
                       placeholder="Search..." aria-label="Search" required
                       style="border-radius: var(--border-radius); border: 1px solid rgba(255,255,255,0.2); background: rgba(255,255,255,0.1); color: white;">
                <button class="btn btn-outline-light btn-sm" type="submit" style="border-radius: var(--border-radius);">
                    <i class="bi bi-search"></i>
                </button>
            </form>
            <ul class="navbar-nav align-items-center">
                <li class="nav-item">
                    <a class="nav-link" href="<?= base_url('auth/login') ?>">
                        <i class="bi bi-shield-lock me-1"></i>Admin
                    </a>
                </li>
                <li class="nav-item">
                    <button class="dark-mode-toggle" id="darkModeToggle" aria-label="Toggle Dark Mode" title="Toggle Dark Mode">
                        <i class="bi bi-moon-fill" id="darkModeIcon"></i>
                    </button>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Main Content -->
<main class="py-5" style="min-height: calc(100vh - 200px); background: var(--bg-light);">
    <div class="container">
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

        <?= $this->renderSection('content') ?>
    </div>
</main>

<!-- Footer - Consistent with Home Page -->
<footer class="bg-dark text-light">
    <div class="container">
        <div class="row py-4">
            <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                <h5 class="mb-2">Muhamad Fathul Bari</h5>
                <p class="mb-0 small">Professional Web Developer & Portfolio</p>
            </div>
            <div class="col-md-6 text-center text-md-end">
                <p class="mb-0">&copy; <?= date('Y') ?> All Rights Reserved</p>
                <p class="mb-0 small mt-1">Built with CodeIgniter 4</p>
            </div>
        </div>
    </div>
</footer>

<style>
    /* Navbar Styling - Consistent with Home */
    .navbar {
        background: linear-gradient(135deg, var(--bg-dark) 0%, var(--bg-dark-secondary) 100%) !important;
        box-shadow: var(--shadow-sm);
    }
    
    .navbar-nav .nav-link {
        transition: var(--transition);
        margin: 0 0.25rem;
        padding: 0.5rem 1rem !important;
        border-radius: var(--border-radius-sm);
        color: rgba(255, 255, 255, 0.85) !important;
        position: relative;
    }
    
    .navbar-nav .nav-link.active {
        background-color: rgba(255, 255, 255, 0.15);
        color: var(--text-white) !important;
        font-weight: 600;
    }
    
    .navbar-nav .nav-link:hover:not(.active) {
        background-color: rgba(255, 255, 255, 0.1);
        color: var(--text-white) !important;
        transform: translateY(-2px);
    }
    
    .navbar-nav .nav-link::after {
        content: '';
        position: absolute;
        width: 0;
        height: 2px;
        bottom: 8px;
        left: 50%;
        background: linear-gradient(90deg, var(--primary-light), var(--accent-light));
        transition: var(--transition);
        border-radius: var(--border-radius-full);
    }
    
    .navbar-nav .nav-link:hover::after {
        width: 70%;
        left: 15%;
    }
    
    .navbar-nav .nav-link.active::after {
        width: 70%;
        left: 15%;
    }
    
    footer {
        background: linear-gradient(135deg, var(--bg-dark) 0%, var(--bg-dark-secondary) 100%);
        box-shadow: 0 -5px 20px rgba(0,0,0,0.1);
    }
    
    footer h5 {
        color: var(--text-white);
        font-weight: 600;
    }
    
    footer p {
        color: rgba(255, 255, 255, 0.8);
    }
    
    footer .small {
        color: rgba(255, 255, 255, 0.6);
    }
    
        /* Page Title Styling */
        .page-title {
            font-size: clamp(2rem, 4vw, 2.5rem);
            font-weight: 700;
            margin-bottom: var(--spacing-sm);
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            line-height: 1.2;
        }

        /* Dark Mode Variables */
        [data-theme="dark"] {
            --bg-white: #1e293b;
            --bg-light: #0f172a;
            --bg-gray: #1e293b;
            --text-primary: #f1f5f9;
            --text-secondary: #cbd5e1;
            --text-muted: #94a3b8;
            --border-color: #334155;
        }

        [data-theme="dark"] body {
            background-color: var(--bg-light);
            color: var(--text-primary);
        }

        [data-theme="dark"] main {
            background-color: var(--bg-light) !important;
        }

        [data-theme="dark"] .card {
            background-color: var(--bg-white);
            border-color: var(--border-color);
            color: var(--text-primary);
        }

        [data-theme="dark"] .page-title {
            background: linear-gradient(135deg, var(--primary-light) 0%, var(--secondary-light) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* Dark Mode Toggle Button */
        .dark-mode-toggle {
            background: transparent;
            border: 2px solid rgba(255, 255, 255, 0.3);
            color: var(--text-white);
            border-radius: var(--border-radius-full);
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: var(--transition);
            margin-left: 0.5rem;
        }

        .dark-mode-toggle:hover {
            background: rgba(255, 255, 255, 0.1);
            border-color: rgba(255, 255, 255, 0.5);
            transform: scale(1.1);
        }

        [data-theme="dark"] .dark-mode-toggle {
            border-color: rgba(255, 255, 255, 0.5);
        }

        [data-theme="dark"] .dark-mode-toggle:hover {
            background: rgba(255, 255, 255, 0.15);
        }
    </style>

<?= $this->include('layout/footer') ?>

<script>
    // Dark Mode Toggle for Frontend Layout
    (function() {
        const darkModeToggle = document.getElementById('darkModeToggle');
        const darkModeIcon = document.getElementById('darkModeIcon');
        const html = document.documentElement;

        if (darkModeToggle && darkModeIcon) {
            // Check for saved theme preference or default to light mode
            const currentTheme = localStorage.getItem('theme') || 'light';
            
            // Apply the theme
            if (currentTheme === 'dark') {
                html.setAttribute('data-theme', 'dark');
                darkModeIcon.classList.remove('bi-moon-fill');
                darkModeIcon.classList.add('bi-sun-fill');
            }

            // Toggle theme
            darkModeToggle.addEventListener('click', function() {
                const currentTheme = html.getAttribute('data-theme');
                
                if (currentTheme === 'dark') {
                    html.setAttribute('data-theme', 'light');
                    darkModeIcon.classList.remove('bi-sun-fill');
                    darkModeIcon.classList.add('bi-moon-fill');
                    localStorage.setItem('theme', 'light');
                } else {
                    html.setAttribute('data-theme', 'dark');
                    darkModeIcon.classList.remove('bi-moon-fill');
                    darkModeIcon.classList.add('bi-sun-fill');
                    localStorage.setItem('theme', 'dark');
                }
            });
        }
    })();
</script>
