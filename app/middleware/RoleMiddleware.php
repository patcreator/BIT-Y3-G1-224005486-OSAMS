<?php
declare(strict_types=1);

namespace App\Middleware;

/**
 * Enforces strict server-side Role Authorization.
 */
class RoleMiddleware
{
    public function handle(string ...$allowedRoles): void
    {
        $user = current_user();
        if ($user === null) {
            set_flash('error', 'Please sign in to continue.');
            redirect_to('/login');
        }

        if (!in_array($user['role'], $allowedRoles, true)) {
            if (is_ajax_request()) {
                json_response(['success' => false, 'message' => 'Access denied: insufficient role privileges.'], 403);
            }
            set_flash('error', 'Access denied. You do not have permission to access that section.');
            redirect_to(home_dashboard_for_user($user));
        }
    }
}
