<?php
declare(strict_types=1);

namespace App\Middleware;

/**
 * Ensures visitor is authenticated and holds an active account.
 */
class AuthMiddleware
{
    public function handle(): void
    {
        if (!is_logged_in()) {
            if (is_ajax_request()) {
                json_response(['success' => false, 'message' => 'Authentication required. Please sign in.'], 401);
            }
            set_flash('error', 'Please sign in to access your portal.');
            redirect_to('/login');
        }
    }
}
