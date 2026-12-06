<?php
declare(strict_types=1);

namespace App\Middleware;

/**
 * Redirects already signed-in users away from guest-only pages (login/signup).
 */
class GuestMiddleware
{
    public function handle(): void
    {
        $user = current_user();
        if ($user !== null) {
            redirect_to(home_dashboard_for_user($user));
        }
    }
}
