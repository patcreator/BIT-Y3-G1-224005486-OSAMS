<?php
$schoolName = $appSettings['school_name'] ?? 'Univerisity of RWANDA';
$systemName = $appSettings['system_name'] ?? 'Online School Alumni Management System';
$logoText = $appSettings['logo_text'] ?? 'SP';
$logoUrl = trim((string) ($appSettings['logo_url'] ?? ''));
$accentColor = $appSettings['theme_accent_blue'] ?? '#3B82F6';
$contactEmail = $appSettings['contact_email'] ?? 'alumni.office@schoolalumni.edu.rw';
$contactPhone = $appSettings['contact_phone'] ?? '+250 788 304 510';
$contactAddress = $appSettings['contact_address'] ?? 'KN 5 Rd, Kacyiru, Kigali, Rwanda';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= e(csrf_token()) ?>">
    <title><?= e(($pageTitle ?? 'Welcome') . ' — ' . $schoolName) ?></title>
    <link rel="stylesheet" href="<?= e(asset('css/fontawesome.min.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset('css/style.css')) ?>">
    <?php if (preg_match('/^#[0-9A-Fa-f]{6}$/', $accentColor) && strtoupper($accentColor) !== '#3B82F6'): ?>
    <style>:root { --color-accent-blue: <?= e($accentColor) ?>; }</style>
    <?php endif; ?>
</head>
<body style="display:flex; flex-direction:column; min-height:100vh;">

<header class="public-header">
    <div class="container public-header-inner">
        <a href="<?= e(url('/')) ?>" class="brand-logo">
            <?php if ($logoUrl !== ''): ?>
                <img src="<?= e($logoUrl) ?>" alt="Logo" style="width:42px; height:42px; border-radius:10px; object-fit:cover;">
            <?php else: ?>
                <div class="brand-emblem"><i class="fa-solid fa-graduation-cap"></i></div>
            <?php endif; ?>
            <div class="brand-text">
                <span class="brand-school"><?= e($schoolName) ?></span>
                <span class="brand-subtitle"><?= e($systemName) ?></span>
            </div>
        </a>

        <button type="button" class="mobile-menu-toggle" id="mobileMenuToggle" aria-label="Toggle Menu">
            <i class="fa-solid fa-bars"></i>
        </button>

        <nav class="public-nav" id="publicNav">
            <a href="<?= e(url('/')) ?>" class="nav-link <?= is_active_nav('/', true) ?>">
                <i class="fa-solid fa-house"></i> Home
            </a>
            <a href="<?= e(url('/about')) ?>" class="nav-link <?= is_active_nav('/about', true) ?>">
                <i class="fa-solid fa-building-columns"></i> About
            </a>
            <a href="<?= e(url('/alumni')) ?>" class="nav-link <?= is_active_nav('/alumni') ?>">
                <i class="fa-solid fa-user-graduate"></i> Alumni
            </a>
            <a href="<?= e(url('/events')) ?>" class="nav-link <?= is_active_nav('/events') ?>">
                <i class="fa-solid fa-calendar-days"></i> Events
            </a>
            <a href="<?= e(url('/contact')) ?>" class="nav-link <?= is_active_nav('/contact', true) ?>">
                <i class="fa-solid fa-envelope"></i> Contact
            </a>

            <div class="public-nav-actions">
                <?php if (!empty($authUser)): ?>
                    <a href="<?= e(url(home_dashboard_for_user($authUser))) ?>" class="btn btn-primary btn-sm">
                        <i class="fa-solid fa-gauge-high"></i> My Portal
                    </a>
                <?php else: ?>
                    <a href="<?= e(url('/login')) ?>" class="btn btn-outline-light btn-sm">
                        <i class="fa-solid fa-right-to-bracket"></i> Login
                    </a>
                    <a href="<?= e(url('/register')) ?>" class="btn btn-primary btn-sm">
                        <i class="fa-solid fa-user-plus"></i> Register
                    </a>
                <?php endif; ?>
            </div>
        </nav>
    </div>
</header>

<main style="flex:1;">
    <?php
    $flashes = $_SESSION['_flash'] ?? [];
    if (!empty($flashes)):
    ?>
        <div class="container" style="padding-top:1.25rem;">
            <?php \App\Core\View::partial('layouts/partials_flash'); ?>
        </div>
    <?php endif; ?>

    <?= $content ?>
</main>

<footer class="public-footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-col">
                <div style="display:flex; align-items:center; gap:0.75rem; margin-bottom:1rem;">
                    <div class="brand-emblem" style="width:38px; height:38px; font-size:0.9rem;">
                        <i class="fa-solid fa-graduation-cap"></i>
                    </div>
                    <strong style="color:#FFFFFF; font-size:1rem;"><?= e($schoolName) ?></strong>
                </div>
                <p style="font-size:0.88rem; color:rgba(255,255,255,0.7);">
                    <?= e($appSettings['system_tagline'] ?? 'Connecting Generations of Excellence, Leadership, and Community Impact.') ?>
                </p>
            </div>

            <div class="footer-col">
                <h4>Public Pages</h4>
                <ul class="footer-links">
                    <li><a href="<?= e(url('/')) ?>"><i class="fa-solid fa-angle-right"></i> Welcome Home</a></li>
                    <li><a href="<?= e(url('/about')) ?>"><i class="fa-solid fa-angle-right"></i> About the System</a></li>
                    <li><a href="<?= e(url('/alumni')) ?>"><i class="fa-solid fa-angle-right"></i> Alumni Directory</a></li>
                    <li><a href="<?= e(url('/events')) ?>"><i class="fa-solid fa-angle-right"></i> Upcoming Events</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h4>Member Access</h4>
                <ul class="footer-links">
                    <li><a href="<?= e(url('/login')) ?>"><i class="fa-solid fa-angle-right"></i> Portal Sign In</a></li>
                    <li><a href="<?= e(url('/register/alumni')) ?>"><i class="fa-solid fa-angle-right"></i> Alumni Registration</a></li>
                    <li><a href="<?= e(url('/register/staff')) ?>"><i class="fa-solid fa-angle-right"></i> Staff Registration</a></li>
                    <li><a href="<?= e(url('/forgot-password')) ?>"><i class="fa-solid fa-angle-right"></i> Password Recovery</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h4>Alumni Office</h4>
                <ul class="footer-links" style="font-size:0.88rem;">
                    <li><i class="fa-solid fa-location-dot" style="width:18px; color:#60A5FA;"></i> <?= e($contactAddress) ?></li>
                    <li><i class="fa-solid fa-phone" style="width:18px; color:#60A5FA;"></i> <?= e($contactPhone) ?></li>
                    <li><i class="fa-solid fa-envelope" style="width:18px; color:#60A5FA;"></i> <?= e($contactEmail) ?></li>
                </ul>
            </div>
        </div>

        <div class="footer-bottom">
            <div>&copy; <?= date('Y') ?> <?= e($schoolName) ?> — <?= e($systemName) ?>. All rights reserved.</div>
            <div>Project #85 · Developed by NSHIMIYIMANA PATRICK (Reg: 224005486)</div>
        </div>
    </div>
</footer>

<script src="<?= e(asset('js/jquery.min.js')) ?>"></script>
<script src="<?= e(asset('js/app.js')) ?>"></script>
</body>
</html>
