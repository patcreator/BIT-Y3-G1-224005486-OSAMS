<?php
declare(strict_types=1);

use App\Controllers\ActivityLogController;
use App\Controllers\AlumniController;
use App\Controllers\AuthController;
use App\Controllers\DashboardController;
use App\Controllers\DonationController;
use App\Controllers\EventController;
use App\Controllers\LoginHistoryController;
use App\Controllers\NotificationController;
use App\Controllers\ProfileController;
use App\Controllers\PublicController;
use App\Controllers\ReportController;
use App\Controllers\SettingsController;
use App\Controllers\StaffController;
use App\Controllers\UserController;
use App\Core\Router;
use App\Middleware\AuthMiddleware;
use App\Middleware\GuestMiddleware;
use App\Middleware\PermissionMiddleware;
use App\Middleware\RoleMiddleware;

/** @var Router $router */

/* ============================================================================
 * 1. PUBLIC WEBSITE ROUTES (Visitors — No Authentication Required)
 * ========================================================================== */
$router->get('/', [PublicController::class, 'home']);
$router->get('/about', [PublicController::class, 'about']);
$router->get('/alumni', [PublicController::class, 'alumni']);
$router->get('/events', [PublicController::class, 'events']);
$router->get('/events/{id}', [PublicController::class, 'eventDetail']);
$router->get('/contact', [PublicController::class, 'contact']);

/* ============================================================================
 * 2. AUTHENTICATION & ACCOUNT RECOVERY ROUTES
 * ========================================================================== */
$router->get('/login', [AuthController::class, 'showLogin'], [GuestMiddleware::class]);
$router->post('/login', [AuthController::class, 'login'], [GuestMiddleware::class]);

$router->get('/register', [AuthController::class, 'showRegisterChoice'], [GuestMiddleware::class]);
$router->get('/register/alumni', [AuthController::class, 'showRegisterAlumni'], [GuestMiddleware::class]);
$router->post('/register/alumni', [AuthController::class, 'registerAlumni'], [GuestMiddleware::class]);

$router->get('/register/staff', [AuthController::class, 'showRegisterStaff'], [GuestMiddleware::class]);
$router->post('/register/staff', [AuthController::class, 'registerStaff'], [GuestMiddleware::class]);

$router->get('/forgot-password', [AuthController::class, 'showForgotPassword'], [GuestMiddleware::class]);
$router->post('/forgot-password', [AuthController::class, 'sendResetLink'], [GuestMiddleware::class]);
$router->get('/reset-password', [AuthController::class, 'showResetPassword'], [GuestMiddleware::class]);
$router->post('/reset-password', [AuthController::class, 'resetPassword'], [GuestMiddleware::class]);

// Initial secure administrator setup (locked once at least 1 admin exists)
$router->get('/setup-admin', [AuthController::class, 'showInitialSetup']);
$router->post('/setup-admin', [AuthController::class, 'completeInitialSetup']);

$router->post('/logout', [AuthController::class, 'logout'], [AuthMiddleware::class]);

/* ============================================================================
 * 3. REGISTERED USER PORTAL ROUTES (Alumni & Approved Staff)
 * ========================================================================== */
$portalAuth = [AuthMiddleware::class, [RoleMiddleware::class, 'alumni', 'staff']];

$router->get('/portal/dashboard', [DashboardController::class, 'portalDashboard'], $portalAuth);
$router->get('/portal/profile', [ProfileController::class, 'show'], $portalAuth);
$router->post('/portal/profile', [ProfileController::class, 'update'], $portalAuth);
$router->get('/portal/change-password', [ProfileController::class, 'showChangePassword'], $portalAuth);
$router->post('/portal/change-password', [ProfileController::class, 'updatePassword'], $portalAuth);

$router->get('/portal/events', [EventController::class, 'portalIndex'], $portalAuth);
$router->get('/portal/events/{id}', [EventController::class, 'portalShow'], $portalAuth);
$router->get('/portal/donations', [DonationController::class, 'myDonations'], $portalAuth);
$router->get('/portal/activity', [ActivityLogController::class, 'myActivity'], $portalAuth);

$router->get('/portal/notifications', [NotificationController::class, 'portalIndex'], $portalAuth);
$router->post('/portal/notifications/mark-all-read', [NotificationController::class, 'markAllRead'], [AuthMiddleware::class]);
$router->post('/portal/notifications/{id}/read', [NotificationController::class, 'markRead'], [AuthMiddleware::class]);

