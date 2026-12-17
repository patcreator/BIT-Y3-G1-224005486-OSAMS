<?php
$schoolName = $appSettings['school_name'] ?? 'Univerisity of RWANDA';
$systemName = $appSettings['system_name'] ?? 'Online School Alumni Management System';
$accentColor = $appSettings['theme_accent_blue'] ?? '#3B82F6';
$initials = strtoupper(substr((string) ($authUser['full_name'] ?? 'A'), 0, 1));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= e(csrf_token()) ?>">
    <title><?= e(($pageTitle ?? 'Administration') . ' - Admin Portal') ?></title>
    <link rel="stylesheet" href="<?= e(asset('css/fontawesome.min.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset('css/style.css')) ?>">
    <?php if (preg_match('/^#[0-9A-Fa-f]{6}$/', $accentColor) && strtoupper($accentColor) !== '#3B82F6'): ?>
    <style>:root { --color-accent-blue: <?= e($accentColor) ?>; }</style>
    <?php endif; ?>
</head>
<body>

<div class="app-shell" id="appShell">
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- Dedicated Administrator Sidebar (All 14 Required Menu Items) -->
    <aside class="app-sidebar">
        <div class="sidebar-brand">
            <div class="brand-emblem" style="width:40px; height:40px; font-size:0.95rem;">
                <i class="fa-solid fa-shield-halved"></i>
            </div>
            <div class="sidebar-brand-info">
                <div class="sidebar-brand-title"><?= e($schoolName) ?></div>
                <div class="sidebar-brand-badge">Administrator Console</div>
            </div>
        </div>

        <nav class="sidebar-menu">
            <div class="sidebar-section-label">Core Management</div>
            <a href="<?= e(url('/admin/dashboard')) ?>" class="sidebar-link <?= is_active_nav(['/admin', '/admin/dashboard'], true) ?>">
                <i class="fa-solid fa-gauge-high"></i> <span>Dashboard</span>
            </a>
            <a href="<?= e(url('/admin/alumni')) ?>" class="sidebar-link <?= is_active_nav('/admin/alumni') ?>">
                <i class="fa-solid fa-user-graduate"></i> <span>Alumni Management</span>
            </a>
            <a href="<?= e(url('/admin/staff')) ?>" class="sidebar-link <?= is_active_nav('/admin/staff') ?>">
                <i class="fa-solid fa-user-tie"></i> <span>Staff Management</span>
            </a>
            <a href="<?= e(url('/admin/users')) ?>" class="sidebar-link <?= is_active_nav('/admin/users') ?>">
                <i class="fa-solid fa-users-gear"></i> <span>User Accounts</span>
            </a>
            <a href="<?= e(url('/admin/events')) ?>" class="sidebar-link <?= is_active_nav('/admin/events') ?>">
                <i class="fa-solid fa-calendar-days"></i> <span>Event Management</span>
            </a>
            <a href="<?= e(url('/admin/donations')) ?>" class="sidebar-link <?= is_active_nav('/admin/donations') ?>">
                <i class="fa-solid fa-hand-holding-dollar"></i> <span>Donation Management</span>
            </a>

            <div class="sidebar-section-label">Intelligence &amp; Security</div>
            <a href="<?= e(url('/admin/reports')) ?>" class="sidebar-link <?= is_active_nav('/admin/reports') ?>">
                <i class="fa-solid fa-chart-pie"></i> <span>Reports &amp; Analytics</span>
            </a>
            <a href="<?= e(url('/admin/logs')) ?>" class="sidebar-link <?= is_active_nav('/admin/logs') ?>">
                <i class="fa-solid fa-clipboard-list"></i> <span>Activity Logs</span>
            </a>
            <a href="<?= e(url('/admin/login-history')) ?>" class="sidebar-link <?= is_active_nav('/admin/login-history') ?>">
                <i class="fa-solid fa-user-shield"></i> <span>Login History</span>
            </a>
            <a href="<?= e(url('/admin/notifications')) ?>" class="sidebar-link <?= is_active_nav('/admin/notifications') ?>">
                <i class="fa-solid fa-bullhorn"></i> <span>Notifications</span>
            </a>

            <div class="sidebar-section-label">Administration</div>
            <a href="<?= e(url('/admin/settings')) ?>" class="sidebar-link <?= is_active_nav('/admin/settings') ?>">
                <i class="fa-solid fa-sliders"></i> <span>System Settings</span>
            </a>
            <a href="<?= e(url('/admin/profile')) ?>" class="sidebar-link <?= is_active_nav('/admin/profile', true) ?>">
                <i class="fa-solid fa-id-badge"></i> <span>My Profile</span>
            </a>
            <a href="<?= e(url('/admin/change-password')) ?>" class="sidebar-link <?= is_active_nav('/admin/change-password', true) ?>">
                <i class="fa-solid fa-key"></i> <span>Change Password</span>
            </a>
            <form method="POST" action="<?= e(url('/logout')) ?>" style="margin:0;">
                <?= csrf_field() ?>
                <button type="submit" class="sidebar-link">
                    <i class="fa-solid fa-right-from-bracket"></i> <span>Logout</span>
                </button>
            </form>
        </nav>

        <div class="sidebar-footer">
            <span class="sidebar-footer-text"><i class="fa-solid fa-lock"></i> Audit Logging Active</span>
        </div>
    </aside>

    <!-- Main Admin Workspace -->
    <div class="app-main">
        <header class="app-topbar">
            <div class="topbar-left">
                <button type="button" class="sidebar-toggle-btn" id="sidebarToggleBtn" title="Collapse or Expand Sidebar">
                    <i class="fa-solid fa-bars-staggered"></i>
                </button>
                <div class="topbar-title-area">
                    <div class="topbar-school"><?= e($schoolName) ?></div>
                    <div class="topbar-portal-tag">Administrator Management Portal</div>
                </div>
            </div>

            <div class="topbar-right">
                <a href="<?= e(url('/')) ?>" class="topbar-icon-btn" title="View Public Website">
                    <i class="fa-solid fa-up-right-from-square"></i>
                </a>

                <!-- Notifications Dropdown -->
                <div class="dropdown-wrap">
                    <button type="button" class="topbar-icon-btn" data-dropdown-toggle="adminNotifDropdown" title="Notifications">
                        <i class="fa-solid fa-bell"></i>
                        <?php if (($unreadNotificationsCount ?? 0) > 0): ?>
                            <span class="notif-badge" id="headerUnreadBadge"><?= (int) $unreadNotificationsCount ?></span>
                        <?php endif; ?>
                    </button>
                    <div class="dropdown-panel" id="adminNotifDropdown">
                        <div class="dropdown-header">
                            <span>System Alerts</span>
                            <a href="<?= e(url('/admin/notifications')) ?>" class="text-small">Manage All</a>
                        </div>
                        <?php if (empty($headerNotifications)): ?>
                            <div style="padding:1.25rem; text-align:center;" class="text-muted text-small">
                                No unread notifications.
                            </div>
                        <?php else: ?>
                            <?php foreach ($headerNotifications as $hn): ?>
                                <a href="<?= e(url($hn['link'] ?: '/admin/notifications')) ?>" class="dropdown-item" style="<?= (int) $hn['is_read'] === 0 ? 'background:#F0F7FF;' : '' ?>">
                                    <i class="fa-solid fa-bell" style="color:var(--color-accent-blue);"></i>
                                    <div style="min-width:0;">
                                        <div class="fw-bold text-small" style="white-space:nowrap; overflow:hidden; text-overflow:ellipsis;"><?= e($hn['title']) ?></div>
                                        <div class="text-small text-muted"><?= e(format_datetime($hn['created_at'], 'M j, H:i')) ?></div>
                                    </div>
                                </a>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Admin Profile Dropdown -->
                <div class="dropdown-wrap">
                    <button type="button" class="profile-trigger" data-dropdown-toggle="adminProfileDropdown">
                        <span class="profile-avatar"><?= e($initials) ?></span>
                        <span class="profile-meta">
                            <span class="p-name"><?= e($authUser['full_name'] ?? 'Administrator') ?></span>
                            <span class="p-role">Administrator</span>
                        </span>
                        <i class="fa-solid fa-chevron-down" style="font-size:0.72rem; opacity:0.8;"></i>
                    </button>
                    <div class="dropdown-panel profile-panel" id="adminProfileDropdown">
                        <div class="dropdown-header">
                            <span>@<?= e($authUser['username'] ?? '') ?></span>
                            <span class="badge badge-navy">Admin</span>
                        </div>
                        <a href="<?= e(url('/admin/profile')) ?>" class="dropdown-item">
                            <i class="fa-solid fa-id-badge"></i> My Profile
                        </a>
                        <a href="<?= e(url('/admin/settings')) ?>" class="dropdown-item">
                            <i class="fa-solid fa-sliders"></i> System Settings
                        </a>
                        <a href="<?= e(url('/admin/change-password')) ?>" class="dropdown-item">
                            <i class="fa-solid fa-key"></i> Change Password
                        </a>
                        <form method="POST" action="<?= e(url('/logout')) ?>" style="margin:0;">
                            <?= csrf_field() ?>
                            <button type="submit" class="dropdown-item" style="color:var(--color-danger);">
                                <i class="fa-solid fa-right-from-bracket"></i> Logout
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <main class="app-content">
            <?php if (!empty($breadcrumbs)): ?>
                <div class="breadcrumb-bar no-print">
                    <nav class="breadcrumbs" aria-label="Breadcrumb">
                        <a href="<?= e(url('/admin/dashboard')) ?>"><i class="fa-solid fa-shield-halved"></i> Admin</a>
                        <?php foreach ($breadcrumbs as $bc): ?>
                            <span>/</span>
                            <?php if (!empty($bc['url'])): ?>
                                <a href="<?= e(url($bc['url'])) ?>"><?= e($bc['label']) ?></a>
                            <?php else: ?>
                                <strong><?= e($bc['label']) ?></strong>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </nav>
                </div>
            <?php endif; ?>

            <?php \App\Core\View::partial('layouts/partials_flash'); ?>
            <?= $content ?>
        </main>

        <footer class="app-footer no-print">
            <div>&copy; <?= date('Y') ?> <?= e($schoolName) ?> - Administrator Management Console</div>
            
        </footer>
    </div>
</div>

<script src="<?= e(asset('js/jquery.min.js')) ?>"></script>
<script src="<?= e(asset('js/app.js')) ?>"></script>
</body>
</html>
