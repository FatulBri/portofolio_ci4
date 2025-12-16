<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Portofolio - Muhamad Fathul Bari') ?></title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="<?= base_url('uploads/favicon.ico') ?>">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.css">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Custom CSS -->
    <style>
        /* Professional Color Palette - Consistent with Home Page */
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
            
            --sidebar-width: 260px;
        }
        
        * {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-size: 15px;
            line-height: 1.6;
            color: var(--text-primary);
            background-color: var(--bg-light);
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        
        h1, h2, h3, h4, h5, h6 {
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: var(--spacing-sm);
            line-height: 1.2;
        }
        
        h1 { font-size: clamp(2rem, 4vw, 2.5rem); }
        h2 { font-size: clamp(1.75rem, 3vw, 2rem); }
        h3 { font-size: clamp(1.5rem, 2.5vw, 1.75rem); }
        h4 { font-size: clamp(1.25rem, 2vw, 1.5rem); }
        h5 { font-size: clamp(1.1rem, 1.5vw, 1.25rem); }
        h6 { font-size: 1rem; }
        
        .card {
            border: 1px solid var(--border-color);
            box-shadow: var(--shadow-sm);
            border-radius: var(--border-radius-lg);
            margin-bottom: var(--spacing-md);
            transition: var(--transition);
            background: var(--bg-white);
        }
        
        .card:hover {
            box-shadow: var(--shadow-md);
            transform: translateY(-2px);
        }
        
        .card-header {
            background: linear-gradient(135deg, var(--bg-white) 0%, var(--bg-light) 100%);
            border-bottom: 1px solid var(--border-color);
            padding: var(--spacing-sm) var(--spacing-md);
            font-weight: 600;
            color: var(--text-primary);
            border-radius: var(--border-radius-lg) var(--border-radius-lg) 0 0;
        }
        
        .btn {
            font-weight: 600;
            border-radius: var(--border-radius);
            padding: 0.625rem 1.25rem;
            transition: var(--transition);
            border: none;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: var(--text-white);
        }
        
        .btn-primary:hover {
            background: linear-gradient(135deg, var(--primary-dark) 0%, var(--secondary-dark) 100%);
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }
        
        .btn-secondary {
            background: var(--text-secondary);
            color: var(--text-white);
        }
        
        .btn-secondary:hover {
            background: var(--text-primary);
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }
        
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }
        
        .btn-sm {
            padding: 0.375rem 0.75rem;
            font-size: 0.875rem;
        }
        
        .table {
            font-size: 0.9375rem;
            margin-bottom: 0;
            border-radius: var(--border-radius);
            overflow: hidden;
        }
        
        .table thead th {
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.8125rem;
            letter-spacing: 0.5px;
            color: var(--text-secondary);
            border-bottom: 2px solid var(--border-color);
            background: linear-gradient(135deg, var(--bg-light) 0%, var(--bg-gray) 100%);
            padding: var(--spacing-sm);
        }
        
        .table tbody td {
            padding: var(--spacing-sm);
            vertical-align: middle;
            color: var(--text-primary);
        }
        
        .table-striped > tbody > tr:nth-of-type(odd) > td {
            background-color: var(--bg-light);
        }
        
        .table tbody tr:hover {
            background-color: rgba(79, 70, 229, 0.05);
            transition: var(--transition-fast);
        }
        
        .form-label {
            font-weight: 500;
            margin-bottom: 0.5rem;
            color: #495057;
            font-size: 0.9rem;
        }
        
        .form-control, .form-select {
            border-radius: var(--border-radius);
            border: 1px solid var(--border-color);
            padding: 0.625rem 0.875rem;
            font-size: 0.9375rem;
            transition: var(--transition);
            background: var(--bg-white);
        }
        
        .form-control:focus, .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(79, 70, 229, 0.15);
            outline: none;
        }
        
        .form-label {
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 0.5rem;
        }
        
        .badge {
            font-weight: 600;
            padding: 0.4em 0.75em;
            font-size: 0.8125rem;
            border-radius: var(--border-radius-sm);
        }
        
        .badge.bg-primary {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%) !important;
        }
        
        .alert {
            border-radius: var(--border-radius-lg);
            border: none;
            box-shadow: var(--shadow-sm);
            padding: var(--spacing-sm) var(--spacing-md);
        }
        
        .alert-success {
            background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
            color: #065f46;
        }
        
        .alert-danger {
            background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
            color: #991b1b;
        }
        
        .page-header {
            margin-bottom: var(--spacing-xl);
            padding-bottom: var(--spacing-md);
            border-bottom: 2px solid var(--border-color);
        }
        
        .page-header h2 {
            margin-bottom: 0.5rem;
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .page-header p {
            color: var(--text-secondary);
            margin-bottom: 0;
            font-size: 1.0625rem;
        }
        
        .text-muted {
            color: var(--text-secondary) !important;
        }
        
        .container {
            max-width: 1200px;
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

        [data-theme="dark"] .card-header {
            background: linear-gradient(135deg, var(--bg-white) 0%, var(--bg-gray) 100%);
            border-bottom-color: var(--border-color);
            color: var(--text-primary);
        }

        [data-theme="dark"] .table thead th {
            background: linear-gradient(135deg, var(--bg-gray) 0%, var(--bg-white) 100%);
            color: var(--text-secondary);
            border-bottom-color: var(--border-color);
        }

        [data-theme="dark"] .table tbody td {
            color: var(--text-primary);
        }

        [data-theme="dark"] .table-striped > tbody > tr:nth-of-type(odd) > td {
            background-color: rgba(255, 255, 255, 0.03);
        }

        [data-theme="dark"] .form-control,
        [data-theme="dark"] .form-select {
            background-color: var(--bg-white);
            border-color: var(--border-color);
            color: var(--text-primary);
        }

        [data-theme="dark"] .form-control:focus,
        [data-theme="dark"] .form-select:focus {
            background-color: var(--bg-white);
            border-color: var(--primary-color);
            color: var(--text-primary);
        }

        [data-theme="dark"] .page-header {
            border-bottom-color: var(--border-color);
        }

        [data-theme="dark"] .page-header h2 {
            background: linear-gradient(135deg, var(--primary-light) 0%, var(--secondary-light) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        [data-theme="dark"] .page-header p {
            color: var(--text-secondary);
        }

        [data-theme="dark"] .alert-success {
            background: linear-gradient(135deg, #064e3b 0%, #065f46 100%);
            color: #d1fae5;
        }

        [data-theme="dark"] .alert-danger {
            background: linear-gradient(135deg, #7f1d1d 0%, #991b1b 100%);
            color: #fee2e2;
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
