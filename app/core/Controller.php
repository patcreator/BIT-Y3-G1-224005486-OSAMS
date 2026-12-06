<?php
declare(strict_types=1);

namespace App\Core;

/**
 * Base Controller Class
 * Controllers coordinate Models, Middleware, Validation, and Views without inline HTML.
 */
abstract class Controller
{
    protected function view(string $view, array $data = [], ?string $layout = 'public'): void
    {
        View::render($view, $data, $layout);
    }

    protected function resolveManagementLayout(): string
    {
        $user = current_user();
        if ($user !== null && $user['role'] === 'admin') {
            return 'admin';
        }
        return 'portal';
    }

    protected function redirect(string $path): never
    {
        redirect_to($path);
    }

    protected function json(array $payload, int $status = 200): never
    {
        json_response($payload, $status);
    }

    protected function isAjax(): bool
    {
        return is_ajax_request();
    }

    protected function verifyCsrf(): void
    {
        if (!verify_csrf_request()) {
            if ($this->isAjax()) {
                $this->json([
                    'success' => false,
                    'message' => 'Security token expired or invalid. Please refresh the page and try again.',
                ], 419);
            }
            set_flash('error', 'Security token expired or invalid. Please submit the form again.');
            $referer = $_SERVER['HTTP_REFERER'] ?? '/';
            header('Location: ' . $referer);
            exit;
        }
    }

    protected function logActivity(string $action, string $module, string $description, ?int $overrideUserId = null): void
    {
        $userId = $overrideUserId ?? (current_user()['user_id'] ?? null);
        $logModel = new \App\Models\ActivityLog();
        $logModel->record(
            $userId !== null ? (int) $userId : null,
            $action,
            $module,
            $description,
            client_ip(),
            client_user_agent()
        );
    }
}
