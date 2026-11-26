<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Submeter Billing System') ?></title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bs-body-font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            --primary-gradient: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            --elec-color: #f59e0b;
            --elec-bg: #fffbeb;
            --water-color: #0284c7;
            --water-bg: #f0f9ff;
        }
        body {
            background-color: #f8fafc;
            color: #1e293b;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .navbar-custom {
            background: #0f172a;
            box-shadow: 0 4px 20px -2px rgba(15, 23, 42, 0.15);
        }
        .navbar-brand {
            font-weight: 700;
            letter-spacing: -0.5px;
        }
        .nav-link {
            font-weight: 500;
            color: #94a3b8 !important;
            transition: all 0.2s ease;
        }
        .nav-link:hover, .nav-link.active {
            color: #ffffff !important;
        }
        .card-custom {
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.05);
            background: #ffffff;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .card-custom:hover {
            box-shadow: 0 8px 20px -4px rgba(0, 0, 0, 0.08);
        }
        .badge-elec {
            background-color: #fef3c7;
            color: #b45309;
            font-weight: 600;
        }
        .badge-water {
            background-color: #e0f2fe;
            color: #0369a1;
            font-weight: 600;
        }
        .btn-primary-custom {
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 10px;
            padding: 0.5rem 1.2rem;
            font-weight: 600;
            transition: background 0.2s;
        }
        .btn-primary-custom:hover {
            background: #1d4ed8;
            color: white;
        }
        .stat-card {
            border-radius: 14px;
            border: 1px solid #e2e8f0;
            background: #ffffff;
            padding: 1.25rem;
        }
        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }
        .footer {
            margin-top: auto;
            border-top: 1px solid #e2e8f0;
            background: #ffffff;
            padding: 1rem 0;
            color: #64748b;
            font-size: 0.875rem;
        }

        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(12px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes pulseGlow {
            0%, 100% {
                box-shadow: 0 0 0 0 rgba(37, 99, 235, 0.4);
            }
            50% {
                box-shadow: 0 0 0 6px rgba(37, 99, 235, 0);
            }
        }

        .animate-fade-in {
            animation: fadeInUp 0.35s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }

        .pulse-subtle {
            animation: pulseGlow 2.5s infinite;
        }

        /* Mobile Optimizations - Compact Fit & Minimalist Spacing */
        @media (max-width: 767.98px) {
            .container {
                padding-left: 0.75rem;
                padding-right: 0.75rem;
            }
            .card-custom {
                border-radius: 10px;
            }
            .card-header {
                padding: 0.65rem 0.85rem !important;
            }
            .card-body {
                padding: 0.85rem !important;
            }
            .stat-card {
                padding: 0.75rem !important;
                border-radius: 10px;
            }
            .stat-card h3, .stat-card h4 {
                font-size: 1.15rem !important;
            }
            .stat-icon {
                width: 36px;
                height: 36px;
                font-size: 1.15rem;
                border-radius: 8px;
            }
            .form-control, .form-select {
                min-height: 38px;
                font-size: 0.9rem;
            }
            .btn {
                min-height: 38px;
                font-size: 0.85rem;
            }
            .btn-sm {
                min-height: 30px;
                padding: 0.25rem 0.65rem;
                font-size: 0.78rem;
            }
            .table-responsive {
                border-radius: 8px;
                border: 1px solid #e2e8f0;
            }
            .table > :not(caption) > * > * {
                padding: 0.45rem 0.5rem;
                font-size: 0.85rem;
            }
        }

        /* Mobile Top Header Bar - Ultra Compact 40px Height */
        .mobile-top-bar {
            height: 40px !important;
            min-height: 40px !important;
            max-height: 40px !important;
            background: #0f172a !important;
            z-index: 1030;
            padding: 0 0.85rem !important;
        }

        /* Mobile Sticky Bottom Navigation */
        .mobile-sticky-bottom-nav {
            z-index: 1040;
            height: 52px;
            background: #ffffff;
            border-top: 1px solid #e2e8f0;
            box-shadow: 0 -2px 10px rgba(0, 0, 0, 0.05);
        }
        .bottom-nav-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: #64748b;
            text-decoration: none;
            font-size: 0.65rem;
            font-weight: 600;
            padding: 2px 6px;
            transition: all 0.15s ease;
            min-width: 52px;
            border-radius: 6px;
        }
        .bottom-nav-item i {
            font-size: 1.15rem;
            line-height: 1;
            margin-bottom: 2px;
        }
        .bottom-nav-item:hover {
            color: #2563eb;
        }
        .bottom-nav-item.active {
            color: #2563eb !important;
        }
        .bottom-nav-action-btn {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-decoration: none;
            color: #64748b;
            font-size: 0.65rem;
            font-weight: 600;
            position: relative;
            top: -10px;
        }
        .bottom-nav-action-btn .action-circle {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: transform 0.2s ease, background 0.2s;
            border: 2.5px solid #ffffff;
            box-shadow: 0 4px 10px rgba(37, 99, 235, 0.35);
        }
        .bottom-nav-action-btn:hover .action-circle {
            transform: scale(1.08);
            background: #1d4ed8 !important;
        }

        /* Utility Selection Card in Create Bill Modal */
        .utility-select-card {
            transition: transform 0.18s ease, box-shadow 0.18s ease, border-color 0.18s ease;
            background: #ffffff;
            cursor: pointer;
        }
        .utility-select-card:hover, .utility-select-card:active {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08) !important;
        }

        /* Responsive Body Spacing on Mobile to accommodate bottom nav */
        @media (max-width: 991.98px) {
            body {
                padding-bottom: 58px;
            }
        }

        /* Mobile-friendly & interactive date input styling */
        input[type="date"] {
            cursor: pointer;
            position: relative;
        }
        @media (max-width: 768px) {
            input[type="date"] {
                font-size: 16px !important; /* Prevents auto-zoom on iOS */
                min-height: 46px;
                padding-top: 0.5rem;
                padding-bottom: 0.5rem;
                touch-action: manipulation;
                -webkit-appearance: none;
            }
            .input-group:has(input[type="date"]) .input-group-text {
                min-height: 46px;
                font-size: 1.1rem;
            }
        }
        /* Quick interactive date chips */
        .date-quick-chips {
            display: flex;
            align-items: center;
            overflow-x: auto;
            white-space: nowrap;
            gap: 6px;
            padding: 4px 2px 2px 2px;
            -webkit-overflow-scrolling: touch;
            scrollbar-width: none;
        }
        .date-quick-chips::-webkit-scrollbar {
            display: none;
        }
        .date-quick-chip {
            border-radius: 50rem;
            font-size: 0.72rem;
            font-weight: 500;
            padding: 4px 10px;
            background-color: #f8fafc;
            color: #475569;
            border: 1px solid #cbd5e1;
            cursor: pointer;
            transition: all 0.15s ease-in-out;
            user-select: none;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            flex-shrink: 0;
            text-decoration: none;
        }
        .date-quick-chip:hover {
            background-color: #e2e8f0;
            color: #1e293b;
        }
        .date-quick-chip:active, .date-quick-chip.active {
            background-color: #2563eb;
            color: #ffffff;
            border-color: #2563eb;
            transform: scale(0.96);
        }
        .date-quick-chip.chip-success:active, .date-quick-chip.chip-success.active {
            background-color: #16a34a;
            color: #ffffff;
            border-color: #16a34a;
        }
        .date-picker-trigger {
            cursor: pointer;
            transition: background 0.15s ease, color 0.15s ease;
        }
        .date-picker-trigger:hover, .date-picker-trigger:active {
            background-color: #f1f5f9;
        }

        /* Fullscreen Mobile Date Picker Modal */
        #mobileDatePickerModal {
            z-index: 1075 !important;
        }
        @media (max-width: 767.98px) {
            #mobileDatePickerModal.modal-fullscreen-md-down .modal-dialog {
                width: 100vw !important;
                max-width: none !important;
                height: 100vh !important;
                margin: 0 !important;
            }
            #mobileDatePickerModal.modal-fullscreen-md-down .modal-content {
                height: 100vh !important;
                border-radius: 0 !important;
                display: flex;
                flex-direction: column;
            }
            #mobileDatePickerModal.modal-fullscreen-md-down .modal-body {
                flex: 1 1 auto;
                overflow-y: auto;
                -webkit-overflow-scrolling: touch;
            }
            #mobileDatePickerModal.modal-fullscreen-md-down .modal-footer {
                flex-shrink: 0;
                padding-bottom: calc(0.85rem + env(safe-area-inset-bottom, 0px));
            }
        }
        .mdp-preview-card {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            color: #ffffff;
            border-radius: 14px;
            padding: 1.1rem;
        }
        .mdp-calendar-header th {
            text-align: center;
            font-size: 0.78rem;
            font-weight: 700;
            color: #64748b;
            padding: 6px 0;
            text-transform: uppercase;
        }
        .mdp-day-cell {
            text-align: center;
            padding: 3px 0;
        }
        .mdp-day-btn {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            border: 1px solid transparent;
            background: transparent;
            font-size: 0.95rem;
            font-weight: 500;
            color: #1e293b;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: all 0.15s ease;
            cursor: pointer;
            touch-action: manipulation;
        }
        .mdp-day-btn:hover {
            background-color: #f1f5f9;
        }
        .mdp-day-btn.mdp-today {
            border: 2px solid #2563eb;
            font-weight: 700;
            color: #2563eb;
        }
        .mdp-day-btn.mdp-selected {
            background-color: #2563eb !important;
            color: #ffffff !important;
            font-weight: 700;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.4);
            transform: scale(1.08);
            border-color: #2563eb;
        }
        .mdp-day-btn:disabled, .mdp-day-btn.mdp-disabled {
            color: #cbd5e1 !important;
            pointer-events: none;
            background: transparent !important;
            opacity: 0.4;
        }

        /* Global Spinner Overlay */
        #globalSpinner {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            background: rgba(15, 23, 42, 0.55);
            backdrop-filter: blur(4px);
            z-index: 99999;
            display: none;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            transition: opacity 0.2s ease;
        }
        .spinner-card {
            background: rgba(15, 23, 42, 0.85);
            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: 16px;
            padding: 2rem;
            display: flex;
            flex-direction: column;
            align-items: center;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.4);
        }
    </style>
