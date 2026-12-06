<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\LoginHistory;
use App\Models\User;

/**
 * LoginHistoryController
 * Module 8: Login History & Failed Login Monitoring.
 */
class LoginHistoryController extends Controller
{
    public function adminIndex(): void
    {
        $loginModel = new LoginHistory();
        $filters = [
            'q'         => trim((string) ($_GET['q'] ?? '')),
            'user_id'   => trim((string) ($_GET['user_id'] ?? '')),
            'status'    => trim((string) ($_GET['status'] ?? '')),
            'date_from' => trim((string) ($_GET['date_from'] ?? '')),
            'date_to'   => trim((string) ($_GET['date_to'] ?? '')),
        ];
        $page = max(1, (int) ($_GET['page'] ?? 1));

        $result = $loginModel->paginate($filters, $page, 15);

        $this->view('logs/login_history', [
            'pageTitle'       => 'Login History & Security Monitor',
            'breadcrumbs'     => [['label' => 'Login History']],
            'records'         => $result['items'],
            'meta'            => $result['meta'],
            'failedLast24h'   => $loginModel->countFailedLast24Hours(),
            'filters'         => $filters,
            'users'           => (new User())->getAllUsersSimple(),
        ], 'admin');
    }

    public function exportCsv(): void
    {
        $filters = [
            'q'         => trim((string) ($_GET['q'] ?? '')),
            'user_id'   => trim((string) ($_GET['user_id'] ?? '')),
            'status'    => trim((string) ($_GET['status'] ?? '')),
            'date_from' => trim((string) ($_GET['date_from'] ?? '')),
            'date_to'   => trim((string) ($_GET['date_to'] ?? '')),
        ];

        $result = (new LoginHistory())->paginate($filters, 1, 10000);
        $this->logActivity('LOGIN_HISTORY_EXPORT', 'Auth', 'Exported ' . count($result['items']) . ' login history entries to CSV.');

        $rows = [];
        foreach ($result['items'] as $r) {
            $rows[] = [
                $r['history_id'],
                $r['created_at'],
                $r['identifier_attempted'],
                $r['full_name'] ?? 'Unmatched',
                $r['role'] ?? '',
                $r['status'],
                $r['failure_reason'] ?? '',
                $r['ip_address'] ?? '',
                $r['user_agent'] ?? '',
            ];
        }

        csv_download(
            'login_history_' . date('Ymd_His') . '.csv',
            ['Record ID', 'Timestamp', 'Identifier Attempted', 'Matched Account', 'Role', 'Status', 'Failure Reason', 'IP Address', 'Browser / User Agent'],
            $rows
        );
    }
}
