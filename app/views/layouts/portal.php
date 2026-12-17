<?php
$schoolName = $appSettings['school_name'] ?? 'Univerisity of RWANDA';
$systemName = $appSettings['system_name'] ?? 'Online School Alumni Management System';
$accentColor = $appSettings['theme_accent_blue'] ?? '#3B82F6';
$role = $authUser['role'] ?? 'alumni';
$initials = strtoupper(substr((string) ($authUser['full_name'] ?? 'U'), 0, 1));
$perms = $userPermissions ?? [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= e(csrf_token()) ?>">
    <title><?= e(($pageTitle ?? 'Portal') . ' - ' . $schoolName) ?></title>
    <link rel="stylesheet" href="<?= e(asset('css/fontawesome.min.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset('css/style.css')) ?>">
    <?php if (preg_match('/^#[0-9A-Fa-f]{6}$/', $accentColor) && strtoupper($accentColor) !== '#3B82F6'): ?>
    <style>:root { --color-accent-blue: <?= e($accentColor) ?>; }</style>
    <?php endif; ?>
</head>
<body>

<div class="app-shell" id="appShell">
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- Responsive Sidebar -->
    <aside class="app-sidebar">
        <div class="sidebar-brand">
            <div class="brand-emblem" style="width:40px; height:40px; font-size:0.95rem;">
                <i class="fa-solid fa-graduation-cap"></i>
            </div>
            <div class="sidebar-brand-info">
                <div class="sidebar-brand-title"><?= e($schoolName) ?></div>
                <div class="sidebar-brand-badge"><?= $role === 'staff' ? 'Staff Member Portal' : 'Alumni Member Portal' ?></div>
            </div>
        </div>

        <nav class="sidebar-menu">
            <div class="sidebar-section-label">Member Workspace</div>
            <a href="<?= e(url('/portal/dashboard')) ?>" class="sidebar-link <?= is_active_nav('/portal/dashboard', true) ?>">
                <i class="fa-solid fa-gauge-high"></i> <span>Dashboard</span>
            </a>
            <a href="<?= e(url('/portal/profile')) ?>" class="sidebar-link <?= is_active_nav('/portal/profile', true) ?>">
                <i class="fa-solid fa-id-card"></i> <span>My Profile</span>
            </a>
            <a href="<?= e(url('/portal/events')) ?>" class="sidebar-link <?= is_active_nav('/portal/events') ?>">
                <i class="fa-solid fa-calendar-days"></i> <span>School Events</span>
            </a>
            <?php if ($role === 'alumni'): ?>
            <a href="<?= e(url('/portal/donations')) ?>" class="sidebar-link <?= is_active_nav('/portal/donations', true) ?>">
                <i class="fa-solid fa-hand-holding-heart"></i> <span>My Donations</span>
            </a>
            <?php endif; ?>
            <a href="<?= e(url('/portal/notifications')) ?>" class="sidebar-link <?= is_active_nav('/portal/notifications', true) ?>">
                <i class="fa-solid fa-bell"></i> <span>Notifications</span>
            </a>
            <a href="<?= e(url('/portal/change-password')) ?>" class="sidebar-link <?= is_active_nav('/portal/change-password', true) ?>">
                <i class="fa-solid fa-key"></i> <span>Change Password</span>
            </a>
            <a href="<?= e(url('/portal/activity')) ?>" class="sidebar-link <?= is_active_nav('/portal/activity', true) ?>">
                <i class="fa-solid fa-clock-rotate-left"></i> <span>Activity History</span>
            </a>

            <?php if ($role === 'staff' && !empty($perms)): ?>
                <div class="sidebar-section-label">Authorized Staff Modules</div>
                <?php if (in_array('manage_alumni', $perms, true)): ?>
                    <a href="<?= e(url('/portal/manage/alumni')) ?>" class="sidebar-link <?= is_active_nav('/portal/manage/alumni') ?>">
                        <i class="fa-solid fa-user-graduate"></i> <span>Manage Alumni</span>
                    </a>
                <?php endif; ?>
                <?php if (in_array('manage_events', $perms, true)): ?>
                    <a href="<?= e(url('/portal/manage/events')) ?>" class="sidebar-link <?= is_active_nav('/portal/manage/events') ?>">
                        <i class="fa-solid fa-calendar-check"></i> <span>Manage Events</span>
                    </a>
                <?php endif; ?>
                <?php if (in_array('manage_donations', $perms, true)): ?>
                    <a href="<?= e(url('/portal/manage/donations')) ?>" class="sidebar-link <?= is_active_nav('/portal/manage/donations') ?>">
                        <i class="fa-solid fa-coins"></i> <span>Record Donations</span>
                    </a>
                <?php endif; ?>
                <?php if (in_array('view_reports', $perms, true)): ?>
                    <a href="<?= e(url('/portal/manage/reports')) ?>" class="sidebar-link <?= is_active_nav('/portal/manage/reports') ?>">
                        <i class="fa-solid fa-chart-column"></i> <span>Reports &amp; Analytics</span>
                    </a>
                <?php endif; ?>
                <?php if (in_array('view_activity_logs', $perms, true)): ?>
                    <a href="<?= e(url('/portal/manage/logs')) ?>" class="sidebar-link <?= is_active_nav('/portal/manage/logs') ?>">
                        <i class="fa-solid fa-clipboard-list"></i> <span>Activity Records</span>
                    </a>
                <?php endif; ?>
            <?php endif; ?>

            <div class="sidebar-section-label">Session</div>
            <a href="<?= e(url('/')) ?>" class="sidebar-link">
                <i class="fa-solid fa-globe"></i> <span>Public Website</span>
            </a>
            <form method="POST" action="<?= e(url('/logout')) ?>" style="margin:0;">
                <?= csrf_field() ?>
                <button type="submit" class="sidebar-link">
                    <i class="fa-solid fa-right-from-bracket"></i> <span>Logout</span>
                </button>
            </form>
        </nav>

        <div class="sidebar-footer">
            <span class="sidebar-footer-text">Account Status: <strong style="color:#6EE7B7;">Active</strong></span>
        </div>
    </aside>

    <!-- Main Portal Workspace -->
    <div class="app-main">
        <header class="app-topbar">
            <div class="topbar-left">
                <button type="button" class="sidebar-toggle-btn" id="sidebarToggleBtn" title="Toggle Navigation">
                    <i class="fa-solid fa-bars"></i>
                </button>
                <div class="topbar-title-area">
                    <div class="topbar-school"><?= e($schoolName) ?></div>
                    <div class="topbar-portal-tag"><?= ucfirst(e($role)) ?> Access</div>
                </div>
            </div>

            <div class="topbar-right">
                <!-- Notifications Dropdown -->
                <div class="dropdown-wrap">
                    <button type="button" class="topbar-icon-btn" data-dropdown-toggle="portalNotifDropdown" title="Notifications">
                        <i class="fa-solid fa-bell"></i>
                        <?php if (($unreadNotificationsCount ?? 0) > 0): ?>
                            <span class="notif-badge" id="headerUnreadBadge"><?= (int) $unreadNotificationsCount ?></span>
                        <?php endif; ?>
                    </button>
                    <div class="dropdown-panel" id="portalNotifDropdown">
                        <div class="dropdown-header">
                            <span>Notifications</span>
                            <a href="<?= e(url('/portal/notifications')) ?>" class="text-small">View All</a>
                        </div>
                        <?php if (empty($headerNotifications)): ?>
                            <div style="padding:1.25rem; text-align:center;" class="text-muted text-small">
                                No notifications yet.
                            </div>
                        <?php else: ?>
                            <?php foreach ($headerNotifications as $hn): ?>
                                <a href="<?= e(url($hn['link'] ?: '/portal/notifications')) ?>" class="dropdown-item" style="<?= (int) $hn['is_read'] === 0 ? 'background:#F0F7FF;' : '' ?>">
                                    <i class="fa-solid fa-circle-info" style="color:var(--color-accent-blue);"></i>
                                    <div style="min-width:0;">
                                        <div class="fw-bold text-small" style="white-space:nowrap; overflow:hidden; text-overflow:ellipsis;"><?= e($hn['title']) ?></div>
                                        <div class="text-small text-muted"><?= e(format_datetime($hn['created_at'], 'M j, H:i')) ?></div>
                                    </div>
                                </a>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Profile Dropdown -->
                <div class="dropdown-wrap">
                    <button type="button" class="profile-trigger" data-dropdown-toggle="portalProfileDropdown">
                        <span class="profile-avatar"><?= e($initials) ?></span>
                        <span class="profile-meta">
                            <span class="p-name"><?= e($authUser['full_name'] ?? 'Member') ?></span>
                            <span class="p-role"><?= e($role) ?></span>
                        </span>
                        <i class="fa-solid fa-chevron-down" style="font-size:0.72rem; opacity:0.8;"></i>
                    </button>
                    <div class="dropdown-panel profile-panel" id="portalProfileDropdown">
                        <div class="dropdown-header">
                            <span>@<?= e($authUser['username'] ?? '') ?></span>
                            <span class="badge badge-active">Active</span>
                        </div>
                        <a href="<?= e(url('/portal/profile')) ?>" class="dropdown-item">
                            <i class="fa-solid fa-user-pen"></i> My Profile
                        </a>
                        <a href="<?= e(url('/portal/change-password')) ?>" class="dropdown-item">
                            <i class="fa-solid fa-lock"></i> Change Password
                        </a>
                        <a href="<?= e(url('/portal/activity')) ?>" class="dropdown-item">
                            <i class="fa-solid fa-clock-rotate-left"></i> Activity History
                        </a>
                        <form method="POST" action="<?= e(url('/logout')) ?>" style="margin:0;">
                            <?= csrf_field() ?>
                            <button type="submit" class="dropdown-item" style="color:var(--color-danger);">
                                <i class="fa-solid fa-right-from-bracket"></i> Sign Out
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
                        <a href="<?= e(url('/portal/dashboard')) ?>"><i class="fa-solid fa-house"></i> Portal</a>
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
            <div>&copy; <?= date('Y') ?> <?= e($schoolName) ?> - <?= e($systemName) ?></div>
            <div>CREATED BY NSHIMIYIMANA PATRICK &copy; All right reserved.</div>
        </footer>
    </div>
</div>

<script src="<?= e(asset('js/jquery.min.js')) ?>"></script>
<script src="<?= e(asset('js/app.js')) ?>"></script>
</body>
</html>
