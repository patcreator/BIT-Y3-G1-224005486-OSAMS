<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Notification;
use App\Models\User;
use Validator;

/**
 * NotificationController
 * Module 10: Internal Notifications & Administrator Announcements.
 */
class NotificationController extends Controller
{
    public function portalIndex(): void
    {
        $user = current_user();
        if ($user === null) {
            $this->redirect('/login');
        }

        $page = max(1, (int) ($_GET['page'] ?? 1));
        $notifModel = new Notification();
        $result = $notifModel->paginateForUser((int) $user['user_id'], (string) $user['role'], $page, 12);

        $this->view('notifications/portal_index', [
            'pageTitle'     => 'My Notifications',
            'breadcrumbs'   => [['label' => 'Notifications']],
            'notifications' => $result['items'],
            'meta'          => $result['meta'],
        ], 'portal');
    }

    public function adminIndex(): void
    {
        $user = current_user();
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $notifModel = new Notification();

        $myFeed = $notifModel->paginateForUser((int) $user['user_id'], 'admin', 1, 8)['items'];
        $allSent = $notifModel->paginateAllForAdmin($page, 12);

        $this->view('notifications/admin_index', [
            'pageTitle'   => 'Notifications & System Announcements',
            'breadcrumbs' => [['label' => 'Notifications']],
            'myFeed'      => $myFeed,
            'allSent'     => $allSent['items'],
            'meta'        => $allSent['meta'],
            'users'       => (new User())->getAllUsersSimple(),
            'errors'      => validation_errors(),
        ], 'admin');
    }

    public function markRead(string $id): void
    {
        $this->verifyCsrf();
        $user = current_user();
        if ($user === null) {
            $this->redirect('/login');
        }

        $notifModel = new Notification();
        $notifModel->markAsReadForUser((int) $id, (int) $user['user_id'], (string) $user['role']);

        if ($this->isAjax()) {
            $remaining = $notifModel->countUnreadForUser((int) $user['user_id'], (string) $user['role']);
            $this->json(['success' => true, 'unread_count' => $remaining]);
        }

        $referer = $_SERVER['HTTP_REFERER'] ?? url(is_admin() ? '/admin/notifications' : '/portal/notifications');
        header('Location: ' . $referer);
        exit;
    }

    public function markAllRead(): void
    {
        $this->verifyCsrf();
        $user = current_user();
        if ($user === null) {
            $this->redirect('/login');
        }

        (new Notification())->markAllReadForUser((int) $user['user_id'], (string) $user['role']);

        if ($this->isAjax()) {
            $this->json(['success' => true, 'unread_count' => 0]);
        }

        set_flash('success', 'All notifications marked as read.');
        $this->redirect(is_admin() ? '/admin/notifications' : '/portal/notifications');
    }

    public function broadcast(): void
    {
        $this->verifyCsrf();
        $admin = current_user();

        $data = [
            'audience'        => trim((string) ($_POST['audience'] ?? 'all')),
            'specific_user'   => trim((string) ($_POST['specific_user'] ?? '')),
            'title'           => trim((string) ($_POST['title'] ?? '')),
            'message'         => trim((string) ($_POST['message'] ?? '')),
            'type'            => in_array($_POST['type'] ?? 'announcement', ['announcement', 'info', 'success', 'warning'], true)
                ? $_POST['type']
                : 'announcement',
            'link'            => trim((string) ($_POST['link'] ?? '')),
        ];

        $validator = Validator::make($data)
            ->required('title', 'Announcement title')->minLength('title', 4, 'Announcement title')->maxLength('title', 180, 'Announcement title')
            ->required('message', 'Announcement message')->minLength('message', 6, 'Announcement message')
            ->in('audience', ['all', 'alumni', 'staff', 'admin', 'specific_user'], 'Target audience');

        if ($data['audience'] === 'specific_user' && (!ctype_digit($data['specific_user']) || (int) $data['specific_user'] <= 0)) {
            $validator->addError('specific_user', 'Please select a recipient user.');
        }

        if ($validator->fails()) {
            set_validation_errors($validator->errors());
            set_flash('error', $validator->firstError());
            $this->redirect('/admin/notifications');
        }

        $notifModel = new Notification();
        $linkVal = $data['link'] !== '' ? $data['link'] : null;

        if ($data['audience'] === 'specific_user') {
            $notifModel->notifyUser((int) $data['specific_user'], $data['title'], $data['message'], $data['type'], $linkVal, (int) $admin['user_id']);
            $delivered = 1;
        } else {
            $delivered = $notifModel->broadcastAnnouncement($data['audience'], $data['title'], $data['message'], $data['type'], $linkVal, (int) $admin['user_id']);
        }

        $this->logActivity('ANNOUNCEMENT_SEND', 'Notifications', "Published announcement '{$data['title']}' to audience '{$data['audience']}' ({$delivered} recipient(s)).");
        set_flash('success', "Notification delivered to {$delivered} active recipient(s).");
        $this->redirect('/admin/notifications');
    }

    public function delete(string $id): void
    {
        $this->verifyCsrf();
        (new Notification())->deleteByAdmin((int) $id);
        $this->logActivity('NOTIFICATION_DELETE', 'Notifications', "Deleted notification record #{$id}.");
        set_flash('success', 'Notification entry deleted.');
        $this->redirect('/admin/notifications');
    }
}
