<?php
declare(strict_types=1);

namespace App\Middleware;

/**
 * Enforces configurable module permission for Staff (Administrators automatically pass).
 */
class PermissionMiddleware
{
    public function handle(string $permissionKey): void
    {
        $user = current_user();
        if ($user === null) {
            set_flash('error', 'Please sign in to continue.');
            redirect_to('/login');
        }

        if (!has_permission($permissionKey)) {
            if (is_ajax_request()) {
                json_response(['success' => false, 'message' => 'Access denied: missing required module permission.'], 403);
            }
            set_flash('error', 'You do not have permission to perform that action. Contact the System Administrator if access is required.');
            redirect_to(home_dashboard_for_user($user));
        }
    }
}
