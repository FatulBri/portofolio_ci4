<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Portofolio Muhamad Fathul Bari') ?></title>
    
    <!-- Meta Description -->
    <meta name="description" content="Welcome to My Portfolio - Professional Web Application with Complete Features. A comprehensive platform to manage daily activities, CV biodata, education history, portfolio, certificates, and blog with modern and user-friendly interface.">
    
    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?= current_url(true) ?>">
    <meta property="og:title" content="<?= esc($title ?? 'Portofolio - Muhamad Fathul Bari') ?>">
    <meta property="og:description" content="Welcome to My Portfolio - Professional Web Application with Complete Features. A comprehensive platform to manage daily activities, CV biodata, education history, portfolio, certificates, and blog with modern and user-friendly interface.">
    <?php 
    $ogImage = base_url('uploads/favicon.ico');
    if (!empty($profilePhoto)) {
        $ogImage = base_url('uploads/profile/' . urlencode($profilePhoto));
    }
    ?>
    <meta property="og:image" content="<?= $ogImage ?>">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    
    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:url" content="<?= current_url(true) ?>">
    <meta name="twitter:title" content="<?= esc($title ?? 'Portofolio - Muhamad Fathul Bari') ?>">
    <meta name="twitter:description" content="Welcome to My Portfolio - Professional Web Application with Complete Features. A comprehensive platform to manage daily activities, CV biodata, education history, portfolio, certificates, and blog with modern and user-friendly interface.">
    <meta name="twitter:image" content="<?= $ogImage ?>">
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="<?= base_url('uploads/favicon.ico') ?>">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', 'Segoe UI', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            overflow-x: hidden;
            line-height: 1.6;
            color: var(--text-primary);
            background-color: var(--bg-white);
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        /* Professional Color Palette - Consistent & Eye-friendly */
        :root {
            /* Primary Colors - Professional Blue/Purple Gradient */
            --primary-color: #4f46e5;
            --primary-dark: #4338ca;
            --primary-light: #6366f1;
            
            /* Secondary Colors - Complementary Purple */
            --secondary-color: #7c3aed;
            --secondary-dark: #6d28d9;
            --secondary-light: #8b5cf6;
            
            /* Accent Colors - Soft Pink */
            --accent-color: #ec4899;
            --accent-dark: #db2777;
            --accent-light: #f472b6;
            
            /* Neutral Colors */
            --bg-white: #ffffff;
            --bg-light: #f8fafc;
            --bg-gray: #f1f5f9;
            --bg-dark: #0f172a;
            --bg-dark-secondary: #1e293b;
            
            /* Text Colors */
            --text-primary: #1e293b;
            --text-secondary: #475569;
            --text-muted: #64748b;
            --text-light: #94a3b8;
            --text-white: #ffffff;
            
            /* Status Colors */
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --info: #3b82f6;
            
            /* Shadows - Consistent Depth */
            --shadow-xs: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
            --shadow-sm: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px -1px rgba(0, 0, 0, 0.1);
            --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -2px rgba(0, 0, 0, 0.1);
            --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -4px rgba(0, 0, 0, 0.1);
            --shadow-xl: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.1);
            
            /* Border & Radius */
            --border-color: #e2e8f0;
            --border-radius-sm: 8px;
            --border-radius: 12px;
            --border-radius-lg: 16px;
            --border-radius-xl: 24px;
            --border-radius-full: 9999px;
            
            /* Spacing */
            --spacing-xs: 0.5rem;
            --spacing-sm: 1rem;
            --spacing-md: 1.5rem;
            --spacing-lg: 2rem;
            --spacing-xl: 3rem;
            --spacing-2xl: 4rem;
            
            /* Transitions */
            --transition-fast: all 0.15s ease;
            --transition: all 0.3s ease;
            --transition-slow: all 0.5s ease;
        }

        /* Navbar Enhancement - Professional & Consistent */
        .navbar {
            box-shadow: var(--shadow-sm);
            transition: var(--transition);
            padding: var(--spacing-sm) 0;
            background: linear-gradient(135deg, var(--bg-dark) 0%, var(--bg-dark-secondary) 100%) !important;
            backdrop-filter: blur(10px);
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            letter-spacing: 0.5px;
            transition: var(--transition);
            color: var(--text-white) !important;
        }

        .navbar-brand:hover {
            color: var(--primary-light) !important;
            transform: translateY(-2px);
        }

        .navbar-brand i {
            color: var(--primary-light);
            margin-right: 0.5rem;
        }

        .nav-link {
            font-weight: 500;
            font-size: 0.95rem;
            transition: var(--transition);
            position: relative;
            padding: 0.5rem 1rem !important;
            margin: 0 0.25rem;
            color: rgba(255, 255, 255, 0.85) !important;
            border-radius: var(--border-radius-sm);
        }

        .nav-link:hover {
            color: var(--text-white) !important;
            background-color: rgba(255, 255, 255, 0.1);
            transform: translateY(-2px);
        }

        .nav-link::after {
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

        .nav-link:hover::after {
            width: 70%;
            left: 15%;
        }

        /* Hero Section - Professional Gradient */
        .hero-section {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 50%, var(--accent-color) 100%);
            background-size: 400% 400%;
            animation: gradientShift 15s ease infinite;
            color: var(--text-white);
            padding: 160px 0 120px;
            position: relative;
            overflow: hidden;
            min-height: 100vh;
            display: flex;
            align-items: center;
        }

        @keyframes gradientShift {
            0% {
                background-position: 0% 50%;
            }
            50% {
                background-position: 100% 50%;
            }
            100% {
                background-position: 0% 50%;
            }
        }

        /* Animated Particles Background */
        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: 
                radial-gradient(circle at 20% 50%, rgba(255,255,255,0.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(255,255,255,0.1) 0%, transparent 50%),
                radial-gradient(circle at 40% 20%, rgba(255,255,255,0.1) 0%, transparent 50%);
            animation: float 20s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% {
                transform: translateY(0) rotate(0deg);
            }
            50% {
                transform: translateY(-20px) rotate(5deg);
            }
        }

        /* Welcome Text Animation */
        .welcome-container {
            position: relative;
            z-index: 2;
        }

        /* Profile Photo Styling */
        .profile-photo-container {
            margin-bottom: var(--spacing-lg);
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .profile-photo {
            width: 200px;
            height: 200px;
            border-radius: 50%;
            object-fit: cover;
            border: 5px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            transition: var(--transition-slow);
            animation: fadeInUp 1s ease-out 0.3s forwards, floatPhoto 6s ease-in-out infinite 2s;
            opacity: 0;
        }

        @keyframes floatPhoto {
            0%, 100% {
                transform: translateY(0) scale(1);
            }
            50% {
                transform: translateY(-10px) scale(1.02);
            }
        }

        .profile-photo:hover {
            transform: scale(1.05);
            box-shadow: 0 25px 70px rgba(0, 0, 0, 0.4);
            border-color: rgba(255, 255, 255, 0.5);
        }

        /* Profile Photo Placeholder */
        .profile-photo-placeholder {
            width: 200px;
            height: 200px;
            border-radius: 50%;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.2) 0%, rgba(255, 255, 255, 0.1) 100%);
            border: 5px solid rgba(255, 255, 255, 0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            transition: var(--transition-slow);
            animation: fadeInUp 1s ease-out 0.3s forwards, floatPhoto 6s ease-in-out infinite 2s;
            opacity: 0;
        }

        .profile-photo-placeholder i {
            font-size: 5rem;
            color: rgba(255, 255, 255, 0.7);
        }

        @media (max-width: 768px) {
            .profile-photo,
            .profile-photo-placeholder {
                width: 150px;
                height: 150px;
            }

            .profile-photo-placeholder i {
                font-size: 4rem;
            }
        }

        .welcome-title {
            font-size: clamp(2.5rem, 5vw, 4.5rem);
            font-weight: 800;
            margin-bottom: var(--spacing-md);
            background: linear-gradient(135deg, #ffffff 0%, #f8fafc 50%, #ffffff 100%);
            background-size: 200% auto;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            animation: shimmer 3s linear infinite, 
                       fadeInUp 1s ease-out, 
                       moveText 6s ease-in-out infinite 1s;
            text-shadow: 0 0 40px rgba(255,255,255,0.3);
            letter-spacing: -0.5px;
            display: inline-block;
            white-space: nowrap;
            line-height: 1.1;
        }

        @keyframes shimmer {
            0% {
                background-position: 0% center;
            }
            100% {
                background-position: 200% center;
            }
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Animasi gerak teks (kombinasi horizontal dan vertikal) */
        @keyframes moveText {
            0%, 100% {
                transform: translate(0, 0) rotate(0deg);
            }
            25% {
                transform: translate(40px, -15px) rotate(2deg);
            }
            50% {
                transform: translate(0, -25px) rotate(0deg);
            }
            75% {
                transform: translate(-40px, -15px) rotate(-2deg);
            }
        }

        .welcome-subtitle {
            font-size: clamp(1.2rem, 2.5vw, 1.5rem);
            font-weight: 400;
            margin-bottom: var(--spacing-md);
            opacity: 0;
            animation: fadeInUp 1s ease-out 0.5s forwards;
            letter-spacing: 0.5px;
            line-height: 1.6;
            color: rgba(255, 255, 255, 0.95);
        }

        .welcome-description {
            font-size: clamp(1rem, 1.5vw, 1.1rem);
            margin-bottom: var(--spacing-xl);
            opacity: 0;
            animation: fadeInUp 1s ease-out 1s forwards;
            line-height: 1.8;
            max-width: 700px;
            margin-left: auto;
            margin-right: auto;
            padding: 0 var(--spacing-sm);
            color: rgba(255, 255, 255, 0.9);
        }

        /* Animated Button - Professional Style */
        .cta-button {
            opacity: 0;
            animation: fadeInUp 1s ease-out 1.5s forwards, pulse 2s ease-in-out infinite 2.5s;
            padding: 1rem 2.5rem;
            font-size: 1rem;
            font-weight: 600;
            border-radius: var(--border-radius-full);
            transition: var(--transition);
            box-shadow: var(--shadow-lg);
            text-transform: uppercase;
            letter-spacing: 1px;
            background: var(--bg-white);
            color: var(--primary-color);
            border: none;
        }

        .cta-button:hover {
            background: var(--bg-light);
            color: var(--primary-dark);
            transform: translateY(-3px);
            box-shadow: var(--shadow-xl);
        }

        @keyframes pulse {
            0%, 100% {
                transform: scale(1);
                box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            }
            50% {
                transform: scale(1.05);
                box-shadow: 0 15px 40px rgba(0,0,0,0.4);
            }
        }

        .cta-button:hover {
            transform: translateY(-5px) scale(1.05);
            box-shadow: 0 15px 40px rgba(0,0,0,0.4);
        }

        /* Scroll Indicator */
        .scroll-indicator {
            position: absolute;
            bottom: 30px;
            left: 50%;
            transform: translateX(-50%);
            opacity: 0;
            animation: fadeInUp 1s ease-out 2s forwards, bounce 2s ease-in-out infinite 3s;
        }

        @keyframes bounce {
            0%, 100% {
                transform: translateX(-50%) translateY(0);
            }
            50% {
                transform: translateX(-50%) translateY(-10px);
            }
        }

        /* Feature Cards - Professional & Consistent */
        .feature-card {
            transition: var(--transition-slow);
            height: 100%;
            border-radius: var(--border-radius-lg);
            overflow: hidden;
            opacity: 0;
            transform: translateY(30px);
            animation: fadeInUp 0.6s ease-out forwards;
            border: 1px solid var(--border-color);
            background: var(--bg-white);
            box-shadow: var(--shadow-sm);
        }

        .feature-card:nth-child(1) { animation-delay: 0.1s; }
        .feature-card:nth-child(2) { animation-delay: 0.2s; }
        .feature-card:nth-child(3) { animation-delay: 0.3s; }
        .feature-card:nth-child(4) { animation-delay: 0.4s; }
        .feature-card:nth-child(5) { animation-delay: 0.5s; }
        .feature-card:nth-child(6) { animation-delay: 0.6s; }
        .feature-card:nth-child(7) { animation-delay: 0.7s; }

        .feature-card:hover {
            transform: translateY(-8px);
            box-shadow: var(--shadow-xl);
            border-color: var(--primary-light);
        }

        .feature-card .card-body {
            padding: var(--spacing-xl) var(--spacing-lg);
        }

        .feature-card .card-title {
            font-size: 1.375rem;
            font-weight: 700;
            margin-bottom: var(--spacing-sm);
            color: var(--text-primary);
            line-height: 1.3;
        }

        .feature-card .card-text {
            font-size: 0.9375rem;
            line-height: 1.7;
            margin-bottom: var(--spacing-lg);
            min-height: 60px;
            color: var(--text-secondary);
        }

        .feature-icon {
            font-size: 3.5rem;
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: var(--spacing-md);
            transition: var(--transition);
            display: inline-block;
        }

        .feature-card:hover .feature-icon {
            transform: scale(1.15) rotate(5deg);
        }

        .feature-card .btn {
            border-radius: var(--border-radius-full);
            padding: 0.625rem 1.5rem;
            font-weight: 600;
            transition: var(--transition);
            text-transform: uppercase;
            font-size: 0.8125rem;
            letter-spacing: 0.5px;
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            border: none;
            color: var(--text-white);
            box-shadow: var(--shadow-sm);
        }

        .feature-card .btn:hover {
            transform: translateX(5px);
            box-shadow: var(--shadow-md);
            background: linear-gradient(135deg, var(--primary-dark) 0%, var(--secondary-dark) 100%);
        }

        /* Section Title - Consistent Styling */
        .section-title {
            font-size: clamp(2rem, 4vw, 2.5rem);
            font-weight: 700;
            margin-bottom: var(--spacing-sm);
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            line-height: 1.2;
            letter-spacing: -0.5px;
        }

        .section-subtitle {
            font-size: 1.125rem;
            color: var(--text-secondary);
            margin-bottom: var(--spacing-2xl);
            font-weight: 400;
        }

        /* Features Section - Professional Spacing */
        #features {
            padding: var(--spacing-2xl) 0;
            background: var(--bg-light);
        }

        /* Footer - Professional & Consistent */
        footer {
            background: linear-gradient(135deg, var(--bg-dark) 0%, var(--bg-dark-secondary) 100%);
            box-shadow: 0 -5px 20px rgba(0,0,0,0.1);
            padding: var(--spacing-xl) 0 var(--spacing-lg);
            margin-top: var(--spacing-2xl);
        }

        footer h5 {
            color: var(--text-white);
            font-weight: 600;
            margin-bottom: var(--spacing-sm);
        }

        footer p {
            margin: 0;
            font-size: 0.9375rem;
            color: rgba(255, 255, 255, 0.8);
        }

        footer .small {
            color: rgba(255, 255, 255, 0.6);
        }

        /* Admin Panel Card - Consistent Design */
        .admin-card {
            background: linear-gradient(135deg, var(--bg-white) 0%, var(--bg-light) 100%);
            border-left: 4px solid var(--danger);
            box-shadow: var(--shadow-md);
        }

        .admin-card .card-title {
            font-size: 1.5rem;
            color: var(--text-primary);
            font-weight: 700;
        }

        .admin-card .card-text {
            color: var(--text-secondary);
            line-height: 1.7;
        }

        .admin-card .btn {
            border-radius: var(--border-radius-full);
            padding: 0.75rem 2rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            background: linear-gradient(135deg, var(--danger) 0%, #dc2626 100%);
            border: none;
            box-shadow: var(--shadow-md);
            transition: var(--transition);
        }

        .admin-card .btn:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
        }

        /* Responsive - Consistent Breakpoints */
        @media (max-width: 992px) {
            #features {
                padding: var(--spacing-xl) 0;
            }
        }

        @media (max-width: 768px) {
            .hero-section {
                padding: 120px 0 80px;
                min-height: 90vh;
            }

            .welcome-description br {
                display: none;
            }

            .feature-card .card-body {
                padding: var(--spacing-lg) var(--spacing-md);
            }

            .section-title {
                font-size: 2rem;
            }

            .section-subtitle {
                margin-bottom: var(--spacing-xl);
            }

            #features {
                padding: var(--spacing-xl) 0;
            }

            .navbar-brand {
                font-size: 1.25rem;
            }

            .nav-link {
                font-size: 0.9375rem;
                padding: 0.5rem 0.75rem !important;
            }

            footer {
                padding: var(--spacing-lg) 0 var(--spacing-md);
            }
        }

        @media (max-width: 576px) {
            .hero-section {
                padding: 100px 0 60px;
            }

            .feature-card {
                margin-bottom: var(--spacing-md);
            }

            .feature-card .card-body {
                padding: var(--spacing-md);
            }
        }

        /* Smooth Scroll */
        html {
            scroll-behavior: smooth;
        }

        /* Additional Consistency Improvements */
        .container {
            max-width: 1200px;
        }

        /* Button Consistency */
        .btn-primary {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            border: none;
            color: var(--text-white);
            font-weight: 600;
            transition: var(--transition);
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, var(--primary-dark) 0%, var(--secondary-dark) 100%);
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }

        /* Card Consistency */
        .card {
            border: 1px solid var(--border-color);
            border-radius: var(--border-radius-lg);
            transition: var(--transition);
        }

        /* Text Color Consistency */
        .text-muted {
            color: var(--text-secondary) !important;
        }

        /* Section Background Consistency */
        section {
            padding: var(--spacing-2xl) 0;
        }

        /* Link Consistency */
        a {
            text-decoration: none;
            transition: var(--transition);
        }

        a:hover {
            text-decoration: none;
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

        [data-theme="dark"] .card {
            background-color: var(--bg-white);
            border-color: var(--border-color);
            color: var(--text-primary);
        }

        [data-theme="dark"] .feature-card {
            background-color: var(--bg-white);
            border-color: var(--border-color);
        }

        [data-theme="dark"] .feature-card .card-title {
            color: var(--text-primary);
        }

        [data-theme="dark"] .feature-card .card-text {
            color: var(--text-secondary);
        }

        [data-theme="dark"] #features {
            background-color: var(--bg-light);
        }

        [data-theme="dark"] .admin-card {
            background: linear-gradient(135deg, var(--bg-white) 0%, var(--bg-gray) 100%);
        }

        [data-theme="dark"] .admin-card .card-title,
        [data-theme="dark"] .admin-card .card-text {
            color: var(--text-primary);
        }

        [data-theme="dark"] .section-title {
            background: linear-gradient(135deg, var(--primary-light) 0%, var(--secondary-light) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        [data-theme="dark"] .section-subtitle {
            color: var(--text-secondary);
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
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="<?= base_url('/') ?>">
                <i class="bi bi-house-door"></i> FATHUL BARI
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url('aktivitas') ?>">Aktivitas Harian</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url('biodata-cv') ?>">Biodata CV</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url('pendidikan') ?>">Riwayat Pendidikan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url('auth/login') ?>">Admin Panel</a>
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

    <!-- Hero Section -->
    <div class="hero-section">
        <div class="container text-center welcome-container">
            <!-- Profile Photo -->
            <div class="profile-photo-container">
                <?php 
                // Cek apakah ada foto profil
                $profilePhoto = $profilePhoto ?? null;
                $photoPath = null;
                
                if (!empty($profilePhoto)) {
                    // Path foto profil di folder uploads/profile
                    $photoFile = ROOTPATH . 'public/uploads/profile/' . $profilePhoto;
                    if (file_exists($photoFile)) {
                        // Encode filename untuk handle karakter khusus dalam URL
                        $encodedFilename = urlencode($profilePhoto);
                        
                        // Coba akses langsung via public folder (tanpa melalui controller)
                        // Jika tidak berhasil, akan fallback ke placeholder
                        $photoPath = base_url('uploads/profile/' . $encodedFilename);
                    }
                }
                
                if ($photoPath): 
                ?>
                    <img src="<?= esc($photoPath) ?>" 
                         alt="Profile Photo" 
                         class="profile-photo"
                         loading="eager"
                         onerror="console.error('Failed to load image:', this.src); this.style.display='none'; this.nextElementSibling.style.display='flex';">
                    <div class="profile-photo-placeholder" style="display: none;">
                        <i class="bi bi-person-circle"></i>
                    </div>
                <?php else: ?>
                    <div class="profile-photo-placeholder">
                        <i class="bi bi-person-circle"></i>
                    </div>
                <?php endif; ?>
            </div>

            <h1 class="welcome-title">Welcome to My Portfolio</h1>
            <p class="welcome-subtitle">Professional Web Application with Complete Features</p>
            <p class="welcome-description">
                A comprehensive platform to manage daily activities, CV biodata, education history,<br>
                portfolio, certificates, and blog with modern and user-friendly interface.
            </p>
            <a href="#features" class="btn btn-light btn-lg cta-button">
                <i class="bi bi-arrow-down"></i> Explore Features
            </a>
        </div>
        <div class="scroll-indicator">
            <i class="bi bi-chevron-down" style="font-size: 2rem;"></i>
        </div>
    </div>

    <!-- Features Section -->
    <div id="features" class="container">
        <div class="text-center">
            <h2 class="section-title">Application Features</h2>
            <p class="section-subtitle">Select menu to access available features</p>
        </div>

        <div class="row g-4 mt-4">
            <!-- Aktivitas Harian -->
            <div class="col-md-4">
                <div class="card feature-card border-0 shadow-sm">
                    <div class="card-body text-center p-4">
                        <i class="bi bi-calendar-check feature-icon"></i>
                        <h4 class="card-title fw-bold">Daily Activities</h4>
                        <p class="card-text text-muted">
                            View and manage daily activities with search, filter, sorting, and pagination features.
                        </p>
                        <a href="<?= base_url('aktivitas') ?>" class="btn btn-primary">
                            <i class="bi bi-arrow-right me-2"></i>View Activities
                        </a>
                    </div>
                </div>
            </div>

            <!-- Biodata CV -->
            <div class="col-md-4">
                <div class="card feature-card border-0 shadow-sm">
                    <div class="card-body text-center p-4">
                        <i class="bi bi-person-badge feature-icon"></i>
                        <h4 class="card-title fw-bold">CV Biodata</h4>
                        <p class="card-text text-muted">
                            View professional CV with complete information: work experience, education, and skills.
                        </p>
                        <a href="<?= base_url('biodata-cv') ?>" class="btn btn-primary">
                            <i class="bi bi-arrow-right me-2"></i>View CV
                        </a>
                    </div>
                </div>
            </div>

            <!-- Riwayat Pendidikan -->
            <div class="col-md-4">
                <div class="card feature-card border-0 shadow-sm">
                    <div class="card-body text-center p-4">
                        <i class="bi bi-mortarboard feature-icon"></i>
                        <h4 class="card-title fw-bold">Education History</h4>
                        <p class="card-text text-muted">
                            View education history from elementary school to university level.
                        </p>
                        <a href="<?= base_url('pendidikan') ?>" class="btn btn-primary">
                            <i class="bi bi-arrow-right me-2"></i>View Education
                        </a>
                    </div>
                </div>
            </div>

            <!-- Portfolio -->
            <div class="col-md-4">
                <div class="card feature-card border-0 shadow-sm">
                    <div class="card-body text-center p-4">
                        <i class="bi bi-briefcase feature-icon"></i>
                        <h4 class="card-title fw-bold">Portfolio</h4>
                        <p class="card-text text-muted">
                            View projects and works that have been created with various technologies.
                        </p>
                        <a href="<?= base_url('portfolio') ?>" class="btn btn-primary">
                            <i class="bi bi-arrow-right me-2"></i>View Portfolio
                        </a>
                    </div>
                </div>
            </div>

            <!-- Sertifikat -->
            <div class="col-md-4">
                <div class="card feature-card border-0 shadow-sm">
                    <div class="card-body text-center p-4">
                        <i class="bi bi-award feature-icon"></i>
                        <h4 class="card-title fw-bold">Certificates</h4>
                        <p class="card-text text-muted">
                            View certificates and certifications that have been obtained.
                        </p>
                        <a href="<?= base_url('sertifikat') ?>" class="btn btn-primary">
                            <i class="bi bi-arrow-right me-2"></i>View Certificates
                        </a>
                    </div>
                </div>
            </div>

            <!-- Blog -->
            <div class="col-md-4">
                <div class="card feature-card border-0 shadow-sm">
                    <div class="card-body text-center p-4">
                        <i class="bi bi-journal-text feature-icon"></i>
                        <h4 class="card-title fw-bold">Blog</h4>
                        <p class="card-text text-muted">
                            Read articles and writings about technology, tips, and tutorials.
                        </p>
                        <a href="<?= base_url('blog') ?>" class="btn btn-primary">
                            <i class="bi bi-arrow-right me-2"></i>View Blog
                        </a>
                    </div>
                </div>
            </div>

            <!-- Contact -->
            <div class="col-md-4">
                <div class="card feature-card border-0 shadow-sm">
                    <div class="card-body text-center p-4">
                        <i class="bi bi-envelope feature-icon"></i>
                        <h4 class="card-title fw-bold">Contact Me</h4>
                        <p class="card-text text-muted">
                            Send a message to contact me through the contact form.
                        </p>
                        <a href="<?= base_url('contact') ?>" class="btn btn-primary">
                            <i class="bi bi-arrow-right me-2"></i>Contact
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Admin Panel Card -->
        <div class="row mt-5">
            <div class="col-12">
                <div class="card border-0 admin-card">
                    <div class="card-body p-4">
                        <div class="row align-items-center">
                            <div class="col-lg-8 col-md-7 mb-3 mb-md-0">
                                <h4 class="card-title mb-3">
                                    <i class="bi bi-shield-lock text-danger me-2"></i> Admin Panel
                                </h4>
                                <p class="card-text mb-0">
                                    Access admin panel to manage data: Daily Activities, CV Biodata, and Education History.
                                    Complete features: Create, Read, Update, Delete with search, filter, sorting, and pagination.
                                </p>
                            </div>
                            <div class="col-lg-4 col-md-5 text-md-end text-center">
                                <a href="<?= base_url('auth/login') ?>" class="btn btn-danger btn-lg">
                                    <i class="bi bi-gear me-2"></i> Admin Login
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Dark Mode Toggle
        (function() {
            const darkModeToggle = document.getElementById('darkModeToggle');
            const darkModeIcon = document.getElementById('darkModeIcon');
            const html = document.documentElement;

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
        })();

        // Smooth scroll
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.style.backgroundColor = 'rgba(33, 37, 41, 0.95)';
                navbar.style.backdropFilter = 'blur(10px)';
            } else {
                navbar.style.backgroundColor = '';
                navbar.style.backdropFilter = '';
            }
        });

        // Intersection Observer for fade-in animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        // Observe feature cards
        document.querySelectorAll('.feature-card').forEach(card => {
            observer.observe(card);
        });

        // Add parallax effect to hero section
        window.addEventListener('scroll', function() {
            const scrolled = window.pageYOffset;
            const hero = document.querySelector('.hero-section');
            if (hero && scrolled < window.innerHeight) {
                hero.style.transform = `translateY(${scrolled * 0.5}px)`;
            }
        });

        // Add hover effect to cards
        document.querySelectorAll('.feature-card').forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transition = 'all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275)';
            });
        });
    </script>
</body>
</html>