/* ----------------------------------------------------------------------------
 * 3b. CONFIGURABLE STAFF MANAGEMENT ROUTES INSIDE PORTAL
 * Enforced strictly via PermissionMiddleware on every endpoint.
 * -------------------------------------------------------------------------- */
$staffAlumniMw = [AuthMiddleware::class, [RoleMiddleware::class, 'staff', 'admin'], [PermissionMiddleware::class, 'manage_alumni']];
$router->get('/portal/manage/alumni', [AlumniController::class, 'index'], $staffAlumniMw);
$router->post('/portal/manage/alumni', [AlumniController::class, 'store'], $staffAlumniMw);
$router->get('/portal/manage/alumni/export', [AlumniController::class, 'exportCsv'], $staffAlumniMw);
$router->get('/portal/manage/alumni/{id}', [AlumniController::class, 'show'], $staffAlumniMw);
$router->post('/portal/manage/alumni/{id}/update', [AlumniController::class, 'update'], $staffAlumniMw);
$router->post('/portal/manage/alumni/{id}/link', [AlumniController::class, 'linkAccount'], $staffAlumniMw);
$router->post('/portal/manage/alumni/{id}/toggle-status', [AlumniController::class, 'toggleStatus'], $staffAlumniMw);

$staffEventsMw = [AuthMiddleware::class, [RoleMiddleware::class, 'staff', 'admin'], [PermissionMiddleware::class, 'manage_events']];
$router->get('/portal/manage/events', [EventController::class, 'manageIndex'], $staffEventsMw);
$router->post('/portal/manage/events', [EventController::class, 'store'], $staffEventsMw);
$router->get('/portal/manage/events/{id}', [EventController::class, 'showManage'], $staffEventsMw);
$router->post('/portal/manage/events/{id}/update', [EventController::class, 'update'], $staffEventsMw);
$router->post('/portal/manage/events/{id}/status', [EventController::class, 'changeStatus'], $staffEventsMw);

$staffDonationsMw = [AuthMiddleware::class, [RoleMiddleware::class, 'staff', 'admin'], [PermissionMiddleware::class, 'manage_donations']];
$router->get('/portal/manage/donations', [DonationController::class, 'manageIndex'], $staffDonationsMw);
$router->post('/portal/manage/donations', [DonationController::class, 'store'], $staffDonationsMw);
$router->get('/portal/manage/donations/export', [DonationController::class, 'exportCsv'], $staffDonationsMw);
$router->get('/portal/manage/donations/{id}', [DonationController::class, 'showManage'], $staffDonationsMw);
$router->post('/portal/manage/donations/{id}/update', [DonationController::class, 'update'], $staffDonationsMw);

$staffReportsMw = [AuthMiddleware::class, [RoleMiddleware::class, 'staff', 'admin'], [PermissionMiddleware::class, 'view_reports']];
$router->get('/portal/manage/reports', [ReportController::class, 'index'], $staffReportsMw);
$router->get('/portal/manage/reports/export', [ReportController::class, 'export'], $staffReportsMw);

$staffLogsMw = [AuthMiddleware::class, [RoleMiddleware::class, 'staff', 'admin'], [PermissionMiddleware::class, 'view_activity_logs']];
$router->get('/portal/manage/logs', [ActivityLogController::class, 'adminIndex'], $staffLogsMw);
$router->get('/portal/manage/logs/{id}', [ActivityLogController::class, 'showDetail'], $staffLogsMw);

/* ============================================================================
 * 4. DEDICATED ADMINISTRATOR MANAGEMENT PORTAL ROUTES
 * Strictly guarded by AuthMiddleware + RoleMiddleware('admin')
 * ========================================================================== */
$adminMw = [AuthMiddleware::class, [RoleMiddleware::class, 'admin']];

$router->get('/admin', [DashboardController::class, 'adminDashboard'], $adminMw);
$router->get('/admin/dashboard', [DashboardController::class, 'adminDashboard'], $adminMw);

// Alumni Management
$router->get('/admin/alumni', [AlumniController::class, 'index'], $adminMw);
$router->post('/admin/alumni', [AlumniController::class, 'store'], $adminMw);
$router->get('/admin/alumni/export', [AlumniController::class, 'exportCsv'], $adminMw);
$router->get('/admin/alumni/{id}', [AlumniController::class, 'show'], $adminMw);
$router->post('/admin/alumni/{id}/update', [AlumniController::class, 'update'], $adminMw);
$router->post('/admin/alumni/{id}/link', [AlumniController::class, 'linkAccount'], $adminMw);
$router->post('/admin/alumni/{id}/toggle-status', [AlumniController::class, 'toggleStatus'], $adminMw);
$router->post('/admin/alumni/{id}/delete', [AlumniController::class, 'delete'], $adminMw);

