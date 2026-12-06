<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\ActivityLog;
use App\Models\Alumni;
use App\Models\Donation;
use App\Models\Event;
use App\Models\LoginHistory;
use App\Models\Notification;
use App\Models\Staff;
use App\Models\User;
use App\Models\UserPermission;

/**
 * DashboardController
 * Powers both the Registered User Portal Dashboard (Alumni & Staff) and the Administrator Dashboard.
 */
class DashboardController extends Controller
{
    public function portalDashboard(): void
    {
        $user = current_user();
        if ($user === null) {
            $this->redirect('/login');
        }
        if ($user['role'] === 'admin') {
            $this->redirect('/admin/dashboard');
        }

        $alumniModel = new Alumni();
        $staffModel = new Staff();
        $eventModel = new Event();
        $donationModel = new Donation();
        $logModel = new ActivityLog();
        $notifModel = new Notification();

        $upcomingEvents = $eventModel->getUpcomingPublished(4);
        $recentLogs = $logModel->paginate(['user_id' => (int) $user['user_id']], 1, 5)['items'];
        $recentNotifications = $notifModel->getRecentForUser((int) $user['user_id'], (string) $user['role'], 4);

        if ($user['role'] === 'alumni') {
            $alumniProfile = $alumniModel->findByUserId((int) $user['user_id']);
            $donationSummary = $alumniProfile
                ? $donationModel->getSummaryForAlumni((int) $alumniProfile['alumni_id'])
                : ['donation_count' => 0, 'total_amount' => 0.0, 'last_donation_date' => null, 'events_supported' => 0];
            $recentDonations = $alumniProfile
                ? array_slice($donationModel->getForAlumni((int) $alumniProfile['alumni_id']), 0, 4)
                : [];

            $this->view('alumni/dashboard', [
                'pageTitle'           => 'Alumni Dashboard',
                'breadcrumbs'         => [['label' => 'Dashboard']],
                'alumniProfile'       => $alumniProfile,
                'donationSummary'     => $donationSummary,
                'recentDonations'     => $recentDonations,
                'upcomingEvents'      => $upcomingEvents,
                'recentLogs'          => $recentLogs,
                'recentNotifications' => $recentNotifications,
            ], 'portal');
            return;
        }

        // Staff Portal Dashboard
        $staffProfile = $staffModel->findByUserId((int) $user['user_id']);
        $permissions = (new UserPermission())->getUserPermissionKeys((int) $user['user_id']);
        $permLabels = (array) app_config('staff_permissions', []);

        $systemOverview = [
            'total_alumni'    => $alumniModel->countAll(),
            'upcoming_events' => $eventModel->getSummaryCounts()['upcoming_events'],
            'total_events'    => $eventModel->getSummaryCounts()['total_events'],
            'total_donations' => $donationModel->getGlobalSummary()['total_donations'],
            'donation_amount' => $donationModel->getGlobalSummary()['total_amount'],
        ];

        $this->view('staff/dashboard', [
            'pageTitle'           => 'Staff Workspace Dashboard',
            'breadcrumbs'         => [['label' => 'Dashboard']],
            'staffProfile'        => $staffProfile,
            'permissions'         => $permissions,
            'permLabels'          => $permLabels,
            'systemOverview'      => $systemOverview,
            'upcomingEvents'      => $upcomingEvents,
            'recentLogs'          => $recentLogs,
            'recentNotifications' => $recentNotifications,
        ], 'portal');
    }

    public function adminDashboard(): void
    {
        $userModel = new User();
        $alumniModel = new Alumni();
        $staffModel = new Staff();
        $eventModel = new Event();
        $donationModel = new Donation();
        $logModel = new ActivityLog();
        $loginHistoryModel = new LoginHistory();

        $userStats = $userModel->getSummaryCounts();
        $staffStats = $staffModel->getSummaryCounts();
        $eventStats = $eventModel->getSummaryCounts();
        $donationStats = $donationModel->getGlobalSummary();

        $stats = [
            'total_alumni'       => $alumniModel->countAll(),
            'total_staff'        => $staffStats['total_staff'],
            'total_users'        => $userStats['total_users'],
            'pending_staff'      => $staffStats['pending_staff'],
            'active_accounts'    => $userStats['active_accounts'],
            'suspended_accounts' => $userStats['suspended_accounts'],
            'total_events'       => $eventStats['total_events'],
            'upcoming_events'    => $eventStats['upcoming_events'],
            'completed_events'   => $eventStats['completed_events'],
            'donation_count'     => $donationStats['total_donations'],
            'donation_total'     => $donationStats['total_amount'],
            'failed_logins_24h'  => $loginHistoryModel->countFailedLast24Hours(),
        ];

        $pendingStaffRecords = $staffModel->paginate(['status' => 'pending'], 1, 5)['items'];
        $recentDonations = $donationModel->getRecentDonations(5);
        $upcomingEvents = $eventModel->getUpcomingPublished(4);
        $recentLogs = $logModel->getRecent(7);

        $this->view('admin/dashboard', [
            'pageTitle'           => 'Administrator Dashboard',
            'breadcrumbs'         => [['label' => 'Administrator Dashboard']],
            'stats'               => $stats,
            'pendingStaffRecords' => $pendingStaffRecords,
            'recentDonations'     => $recentDonations,
            'upcomingEvents'      => $upcomingEvents,
            'recentLogs'          => $recentLogs,
        ], 'admin');
    }
}
