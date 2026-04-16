<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= $_SESSION['csrf_token'] ?? '' ?>">
    <title><?= isset($page_title) ? $page_title : 'Panel de Administración - Aitanas Fablab' ?></title>
    
    <!-- Tech-Corporate Core Styles -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <!-- Link to the Global UI/UX Redesign Stylesheet -->
    <link rel="stylesheet" href="<?=BASE_URL?>/assets/css/styles.css">
    
    <!-- SweetAlert2 for notifications -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        /* Admin Tech-Corporate Layout Rules */
        body {
            background-color: var(--bg-main);
        }
        
        /* Mobile Navbar for Admin */
        .admin-navbar-mobile {
            background-color: var(--core-primary) !important;
            border-bottom: 2px solid var(--accent-cyan);
        }

        /* Responsive Sidebar Layout */
        @media (min-width: 992px) {
            body { 
                padding-left: 260px; /* Sidebar width */
            }
            .admin-navbar-mobile { 
                display: none !important; 
            }
            .main-content-area { 
                width: 100%;
                min-height: 100vh;
            }
            .offcanvas-lg { 
                position: fixed !important; 
                top: 0; 
                left: 0;
            }
        }
        @media (max-width: 991px) {
            body { 
                padding-left: 0; 
            }
            .admin-navbar-mobile { 
                display: flex !important; 
            }
            .main-content-area {
                width: 100%;
            }
            .offcanvas-open { 
                overflow: hidden !important; 
            }
        }

        /* Sidebar Corporate Styling overrides */
        .corporate-sidebar {
            background-color: var(--core-primary) !important;
            border-right: 1px solid rgba(255, 255, 255, 0.05);
            box-shadow: 4px 0 20px rgba(0, 0, 0, 0.2);
            overflow-x: hidden !important;
        }
        
        /* Custom thin scrollbar to naturally preserve sidebar width */
        .corporate-sidebar::-webkit-scrollbar {
            width: 5px;
        }
        .corporate-sidebar::-webkit-scrollbar-track {
            background: transparent;
        }
        .corporate-sidebar::-webkit-scrollbar-thumb {
            background-color: rgba(255, 255, 255, 0.15);
            border-radius: 10px;
        }
        .corporate-sidebar::-webkit-scrollbar-thumb:hover {
            background-color: rgba(255, 255, 255, 0.3);
        }
        
        .corporate-sidebar .nav-link {
            transition: all 0.3s ease;
            color: rgba(255, 255, 255, 0.9) !important; /* Brighter for readability */
            font-weight: 500;
            border-radius: 8px;
            margin-bottom: 4px;
        }

        .corporate-sidebar .nav-link:hover, 
        .corporate-sidebar .nav-link.active {
            color: #ffffff !important;
            background-color: var(--core-secondary) !important;
            transform: translateX(5px);
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.4);
        }
        
        .corporate-sidebar .nav-link i {
            color: var(--accent-cyan) !important;
        }

        /* Improve contrast of muted text in dark sidebar */
        .corporate-sidebar .text-muted,
        .corporate-sidebar .sidebar-heading {
            color: rgba(255, 255, 255, 0.45) !important;
        }

        /* Universal Card Enhancements for Admin */
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.03);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            background-color: #ffffff;
        }
        .card-header {
            background-color: #ffffff;
            border-bottom: 1px solid rgba(0,0,0,0.05);
            border-top-left-radius: 12px !important;
            border-top-right-radius: 12px !important;
            font-weight: 600;
        }
        /* ── Admin Design System ── */

        /* Page header */
        .admin-page-header { margin-bottom: 2rem; }
        .admin-page-header h2 { font-size: 1.65rem; font-weight: 800; letter-spacing: -0.02em; color: #0f172a; }
        .admin-page-header p  { color: #64748b; font-size: .9rem; margin: 0; }

        /* Standard card */
        .admin-card { border: none !important; border-radius: 16px !important; box-shadow: 0 2px 12px rgba(0,0,0,.06) !important; background: #fff; }
        .admin-card .card-header-bar {
            padding: .85rem 1.25rem;
            border-bottom: 1px solid #f1f5f9;
            border-radius: 16px 16px 0 0;
            display: flex; align-items: center; gap: .5rem;
            font-weight: 700; font-size: .85rem; text-transform: uppercase; letter-spacing: .05em; color: #475569;
        }
        .admin-card .card-header-bar i { color: #2563eb; font-size: 1rem; }

        /* Admin table */
        .admin-table thead th {
            background: #f8fafc; color: #94a3b8; font-size: .75rem;
            text-transform: uppercase; letter-spacing: .06em; font-weight: 600;
            padding: .85rem 1rem; border: none;
        }
        .admin-table tbody tr { border-color: #f1f5f9; }
        .admin-table tbody tr:hover { background: #f8fafc; }
        .admin-table tbody td { padding: .85rem 1rem; vertical-align: middle; }
        .admin-table tbody tr:last-child td { border-bottom: none; }

        /* Status badges */
        .badge-active   { background: rgba(16,185,129,.12); color: #059669; border: 1px solid rgba(16,185,129,.25); }
        .badge-inactive { background: rgba(100,116,139,.1); color: #64748b; border: 1px solid rgba(100,116,139,.2); }
        .badge-warning  { background: rgba(245,158,11,.12); color: #d97706; border: 1px solid rgba(245,158,11,.25); }

        /* Image upload zone */
        .img-upload-zone {
            border: 2px dashed #cbd5e1; border-radius: 12px;
            padding: 1.5rem; text-align: center; cursor: pointer;
            transition: all .2s ease; background: #f8fafc; position: relative;
        }
        .img-upload-zone:hover, .img-upload-zone.drag-over {
            border-color: #2563eb; background: rgba(37,99,235,.04);
        }
        .img-upload-zone input[type=file] {
            position: absolute; inset: 0; opacity: 0; cursor: pointer; width: 100%; height: 100%;
        }
        .img-preview-box {
            width: 100%; border-radius: 10px; overflow: hidden;
            background: #f1f5f9; position: relative; min-height: 180px;
            display: flex; align-items: center; justify-content: center;
        }
        .img-preview-box img { width: 100%; height: 180px; object-fit: cover; display: block; }
        .img-preview-placeholder { color: #94a3b8; text-align: center; padding: 2rem; }
        .img-preview-placeholder i { font-size: 2.5rem; display: block; margin-bottom: .5rem; }

        /* Form styling */
        .admin-form-label { font-size: .78rem; font-weight: 700; text-transform: uppercase;
            letter-spacing: .06em; color: #64748B; margin-bottom: .35rem; display: block; }
        .admin-form-control { background: #f8fafc !important; border: 1.5px solid #e2e8f0 !important;
            border-radius: 10px !important; padding: .65rem 1rem; transition: border-color .15s; }
        .admin-form-control:focus { border-color: #2563eb !important; box-shadow: 0 0 0 3px rgba(37,99,235,.1) !important; }

        /* Stat summary cards */
        .stat-mini { border-radius: 14px; padding: 1rem 1.25rem; background: #fff;
            box-shadow: 0 2px 8px rgba(0,0,0,.06); border: none; }
        .stat-mini .stat-value { font-size: 1.8rem; font-weight: 800; line-height: 1; color: #0f172a; }
        .stat-mini .stat-label { font-size: .75rem; text-transform: uppercase; letter-spacing: .05em; color: #94a3b8; margin-top: .2rem; }
        .stat-mini .stat-icon { width: 46px; height: 46px; border-radius: 12px;
            display: flex; align-items: center; justify-content: center; font-size: 1.3rem; }

        /* Action buttons */
        .btn-action { width: 34px; height: 34px; padding: 0; display: inline-flex;
            align-items: center; justify-content: center; border-radius: 8px; }
    </style>
</head>
<body>

<!-- Mobile Header Trigger -->
<nav class="navbar navbar-dark admin-navbar-mobile shadow-sm sticky-top">
    <div class="container-fluid">
        <a href="<?=BASE_URL?>/" class="navbar-brand fw-bold text-uppercase tracking-wider text-decoration-none text-white">
            <span class="text-primary">Aitanas</span> Fablab
        </a>
        <button class="btn btn-outline-light border-0" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarMenu" aria-controls="sidebarMenu">
            <i class="bi bi-list fs-3"></i>
        </button>
    </div>
</nav>

<!-- Sidebar Include -->
<?php require_once '../app/views/admin/layout/sidebar.php'; ?>

<!-- Main Content Area Wrapper -->
<div class="main-content-area">
    <div class="container-fluid p-4 p-xl-5">
