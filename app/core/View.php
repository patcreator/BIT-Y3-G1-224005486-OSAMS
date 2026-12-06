<?php
declare(strict_types=1);

namespace App\Core;

use RuntimeException;

/**
 * View Renderer
 * Supports three distinct layouts: 'public', 'portal', 'admin' (or null for standalone).
 */
class View
{
    public static function render(string $view, array $data = [], ?string $layout = 'public'): void
    {
        $viewFile = BASE_PATH . '/app/views/' . trim($view, '/') . '.php';
        if (!is_file($viewFile)) {
            throw new RuntimeException("View file not found: {$view}");
        }

        $settings = system_settings();
        $currentUser = current_user();
        $unreadNotificationsCount = 0;
        $headerNotifications = [];
        $userPermissions = [];

        if ($currentUser !== null) {
            $notifModel = new \App\Models\Notification();
            $unreadNotificationsCount = $notifModel->countUnreadForUser((int) $currentUser['user_id'], (string) $currentUser['role']);
            $headerNotifications = $notifModel->getRecentForUser((int) $currentUser['user_id'], (string) $currentUser['role'], 5);
            if ($currentUser['role'] === 'staff') {
                $permModel = new \App\Models\UserPermission();
                $userPermissions = $permModel->getUserPermissionKeys((int) $currentUser['user_id']);
            }
        }

        $shared = [
            'appSettings'              => $settings,
            'authUser'                 => $currentUser,
            'unreadNotificationsCount' => $unreadNotificationsCount,
            'headerNotifications'      => $headerNotifications,
            'userPermissions'          => $userPermissions,
        ];

        $vars = array_merge($shared, $data);
        extract($vars, EXTR_SKIP);

        ob_start();
        require $viewFile;
        $content = ob_get_clean();

        if ($layout === null) {
            echo $content;
            return;
        }

        $layoutFile = BASE_PATH . '/app/views/layouts/' . $layout . '.php';
        if (!is_file($layoutFile)) {
            throw new RuntimeException("Layout file not found: {$layout}");
        }

        require $layoutFile;
    }

    public static function partial(string $partial, array $data = []): void
    {
        $file = BASE_PATH . '/app/views/' . trim($partial, '/') . '.php';
        if (is_file($file)) {
            extract($data, EXTR_SKIP);
            require $file;
        }
    }
}