</head>
<body>

    <!-- Global Loading Spinner -->
    <div id="globalSpinner">
        <div class="spinner-card text-center">
            <div class="spinner-border text-primary mb-3" style="width: 3rem; height: 3rem;" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <h6 class="fw-bold mb-1" id="spinnerText">Processing...</h6>
            <small class="text-white-50">Please wait a moment</small>
        </div>
    </div>

    <?php
    $currentUri = trim(uri_string(), '/');
    $isHomePage = ($currentUri === '' || $currentUri === 'dashboard' || (!session()->get('isLoggedIn') && in_array($currentUri, ['login', 'register'], true)));
    ?>

    <!-- Mobile Top Header Bar (Ultra-Compact 40px with smart Back button for non-home pages) -->
    <header class="mobile-top-bar d-lg-none sticky-top d-flex align-items-center justify-content-between shadow-sm">
        <?php if ($isHomePage): ?>
            <!-- Home Page Header: Menu + Brand Logo + Role Badge -->
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-link text-white p-0 text-decoration-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileLeftNav" aria-controls="mobileLeftNav" title="Open Navigation Menu">
                    <i class="bi bi-list fs-4"></i>
                </button>
                <a class="d-flex align-items-center gap-1 text-white text-decoration-none" href="<?= site_url('dashboard') ?>">
                    <i class="bi bi-speedometer2 text-primary small"></i>
                    <span class="fw-bold" style="font-size: 0.95rem;">SubMeter<span class="text-primary">Pro</span></span>
                </a>
            </div>
            <div class="d-flex align-items-center">
                <?php if (session()->get('isLoggedIn')): ?>
                    <span class="badge bg-secondary-subtle text-light border border-secondary rounded-pill px-2 py-0" style="font-size: 0.65rem;">
                        <?= strtoupper(session()->get('userRole') ?? 'USER') ?>
                    </span>
                <?php else: ?>
                    <a href="<?= site_url('login') ?>" class="btn btn-sm btn-outline-light rounded-pill px-2 py-0" style="font-size: 0.75rem;">Sign In</a>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <!-- Non-Home Page Header: Back Button + Page Title + Menu Toggle -->
            <div class="d-flex align-items-center">
                <button type="button" class="btn btn-link text-white p-0 text-decoration-none d-flex align-items-center me-2" 
                        onclick="if (window.history.length > 1) { window.history.back(); } else { window.location.href='<?= site_url('dashboard') ?>'; }" 
                        title="Back">
                    <i class="bi bi-chevron-left fs-5"></i>
                    <span class="small fw-semibold ms-1">Back</span>
                </button>
            </div>
            <div class="text-center overflow-hidden px-1 flex-grow-1">
                <span class="text-white-50 small fw-semibold text-truncate d-block" style="font-size: 0.82rem; max-width: 210px; margin: 0 auto;">
                    <?= esc($title ?? 'SubMeterPro') ?>
                </span>
            </div>
            <div class="d-flex align-items-center">
                <button class="btn btn-link text-white p-0 text-decoration-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileLeftNav" aria-controls="mobileLeftNav" title="Open Navigation Menu">
                    <i class="bi bi-list fs-4"></i>
                </button>
            </div>
        <?php endif; ?>
    </header>

    <!-- Desktop Main Navigation (Hidden on mobile) -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom sticky-top py-3 d-none d-lg-block">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="<?= site_url('dashboard') ?>">
                <span class="p-1 rounded-3 bg-primary text-white d-inline-flex align-items-center justify-content-center" style="width:32px;height:32px;">
                    <i class="bi bi-speedometer2"></i>
                </span>
                <span>SubMeter<span class="text-primary">Pro</span></span>
            </a>

            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNavbar">
                <?php if (session()->get('isLoggedIn')): ?>
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-3">
                        <li class="nav-item">
                            <a class="nav-link <?= uri_string() === 'dashboard' ? 'active' : '' ?>" href="<?= site_url('dashboard') ?>">
                                <i class="bi bi-grid-1x2 me-1"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= strpos(uri_string(), 'submeters/electricity') !== false ? 'active' : '' ?>" href="<?= site_url('submeters/electricity') ?>">
                                <i class="bi bi-lightning-charge-fill text-warning me-1"></i> Electricity Submeters
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= strpos(uri_string(), 'submeters/water') !== false ? 'active' : '' ?>" href="<?= site_url('submeters/water') ?>">
                                <i class="bi bi-droplet-fill text-info me-1"></i> Water Submeters
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= strpos(uri_string(), 'billing') !== false ? 'active' : '' ?>" href="<?= site_url('billing') ?>">
                                <i class="bi bi-receipt me-1"></i> Billing Cycles
                            </a>
                        </li>
                        <?php if (in_array(session()->get('userRole'), ['admin', 'superadmin'])): ?>
                            <li class="nav-item">
                                <a class="nav-link <?= strpos(uri_string(), 'admin') !== false ? 'active' : '' ?>" href="<?= site_url('admin/users') ?>">
                                    <i class="bi bi-shield-lock-fill text-warning me-1"></i> User Management
                                </a>
                            </li>
                        <?php endif; ?>
                    </ul>

                    <div class="d-flex align-items-center gap-3">
                        <div class="dropdown">
                            <button class="btn btn-outline-light btn-sm dropdown-toggle rounded-pill px-3 py-1" type="button" data-bs-toggle="dropdown">
                                <i class="bi bi-plus-circle me-1"></i> Create Bill
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                                <li>
                                    <a class="dropdown-item py-2" href="<?= site_url('billing/create/electricity') ?>">
                                        <i class="bi bi-lightning-charge-fill text-warning me-2"></i> New Electricity Bill
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item py-2" href="<?= site_url('billing/create/water') ?>">
                                        <i class="bi bi-droplet-fill text-info me-2"></i> New Water Bill
                                    </a>
                                </li>
                            </ul>
                        </div>

                        <div class="dropdown">
                            <button class="btn btn-dark text-light border-secondary btn-sm dropdown-toggle rounded-pill px-3 py-1 d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown">
                                <i class="bi bi-person-circle"></i>
                                <span><?= esc(session()->get('userName')) ?></span>
                                <?php if (session()->get('userRole') === 'superadmin'): ?>
                                    <span class="badge bg-purple text-white ms-1" style="background:#7c3aed; font-size: 0.65rem;">SUPERADMIN</span>
                                <?php elseif (session()->get('userRole') === 'admin'): ?>
                                    <span class="badge bg-primary text-white ms-1" style="font-size: 0.65rem;">ADMIN</span>
                                <?php endif; ?>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                                <li class="dropdown-header text-muted small pb-1"><?= esc(session()->get('userEmail')) ?></li>
                                <li class="px-3 pb-2">
                                    <span class="badge <?= session()->get('userRole') === 'superadmin' ? 'text-white' : (session()->get('userRole') === 'admin' ? 'bg-primary' : 'bg-secondary') ?>" style="<?= session()->get('userRole') === 'superadmin' ? 'background:#7c3aed;' : '' ?>">
                                        Role: <?= strtoupper(session()->get('userRole') ?? 'USER') ?>
                                    </span>
                                </li>
                                <?php if (in_array(session()->get('userRole'), ['admin', 'superadmin'])): ?>
                                    <li>
                                        <a class="dropdown-item py-2" href="<?= site_url('admin/users') ?>">
                                            <i class="bi bi-shield-lock-fill text-warning me-2"></i> User Management
                                        </a>
                                    </li>
                                <?php endif; ?>
                                <li><hr class="dropdown-divider my-1"></li>
                                <li>
                                    <a class="dropdown-item text-danger py-2" href="<?= site_url('logout') ?>">
                                        <i class="bi bi-box-arrow-right me-2"></i> Sign Out
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                <?php else: ?>
                    <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                        <li class="nav-item">
                            <a class="nav-link" href="<?= site_url('login') ?>">Sign In</a>
                        </li>
                        <li class="nav-item ms-lg-2">
                            <a class="btn btn-primary btn-sm px-3 rounded-pill" href="<?= site_url('register') ?>">Sign Up</a>
                        </li>
                    </ul>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <!-- Main Content Container -->
    <main class="container my-2 my-md-4 px-2 px-sm-3">
        <!-- Flash Messages -->
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm border-0 d-flex align-items-center gap-2" role="alert">
                <i class="bi bi-check-circle-fill text-success fs-5"></i>
                <div><?= session()->getFlashdata('success') ?></div>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show rounded-3 shadow-sm border-0 d-flex align-items-center gap-2" role="alert">
                <i class="bi bi-exclamation-triangle-fill text-danger fs-5"></i>
                <div><?= session()->getFlashdata('error') ?></div>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('errors')): ?>
            <div class="alert alert-danger alert-dismissible fade show rounded-3 shadow-sm border-0" role="alert">
                <div class="d-flex align-items-center gap-2 mb-1">
                    <i class="bi bi-exclamation-triangle-fill text-danger fs-5"></i>
                    <strong>Please check the following errors:</strong>
                </div>
                <ul class="mb-0 ps-4">
                    <?php foreach (session()->getFlashdata('errors') as $error): ?>
                        <li><?= esc($error) ?></li>
                    <?php endforeach; ?>
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?= $this->renderSection('content') ?>
    </main>

    <!-- Left Navigation Drawer (Mobile Offcanvas Sidebar) -->
    <div class="offcanvas offcanvas-start text-bg-dark border-0 shadow-lg" tabindex="-1" id="mobileLeftNav" aria-labelledby="mobileLeftNavLabel" style="background: #0f172a !important; width: 290px;">
        <div class="offcanvas-header border-bottom border-secondary py-3 px-3">
            <div class="d-flex align-items-center gap-2" id="mobileLeftNavLabel">
                <span class="p-1 rounded-3 bg-primary text-white d-inline-flex align-items-center justify-content-center" style="width:32px;height:32px;">
                    <i class="bi bi-speedometer2"></i>
                </span>
                <span class="fw-bold fs-5 text-white">SubMeter<span class="text-primary">Pro</span></span>
            </div>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body d-flex flex-column p-0">
            <?php if (session()->get('isLoggedIn')): ?>
                <!-- User Profile Header in Left Nav -->
                <div class="p-3 border-bottom border-secondary" style="background: #1e293b;">
                    <div class="d-flex align-items-center gap-3">
                        <div class="avatar-circle bg-primary text-white fs-5 fw-bold d-inline-flex align-items-center justify-content-center shadow-sm flex-shrink-0" style="width:44px;height:44px;border-radius:50%;">
                            <?= strtoupper(substr(session()->get('userName') ?? 'U', 0, 1)) ?>
                        </div>
                        <div class="overflow-hidden">
                            <strong class="text-white d-block text-truncate"><?= esc(session()->get('userName')) ?></strong>
                            <small class="text-muted d-block text-truncate"><?= esc(session()->get('userEmail')) ?></small>
                            <span class="badge <?= session()->get('userRole') === 'superadmin' ? 'text-white' : (session()->get('userRole') === 'admin' ? 'bg-primary' : 'bg-secondary') ?> mt-1" style="<?= session()->get('userRole') === 'superadmin' ? 'background:#7c3aed;' : '' ?> font-size: 0.65rem;">
                                <?= strtoupper(session()->get('userRole') ?? 'USER') ?>
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Navigation Links -->
                <div class="p-3 flex-grow-1 overflow-y-auto">
                    <div class="text-uppercase text-secondary small fw-bold mb-2 ps-2" style="font-size: 0.7rem; letter-spacing: 0.5px;">Main Menu</div>
                    <ul class="nav flex-column gap-1 mb-4">
                        <li class="nav-item">
                            <a class="nav-link rounded-3 px-3 py-2 d-flex align-items-center gap-3 <?= uri_string() === 'dashboard' ? 'active bg-primary text-white' : 'text-light' ?>" href="<?= site_url('dashboard') ?>">
                                <i class="bi bi-grid-1x2 fs-5"></i>
                                <span>Dashboard</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link rounded-3 px-3 py-2 d-flex align-items-center gap-3 <?= strpos(uri_string(), 'submeters/electricity') !== false ? 'active bg-primary text-white' : 'text-light' ?>" href="<?= site_url('submeters/electricity') ?>">
                                <i class="bi bi-lightning-charge-fill text-warning fs-5"></i>
                                <span>Electricity Submeters</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link rounded-3 px-3 py-2 d-flex align-items-center gap-3 <?= strpos(uri_string(), 'submeters/water') !== false ? 'active bg-primary text-white' : 'text-light' ?>" href="<?= site_url('submeters/water') ?>">
                                <i class="bi bi-droplet-fill text-info fs-5"></i>
                                <span>Water Submeters</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link rounded-3 px-3 py-2 d-flex align-items-center gap-3 <?= strpos(uri_string(), 'billing') !== false && strpos(uri_string(), 'create') === false ? 'active bg-primary text-white' : 'text-light' ?>" href="<?= site_url('billing') ?>">
                                <i class="bi bi-receipt fs-5"></i>
                                <span>Billing Cycles</span>
                            </a>
                        </li>
                    </ul>

                    <div class="text-uppercase text-secondary small fw-bold mb-2 ps-2" style="font-size: 0.7rem; letter-spacing: 0.5px;">Create Bill</div>
                    <ul class="nav flex-column gap-1 mb-4">
                        <li class="nav-item">
                            <a class="nav-link rounded-3 px-3 py-2 d-flex align-items-center gap-3 <?= uri_string() === 'billing/create/electricity' ? 'active bg-primary text-white' : 'text-light' ?>" href="<?= site_url('billing/create/electricity') ?>">
                                <i class="bi bi-plus-circle-fill text-warning fs-5"></i>
                                <span>New Electricity Bill</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link rounded-3 px-3 py-2 d-flex align-items-center gap-3 <?= uri_string() === 'billing/create/water' ? 'active bg-primary text-white' : 'text-light' ?>" href="<?= site_url('billing/create/water') ?>">
                                <i class="bi bi-plus-circle-fill text-info fs-5"></i>
                                <span>New Water Bill</span>
                            </a>
                        </li>
                        <?php if (in_array(session()->get('userRole'), ['admin', 'superadmin'])): ?>
                            <li class="nav-item mt-2">
                                <div class="text-uppercase text-secondary small fw-bold mb-2 ps-2" style="font-size: 0.7rem; letter-spacing: 0.5px;">Administration</div>
                                <a class="nav-link rounded-3 px-3 py-2 d-flex align-items-center gap-3 <?= strpos(uri_string(), 'admin') !== false ? 'active bg-primary text-white' : 'text-light' ?>" href="<?= site_url('admin/users') ?>">
                                    <i class="bi bi-shield-lock-fill text-warning fs-5"></i>
                                    <span>User Management</span>
                                </a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </div>

                <!-- Sign Out in Left Nav Footer -->
                <div class="p-3 border-top border-secondary mt-auto bg-dark">
                    <a href="<?= site_url('logout') ?>" class="btn btn-outline-danger w-100 rounded-pill py-2 d-flex align-items-center justify-content-center gap-2">
                        <i class="bi bi-box-arrow-right"></i> Sign Out
                    </a>
                </div>
            <?php else: ?>
                <div class="p-4 text-center">
                    <p class="text-muted small mb-4">Sign in to manage your utility submeters and billing.</p>
                    <a href="<?= site_url('login') ?>" class="btn btn-primary w-100 rounded-pill mb-2">Sign In</a>
                    <a href="<?= site_url('register') ?>" class="btn btn-outline-light w-100 rounded-pill">Sign Up</a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Mobile Sticky Bottom Navigation (Fixed at bottom on mobile) -->
    <nav class="mobile-sticky-bottom-nav d-lg-none fixed-bottom bg-white border-top shadow py-1">
        <div class="d-flex align-items-center justify-content-around text-center w-100 px-1">
            <a href="<?= site_url('dashboard') ?>" class="bottom-nav-item <?= uri_string() === 'dashboard' ? 'active' : '' ?>">
                <i class="bi bi-grid-1x2-fill"></i>
                <span>Home</span>
            </a>
            <a href="<?= site_url('submeters/electricity') ?>" class="bottom-nav-item <?= strpos(uri_string(), 'submeters/electricity') !== false ? 'active' : '' ?>">
                <i class="bi bi-lightning-charge-fill text-warning"></i>
                <span>Electricity</span>
            </a>
            <button type="button" class="btn p-0 border-0 bottom-nav-action-btn" data-bs-toggle="modal" data-bs-target="#createBillSelectModal" title="Create Bill">
                <div class="action-circle bg-primary text-white shadow">
                    <i class="bi bi-plus-lg fs-5"></i>
                </div>
                <span>New Bill</span>
            </button>
            <a href="<?= site_url('submeters/water') ?>" class="bottom-nav-item <?= strpos(uri_string(), 'submeters/water') !== false ? 'active' : '' ?>">
                <i class="bi bi-droplet-fill text-info"></i>
                <span>Water</span>
            </a>
            <a href="#mobileLeftNav" data-bs-toggle="offcanvas" class="bottom-nav-item" role="button" title="Open Menu">
                <i class="bi bi-list fs-4"></i>
                <span>Menu</span>
            </a>
        </div>
    </nav>

    <!-- Modal: Select Utility Type for New Bill -->
    <div class="modal fade" id="createBillSelectModal" tabindex="-1" aria-labelledby="createBillSelectModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered px-3">
            <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="modal-header border-bottom py-3 px-4 bg-light">
                    <h5 class="modal-title fw-bold text-dark d-flex align-items-center gap-2 mb-0" id="createBillSelectModalLabel">
                        <i class="bi bi-plus-circle-fill text-primary"></i> Create Utility Bill
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-3 p-sm-4">
                    <p class="text-muted small mb-3">Select the utility type you want to calculate and divide:</p>
                    <div class="row g-3">
                        <!-- Electricity Card -->
                        <div class="col-12">
                            <a href="<?= site_url('billing/create/electricity') ?>" class="card utility-select-card border border-2 border-warning-subtle text-decoration-none shadow-sm rounded-3 p-3 d-flex flex-row align-items-center justify-content-between">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="stat-icon bg-warning-subtle text-warning rounded-circle flex-shrink-0 shadow-sm" style="width: 48px; height: 48px; font-size: 1.5rem; display: flex; align-items: center; justify-content: center;">
                                        <i class="bi bi-lightning-charge-fill"></i>
                                    </div>
                                    <div>
                                        <h6 class="fw-bold text-dark mb-0 fs-6">Electricity Bill</h6>
                                        <small class="text-muted d-block">Kilowatt-hours (kWh) consumption & rates</small>
                                    </div>
                                </div>
                                <i class="bi bi-chevron-right text-warning fs-5"></i>
                            </a>
                        </div>

                        <!-- Water Card -->
                        <div class="col-12">
                            <a href="<?= site_url('billing/create/water') ?>" class="card utility-select-card border border-2 border-info-subtle text-decoration-none shadow-sm rounded-3 p-3 d-flex flex-row align-items-center justify-content-between">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="stat-icon bg-info-subtle text-info rounded-circle flex-shrink-0 shadow-sm" style="width: 48px; height: 48px; font-size: 1.5rem; display: flex; align-items: center; justify-content: center;">
                                        <i class="bi bi-droplet-fill"></i>
                                    </div>
                                    <div>
                                        <h6 class="fw-bold text-dark mb-0 fs-6">Water Bill</h6>
                                        <small class="text-muted d-block">Cubic meters (m³) consumption & rates</small>
                                    </div>
                                </div>
                                <i class="bi bi-chevron-right text-info fs-5"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top bg-light py-2 px-3">
                    <button type="button" class="btn btn-secondary btn-sm rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Universal Mobile Fullscreen Date Picker Modal -->
    <div class="modal fade modal-fullscreen-md-down" id="mobileDatePickerModal" tabindex="-1" aria-labelledby="mobileDatePickerModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" style="max-width: 420px;">
            <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                <!-- Header -->
                <div class="modal-header border-bottom py-3 px-3 px-sm-4 bg-light align-items-center">
                    <div class="d-flex align-items-center gap-2">
                        <div class="bg-primary bg-opacity-10 text-primary rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                            <i class="bi bi-calendar3 fs-5"></i>
                        </div>
                        <div>
                            <h6 class="modal-title fw-bold text-dark mb-0" id="mobileDatePickerModalLabel">Select Date</h6>
                            <small class="text-muted" id="mdpFieldLabel" style="font-size: 0.75rem;">Choose a date</small>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <!-- Body -->
                <div class="modal-body p-3 p-sm-4">
                    <!-- Date Preview Card -->
                    <div class="mdp-preview-card text-center mb-3 shadow-sm">
                        <div class="small text-white-50 text-uppercase fw-semibold" style="letter-spacing: 0.5px;" id="mdpPreviewYear">2026</div>
                        <h3 class="fw-bold mb-1 text-white" id="mdpPreviewDate">Nov 26, 2026</h3>
                        <div class="small text-white-50" id="mdpPreviewDayOfWeek">Thursday &bull; Today</div>
                    </div>

                    <!-- Quick Preset Chips -->
                    <div class="mb-3">
                        <div class="date-quick-chips" id="mdpQuickChips">
                            <button type="button" class="date-quick-chip" data-mdp-action="today">
                                <i class="bi bi-calendar-check"></i> Today
                            </button>
                            <button type="button" class="date-quick-chip" data-mdp-action="yesterday">
                                Yesterday
                            </button>
                            <button type="button" class="date-quick-chip" data-mdp-action="first-of-month">
                                1st of Month
                            </button>
                            <button type="button" class="date-quick-chip" data-mdp-action="15th">
                                15th
                            </button>
                            <button type="button" class="date-quick-chip chip-success" data-mdp-action="plus-7">
                                +7 Days
                            </button>
                            <button type="button" class="date-quick-chip chip-success" data-mdp-action="plus-15">
                                +15 Days
                            </button>
                            <button type="button" class="date-quick-chip text-danger" id="mdpClearBtn" data-mdp-action="clear" style="display:none;">
                                <i class="bi bi-x-circle"></i> Clear
                            </button>
                        </div>
                    </div>

                    <!-- Month & Year Jump Navigation -->
                    <div class="d-flex align-items-center justify-content-between gap-1 mb-2 p-1 bg-light rounded-3 border">
                        <button type="button" class="btn btn-sm btn-white border shadow-sm px-2 py-1" id="mdpPrevMonthBtn" title="Previous Month">
                            <i class="bi bi-chevron-left"></i>
                        </button>
                        <div class="d-flex align-items-center gap-1 flex-grow-1 justify-content-center">
                            <select id="mdpMonthSelect" class="form-select form-select-sm fw-bold border-0 bg-transparent text-dark py-1 text-center" style="width: auto; cursor: pointer;">
                                <option value="0">January</option>
                                <option value="1">February</option>
                                <option value="2">March</option>
                                <option value="3">April</option>
                                <option value="4">May</option>
                                <option value="5">June</option>
                                <option value="6">July</option>
                                <option value="7">August</option>
                                <option value="8">September</option>
                                <option value="9">October</option>
                                <option value="10">November</option>
                                <option value="11">December</option>
                            </select>
                            <select id="mdpYearSelect" class="form-select form-select-sm fw-bold border-0 bg-transparent text-dark py-1 text-center" style="width: auto; cursor: pointer;">
                                <!-- Populated dynamically -->
                            </select>
                        </div>
                        <button type="button" class="btn btn-sm btn-white border shadow-sm px-2 py-1" id="mdpNextMonthBtn" title="Next Month">
                            <i class="bi bi-chevron-right"></i>
                        </button>
                    </div>

                    <!-- Calendar Grid -->
                    <div class="table-responsive p-0">
                        <table class="table table-borderless w-100 mb-0 mdp-calendar-table">
                            <thead>
                                <tr class="mdp-calendar-header">
                                    <th>Sun</th>
                                    <th>Mon</th>
                                    <th>Tue</th>
                                    <th>Wed</th>
                                    <th>Thu</th>
                                    <th>Fri</th>
                                    <th>Sat</th>
                                </tr>
                            </thead>
                            <tbody id="mdpDaysGrid">
                                <!-- Generated dynamically -->
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Footer -->
                <div class="modal-footer border-top bg-light py-2 px-3 d-flex align-items-center justify-content-between gap-2">
                    <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill px-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary btn-sm rounded-pill px-4 flex-grow-1 fw-bold shadow-sm" id="mdpApplyBtn">
                        <i class="bi bi-check2-circle me-1"></i> Apply Date
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer (Hidden on mobile to save vertical scrolling space) -->
    <footer class="footer text-center d-none d-md-block">
        <div class="container">
            <span>&copy; <?= date('Y') ?> SubMeterPro &bull; Multi-Tenant Submeter Billing & Equal Discrepancy Divider System</span>
        </div>
    </footer>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        function showSpinner(message = 'Processing...') {
            const overlay = document.getElementById('globalSpinner');
            const text = document.getElementById('spinnerText');
            if (overlay) {
                if (text && message) text.innerText = message;
                overlay.style.display = 'flex';
            }
        }

        function hideSpinner() {
            const overlay = document.getElementById('globalSpinner');
            if (overlay) overlay.style.display = 'none';
        }

        // Universal Fullscreen Mobile Date Picker Controller
        window.MobileDatePicker = {
            activeInput: null,
            selectedDate: null,
            viewYear: 2026,
            viewMonth: 10,
            minDate: null,
            maxDate: null,
            bsModal: null,

            init() {
                const modalEl = document.getElementById('mobileDatePickerModal');
                if (!modalEl) return;
                this.bsModal = new bootstrap.Modal(modalEl);

                // Multi-modal backdrop fix
                modalEl.addEventListener('show.bs.modal', function () {
                    setTimeout(() => {
                        const backdrops = document.querySelectorAll('.modal-backdrop');
                        if (backdrops.length > 1) {
                            backdrops[backdrops.length - 1].style.zIndex = '1070';
                        }
                    }, 20);
                });

                // Populate Year Select
                const yearSelect = document.getElementById('mdpYearSelect');
                if (yearSelect) {
                    const currentYear = new Date().getFullYear();
                    yearSelect.innerHTML = '';
                    for (let y = currentYear + 10; y >= 1920; y--) {
                        const opt = document.createElement('option');
                        opt.value = y;
                        opt.textContent = y;
                        yearSelect.appendChild(opt);
                    }

                    yearSelect.addEventListener('change', () => {
                        this.viewYear = parseInt(yearSelect.value, 10);
                        this.renderCalendar();
                    });
                }

                // Month Select
                const monthSelect = document.getElementById('mdpMonthSelect');
                if (monthSelect) {
                    monthSelect.addEventListener('change', (e) => {
                        this.viewMonth = parseInt(e.target.value, 10);
                        this.renderCalendar();
                    });
                }

                // Prev & Next Month buttons
                const prevBtn = document.getElementById('mdpPrevMonthBtn');
                if (prevBtn) {
                    prevBtn.addEventListener('click', () => {
                        this.viewMonth--;
                        if (this.viewMonth < 0) {
                            this.viewMonth = 11;
                            this.viewYear--;
                        }
                        this.updateSelectors();
                        this.renderCalendar();
                    });
                }

                const nextBtn = document.getElementById('mdpNextMonthBtn');
                if (nextBtn) {
                    nextBtn.addEventListener('click', () => {
                        this.viewMonth++;
                        if (this.viewMonth > 11) {
                            this.viewMonth = 0;
                            this.viewYear++;
                        }
                        this.updateSelectors();
                        this.renderCalendar();
                    });
                }

                // Quick Preset Chips inside modal
                document.querySelectorAll('#mdpQuickChips [data-mdp-action]').forEach(btn => {
                    btn.addEventListener('click', (e) => {
                        e.preventDefault();
                        const action = btn.dataset.mdpAction;
                        const now = new Date();
                        let target = null;

                        if (action === 'today') {
                            target = now;
                        } else if (action === 'yesterday') {
                            now.setDate(now.getDate() - 1);
                            target = now;
                        } else if (action === 'first-of-month') {
                            target = new Date(this.viewYear, this.viewMonth, 1);
                        } else if (action === '15th') {
                            target = new Date(this.viewYear, this.viewMonth, 15);
                        } else if (action === 'plus-7') {
                            const base = this.selectedDate ? new Date(this.selectedDate) : new Date();
                            base.setDate(base.getDate() + 7);
                            target = base;
                        } else if (action === 'plus-15') {
                            const base = this.selectedDate ? new Date(this.selectedDate) : new Date();
                            base.setDate(base.getDate() + 15);
                            target = base;
                        } else if (action === 'clear') {
                            this.applyDate('');
                            return;
                        }

                        if (target) {
                            this.selectDate(target);
                        }
                    });
                });

                // Apply Button
                const applyBtn = document.getElementById('mdpApplyBtn');
                if (applyBtn) {
                    applyBtn.addEventListener('click', () => {
                        if (this.selectedDate) {
                            this.applyDate(this.formatYMD(this.selectedDate));
                        }
                    });
                }
            },

            open(input) {
                if (!input) return;
                this.activeInput = input;

                // Read min & max bounds
                this.minDate = input.getAttribute('min') ? new Date(input.getAttribute('min') + 'T00:00:00') : null;
                this.maxDate = input.getAttribute('max') ? new Date(input.getAttribute('max') + 'T23:59:59') : null;

                // Title & label
                const modalTitle = document.getElementById('mobileDatePickerModalLabel');
                const fieldLabel = document.getElementById('mdpFieldLabel');
                let titleText = 'Select Date';
                if (input.id) {
                    const label = document.querySelector(`label[for="${input.id}"]`);
                    if (label) {
                        titleText = label.innerText.replace('*', '').replace('Mandatory', '').trim();
                    }
                }
                if (modalTitle) modalTitle.innerText = titleText;
                if (fieldLabel) fieldLabel.innerText = 'Tap a day or use quick presets below';

                // Toggle Clear Button depending on required attribute
                const clearBtn = document.getElementById('mdpClearBtn');
                if (clearBtn) {
                    clearBtn.style.display = input.required ? 'none' : 'inline-flex';
                }

                // Initial selection
                let initDate = new Date();
                if (input.value) {
                    const parts = input.value.split('-');
                    if (parts.length === 3) {
                        initDate = new Date(parseInt(parts[0], 10), parseInt(parts[1], 10) - 1, parseInt(parts[2], 10));
                    }
                }
                this.selectDate(initDate);
                this.bsModal.show();
            },

            selectDate(d) {
                this.selectedDate = new Date(d);
                this.viewYear = this.selectedDate.getFullYear();
                this.viewMonth = this.selectedDate.getMonth();
                this.updateSelectors();
                this.renderCalendar();
                this.updatePreview();
            },

            updateSelectors() {
                const yearSelect = document.getElementById('mdpYearSelect');
                const monthSelect = document.getElementById('mdpMonthSelect');
                if (yearSelect) yearSelect.value = this.viewYear;
                if (monthSelect) monthSelect.value = this.viewMonth;
            },

            updatePreview() {
                if (!this.selectedDate) return;
                const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
                const days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];

                const y = this.selectedDate.getFullYear();
                const m = months[this.selectedDate.getMonth()];
                const d = this.selectedDate.getDate();
                const dayOfWeek = days[this.selectedDate.getDay()];

                const prevYear = document.getElementById('mdpPreviewYear');
                const prevDate = document.getElementById('mdpPreviewDate');
                const prevDay = document.getElementById('mdpPreviewDayOfWeek');

                if (prevYear) prevYear.innerText = y;
                if (prevDate) prevDate.innerText = `${m} ${d}, ${y}`;

                // Calculate relative difference
                const today = new Date();
                today.setHours(0,0,0,0);
                const sel = new Date(this.selectedDate);
                sel.setHours(0,0,0,0);
                const diffDays = Math.round((sel.getTime() - today.getTime()) / (1000 * 60 * 60 * 24));

                let relText = '';
                if (diffDays === 0) relText = '&bull; Today';
                else if (diffDays === 1) relText = '&bull; Tomorrow';
                else if (diffDays === -1) relText = '&bull; Yesterday';
                else if (diffDays > 1) relText = `&bull; in ${diffDays} days`;
                else {
                    if (this.activeInput && this.activeInput.id === 'birthday') {
                        let age = today.getFullYear() - this.selectedDate.getFullYear();
                        const mDiff = today.getMonth() - this.selectedDate.getMonth();
                        if (mDiff < 0 || (mDiff === 0 && today.getDate() < this.selectedDate.getDate())) {
                            age--;
                        }
                        if (age >= 0) relText = `&bull; ${age} yrs old`;
                    } else {
                        relText = `&bull; ${Math.abs(diffDays)} days ago`;
                    }
                }

                if (prevDay) prevDay.innerHTML = `${dayOfWeek} ${relText}`;
            },

            renderCalendar() {
                const grid = document.getElementById('mdpDaysGrid');
                if (!grid) return;
                grid.innerHTML = '';

                const firstDayOfMonth = new Date(this.viewYear, this.viewMonth, 1).getDay();
                const daysInMonth = new Date(this.viewYear, this.viewMonth + 1, 0).getDate();
                const today = new Date();
                const isTodayMonth = today.getFullYear() === this.viewYear && today.getMonth() === this.viewMonth;
                const todayDate = today.getDate();

                const isSelectedMonth = this.selectedDate &&
                                        this.selectedDate.getFullYear() === this.viewYear &&
                                        this.selectedDate.getMonth() === this.viewMonth;
                const selectedDay = isSelectedMonth ? this.selectedDate.getDate() : null;

                let dateNum = 1;
                for (let row = 0; row < 6; row++) {
                    const tr = document.createElement('tr');
                    let hasDateInRow = false;

                    for (let col = 0; col < 7; col++) {
                        const td = document.createElement('td');
                        td.className = 'mdp-day-cell';

                        if ((row === 0 && col < firstDayOfMonth) || dateNum > daysInMonth) {
                            td.innerHTML = '<span class="text-white-50">&nbsp;</span>';
                        } else {
                            hasDateInRow = true;
                            const thisDate = dateNum;
                            const btn = document.createElement('button');
                            btn.type = 'button';
                            btn.className = 'mdp-day-btn';
                            btn.innerText = thisDate;

                            if (isTodayMonth && thisDate === todayDate) {
                                btn.classList.add('mdp-today');
                            }
                            if (selectedDay === thisDate) {
                                btn.classList.add('mdp-selected');
                            }

                            // Check min & max bounds
                            const cellDate = new Date(this.viewYear, this.viewMonth, thisDate, 12, 0, 0);
                            if (this.minDate && cellDate < this.minDate) {
                                btn.classList.add('mdp-disabled');
                                btn.disabled = true;
                            }
                            if (this.maxDate && cellDate > this.maxDate) {
                                btn.classList.add('mdp-disabled');
                                btn.disabled = true;
                            }

                            btn.addEventListener('click', (e) => {
                                e.preventDefault();
                                this.selectedDate = new Date(this.viewYear, this.viewMonth, thisDate);
                                this.renderCalendar();
                                this.updatePreview();
                            });

                            // Double tap applies immediately
                            btn.addEventListener('dblclick', (e) => {
                                e.preventDefault();
                                this.selectedDate = new Date(this.viewYear, this.viewMonth, thisDate);
                                this.applyDate(this.formatYMD(this.selectedDate));
                            });

                            td.appendChild(btn);
                            dateNum++;
                        }
                        tr.appendChild(td);
                    }

                    if (hasDateInRow) {
                        grid.appendChild(tr);
                    }
                }
            },

            formatYMD(d) {
                if (!d) return '';
                const yyyy = d.getFullYear();
                const mm = String(d.getMonth() + 1).padStart(2, '0');
                const dd = String(d.getDate()).padStart(2, '0');
                return `${yyyy}-${mm}-${dd}`;
            },

            applyDate(val) {
                if (this.activeInput) {
                    this.activeInput.value = val;
                    this.activeInput.dispatchEvent(new Event('input', { bubbles: true }));
                    this.activeInput.dispatchEvent(new Event('change', { bubbles: true }));
                }
                this.bsModal.hide();
            }
        };

        // Auto-attach spinner & mobile fullscreen date picker hooks
        document.addEventListener('DOMContentLoaded', function () {
            window.MobileDatePicker.init();

            // Mobile Fullscreen Date Picker Interceptor
            document.addEventListener('click', function(e) {
                const isMobile = window.innerWidth <= 768;
                const target = e.target;
                
                // Do not intercept actions inside the mobile date modal itself
                if (target.closest('#mobileDatePickerModal')) return;

                // 1. Tapping directly on an input[type="date"]
                if (target.matches('input[type="date"]')) {
                    if (isMobile) {
                        e.preventDefault();
                        target.blur();
                        window.MobileDatePicker.open(target);
                    }
                    return;
                }

                // 2. Tapping calendar icon, trigger button, or quick "Pick Date" chip
                const trigger = target.closest('.date-picker-trigger, .input-group-text, [data-action="pick"]');
                if (trigger) {
                    // Quick chip with data-target
                    if (trigger.dataset.target) {
                        const input = document.getElementById(trigger.dataset.target);
                        if (input && trigger.dataset.action === 'pick') {
                            e.preventDefault();
                            window.MobileDatePicker.open(input);
                            return;
                        }
                    }

                    // Input group icon or trigger
                    const group = trigger.closest('.input-group');
                    if (group) {
                        const dateInput = group.querySelector('input[type="date"]');
                        if (dateInput) {
                            e.preventDefault();
                            dateInput.blur();
                            window.MobileDatePicker.open(dateInput);
                        }
                    }
                }
            }, true);

            document.querySelectorAll('form').forEach(form => {
                form.addEventListener('submit', function (e) {
                    if (this.dataset.noSpinner === 'true') return;
                    if (!this.checkValidity()) return;
                    
                    const submitBtn = this.querySelector('button[type="submit"]');
                    if (submitBtn && !submitBtn.disabled) {
                        submitBtn.classList.add('disabled');
                        const loadingText = submitBtn.dataset.loadingText || 'Please wait...';
                        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status"></span> ' + loadingText;
                    }
                    showSpinner(this.dataset.loadingMessage || 'Processing your request...');
                });
            });
        });
    </script>

    <?= $this->renderSection('scripts') ?>
</body>
</html>
