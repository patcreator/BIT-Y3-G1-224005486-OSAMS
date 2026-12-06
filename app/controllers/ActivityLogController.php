<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\ActivityLog;
use App\Models\LoginHistory;
use App\Models\User;

/**
 * ActivityLogController
 * Module 7: Append-Only Audit Logs + Personal Activity History.
 */
class ActivityLogController extends Controller
{
    /**
     * Personal Activity History for Alumni & Staff in Registered User Portal.
     */
    public function myActivity(): void
    {
        $user = current_user();
        if ($user === null) {
            $this->redirect('/login');
        }

        $logModel = new ActivityLog();
        $loginModel = new LoginHistory();

        $page = max(1, (int) ($_GET['page'] ?? 1));
        $logs = $logModel->paginate(['user_id' => (int) $user['user_id']], $page, 12);
        $logins = $loginModel->paginate(['user_id' => (int) $user['user_id']], 1, 8)['items'];

        $this->view('logs/my_activity', [
            'pageTitle'   => 'My Activity & Login History',
            'breadcrumbs' => [['label' => 'Activity History']],
            'logs'        => $logs['items'],
            'meta'        => $logs['meta'],
            'logins'      => $logins,
        ], 'portal');
    }

    /**
     * System-wide Activity Logs (Admin or Staff granted `view_activity_logs`).
     */
    public function adminIndex(): void
    {
        $logModel = new ActivityLog();
        $isAdminUser = is_admin();

        $filters = [
            'q'            => trim((string) ($_GET['q'] ?? '')),
            'user_id'      => $isAdminUser ? trim((string) ($_GET['user_id'] ?? '')) : '',
            'module'       => trim((string) ($_GET['module'] ?? '')),
            'action'       => trim((string) ($_GET['action'] ?? '')),
            'date_from'    => trim((string) ($_GET['date_from'] ?? '')),
            'date_to'      => trim((string) ($_GET['date_to'] ?? '')),
            'staff_scoped' => !$isAdminUser,
        ];
        $page = max(1, (int) ($_GET['page'] ?? 1));

        $result = $logModel->paginate($filters, $page, 15);

        $this->view('logs/admin_index', [
            'pageTitle'   => 'System Activity Logs',
            'breadcrumbs' => [['label' => 'Activity Logs']],
            'logs'        => $result['items'],
            'meta'        => $result['meta'],
            'filters'     => $filters,
            'users'       => $isAdminUser ? (new User())->getAllUsersSimple() : [],
            'modules'     => $logModel->getDistinctModules(),
            'actions'     => $logModel->getDistinctActions(),
            'routePrefix' => $isAdminUser ? '/admin/logs' : '/portal/manage/logs',
        ], $this->resolveManagementLayout());
    }

    public function showDetail(string $id): void
    {
        $log = (new ActivityLog())->findDetailed((int) $id);
        if ($log === null) {
            if ($this->isAjax()) {
                $this->json(['success' => false, 'message' => 'Log entry not found.'], 404);
            }
            set_flash('error', 'Audit log entry not found.');
            $this->redirect(is_admin() ? '/admin/logs' : '/portal/manage/logs');
        }

        if (!is_admin() && !in_array($log['module'], ['Alumni', 'Events', 'Donations', 'Auth'], true)) {
            $this->json(['success' => false, 'message' => 'Access denied.'], 403);
        }

        if ($this->isAjax()) {
            $this->json(['success' => true, 'log' => $log]);
        }

        $this->view('logs/show_detail', [
            'pageTitle'   => 'Audit Log #' . $log['log_id'],
            'breadcrumbs' => [
                ['label' => 'Activity Logs', 'url' => is_admin() ? '/admin/logs' : '/portal/manage/logs'],
                ['label' => 'Log #' . $log['log_id']],
            ],
            'log'         => $log,
        ], $this->resolveManagementLayout());
    }

    public function exportCsv(): void
    {
        $filters = [
            'q'         => trim((string) ($_GET['q'] ?? '')),
            'user_id'   => trim((string) ($_GET['user_id'] ?? '')),
            'module'    => trim((string) ($_GET['module'] ?? '')),
            'action'    => trim((string) ($_GET['action'] ?? '')),
            'date_from' => trim((string) ($_GET['date_from'] ?? '')),
            'date_to'   => trim((string) ($_GET['date_to'] ?? '')),
        ];

        $result = (new ActivityLog())->paginate($filters, 1, 10000);
        $this->logActivity('AUDIT_LOG_EXPORT', 'Logs', 'Exported ' . count($result['items']) . ' audit log entries to CSV.');

        $rows = [];
        foreach ($result['items'] as $l) {
            $rows[] = [
                $l['log_id'],
                $l['created_at'],
                $l['full_name'] ?? 'Guest / System',
                $l['username'] ?? '',
                $l['role'] ?? '',
                $l['module'],
                $l['action'],
                $l['description'],
                $l['ip_address'] ?? '',
                $l['user_agent'] ?? '',
            ];
        }

        csv_download(
            'audit_activity_logs_' . date('Ymd_His') . '.csv',
            ['Log ID', 'Timestamp', 'User Name', 'Username', 'Role', 'Module', 'Action', 'Description', 'IP Address', 'User Agent'],
            $rows
        );
    }
}