// Staff Management
$router->get('/admin/staff', [StaffController::class, 'index'], $adminMw);
$router->post('/admin/staff', [StaffController::class, 'store'], $adminMw);
$router->get('/admin/staff/{id}', [StaffController::class, 'show'], $adminMw);
$router->post('/admin/staff/{id}/update', [StaffController::class, 'update'], $adminMw);
$router->post('/admin/staff/{id}/approve', [StaffController::class, 'approve'], $adminMw);
$router->post('/admin/staff/{id}/reject', [StaffController::class, 'reject'], $adminMw);
$router->post('/admin/staff/{id}/toggle-status', [StaffController::class, 'toggleStatus'], $adminMw);
$router->post('/admin/staff/{id}/delete', [StaffController::class, 'delete'], $adminMw);

// User Accounts Management
$router->get('/admin/users', [UserController::class, 'index'], $adminMw);
$router->post('/admin/users', [UserController::class, 'store'], $adminMw);
$router->get('/admin/users/{id}', [UserController::class, 'show'], $adminMw);
$router->post('/admin/users/{id}/update', [UserController::class, 'update'], $adminMw);
$router->post('/admin/users/{id}/status', [UserController::class, 'changeStatus'], $adminMw);
$router->post('/admin/users/{id}/reset-password', [UserController::class, 'initiatePasswordReset'], $adminMw);

// Event Management
$router->get('/admin/events', [EventController::class, 'manageIndex'], $adminMw);
$router->post('/admin/events', [EventController::class, 'store'], $adminMw);
$router->get('/admin/events/{id}', [EventController::class, 'showManage'], $adminMw);
$router->post('/admin/events/{id}/update', [EventController::class, 'update'], $adminMw);
$router->post('/admin/events/{id}/status', [EventController::class, 'changeStatus'], $adminMw);
$router->post('/admin/events/{id}/delete', [EventController::class, 'delete'], $adminMw);

// Donation Management
$router->get('/admin/donations', [DonationController::class, 'manageIndex'], $adminMw);
$router->post('/admin/donations', [DonationController::class, 'store'], $adminMw);
$router->get('/admin/donations/export', [DonationController::class, 'exportCsv'], $adminMw);
$router->get('/admin/donations/{id}', [DonationController::class, 'showManage'], $adminMw);
$router->post('/admin/donations/{id}/update', [DonationController::class, 'update'], $adminMw);
$router->post('/admin/donations/{id}/delete', [DonationController::class, 'delete'], $adminMw);

// Reports & Analytics
$router->get('/admin/reports', [ReportController::class, 'index'], $adminMw);
$router->get('/admin/reports/export', [ReportController::class, 'export'], $adminMw);

// Activity Logs & Login History
$router->get('/admin/logs', [ActivityLogController::class, 'adminIndex'], $adminMw);
$router->get('/admin/logs/export', [ActivityLogController::class, 'exportCsv'], $adminMw);
$router->get('/admin/logs/{id}', [ActivityLogController::class, 'showDetail'], $adminMw);

$router->get('/admin/login-history', [LoginHistoryController::class, 'adminIndex'], $adminMw);
$router->get('/admin/login-history/export', [LoginHistoryController::class, 'exportCsv'], $adminMw);

// Notifications & Announcements
$router->get('/admin/notifications', [NotificationController::class, 'adminIndex'], $adminMw);
$router->post('/admin/notifications/broadcast', [NotificationController::class, 'broadcast'], $adminMw);
$router->post('/admin/notifications/mark-all-read', [NotificationController::class, 'markAllRead'], $adminMw);
$router->post('/admin/notifications/{id}/read', [NotificationController::class, 'markRead'], $adminMw);
$router->post('/admin/notifications/{id}/delete', [NotificationController::class, 'delete'], $adminMw);

// System Settings, Admin Profile & Change Password
$router->get('/admin/settings', [SettingsController::class, 'index'], $adminMw);
$router->post('/admin/settings', [SettingsController::class, 'update'], $adminMw);
$router->get('/admin/profile', [ProfileController::class, 'show'], $adminMw);
$router->post('/admin/profile', [ProfileController::class, 'update'], $adminMw);
$router->get('/admin/change-password', [ProfileController::class, 'showChangePassword'], $adminMw);
$router->post('/admin/change-password', [ProfileController::class, 'updatePassword'], $adminMw);
