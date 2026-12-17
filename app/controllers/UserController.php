<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Alumni;
use App\Models\Notification;
use App\Models\Staff;
use App\Models\User;
use Validator;

/**
 * UserController
 * Module 6: User Account Management (Administrator Portal).
 * Never displays password hashes or plaintext passwords; enforces secure admin password confirmation for role promotions/demotions.
 */
class UserController extends Controller
{
    public function index(): void
    {
        $userModel = new User();
        $filters = [
            'q'      => trim((string) ($_GET['q'] ?? '')),
            'role'   => trim((string) ($_GET['role'] ?? '')),
            'status' => trim((string) ($_GET['status'] ?? '')),
        ];
        $page = max(1, (int) ($_GET['page'] ?? 1));

        $result = $userModel->paginateUsers($filters, $page, 12);
        $generatedResetLink = $_SESSION['_admin_reset_link'] ?? null;
        unset($_SESSION['_admin_reset_link']);

        $this->view('admin/users_index', [
            'pageTitle'          => 'User Accounts Management',
            'breadcrumbs'        => [['label' => 'User Accounts']],
            'users'              => $result['items'],
            'meta'               => $result['meta'],
            'summary'            => $userModel->getSummaryCounts(),
            'filters'            => $filters,
            'generatedResetLink' => $generatedResetLink,
            'errors'             => validation_errors(),
        ], 'admin');
        clear_old_input();
    }

    public function show(string $id): void
    {
        $userModel = new User();
        $target = $userModel->findByIdSafe((int) $id);
        if ($target === null) {
            set_flash('error', 'User account not found.');
            $this->redirect('/admin/users');
        }

        $alumniProfile = (new Alumni())->findByUserId((int) $target['user_id']);
        $staffProfile = (new Staff())->findByUserId((int) $target['user_id']);

        $generatedResetLink = $_SESSION['_admin_reset_link'] ?? null;
        unset($_SESSION['_admin_reset_link']);

        $this->view('admin/user_show', [
            'pageTitle'          => 'Manage Account - ' . $target['full_name'],
            'breadcrumbs'        => [
                ['label' => 'User Accounts', 'url' => '/admin/users'],
                ['label' => $target['full_name']],
            ],
            'targetUser'         => $target,
            'alumniProfile'      => $alumniProfile,
            'staffProfile'       => $staffProfile,
            'generatedResetLink' => $generatedResetLink,
            'errors'             => validation_errors(),
        ], 'admin');
    }

    public function store(): void
    {
        $this->verifyCsrf();
        $admin = current_user();
        $userModel = new User();

        $data = [
            'full_name' => trim((string) ($_POST['full_name'] ?? '')),
            'username'  => trim((string) ($_POST['username'] ?? '')),
            'email'     => strtolower(trim((string) ($_POST['email'] ?? ''))),
            'phone'     => trim((string) ($_POST['phone'] ?? '')),
            'role'      => (string) ($_POST['role'] ?? 'alumni'),
            'status'    => (string) ($_POST['status'] ?? 'active'),
            'password'  => (string) ($_POST['password'] ?? ''),
        ];

        $validator = Validator::make($data)
            ->required('full_name', 'Full name')->minLength('full_name', 3, 'Full name')
            ->required('username', 'Username')->username('username')
            ->required('email', 'Email address')->email('email')
            ->in('role', ['admin', 'staff', 'alumni'], 'Account Role')
            ->in('status', ['active', 'pending', 'suspended'], 'Account Status')
            ->required('password', 'Initial password')->passwordStrength('password', 'Initial password')
            ->phone('phone');

        // Creating an administrator account requires confirming current administrator password
        if ($data['role'] === 'admin') {
            $adminConfirm = (string) ($_POST['admin_confirm_password'] ?? '');
            if ($adminConfirm === '' || !$userModel->verifyCurrentPassword((int) $admin['user_id'], $adminConfirm)) {
                $validator->addError('admin_confirm_password', 'Confirming your current Administrator password is required to grant Administrator privileges.');
            }
        }

        if ($data['username'] !== '' && $userModel->usernameExists($data['username'])) {
            $validator->addError('username', 'Username is already in use.');
        }
        if ($data['email'] !== '' && $userModel->emailExists($data['email'])) {
            $validator->addError('email', 'Email address is already in use.');
        }

        if ($validator->fails()) {
            set_validation_errors($validator->errors());
            set_old_input($data);
            set_flash('error', $validator->firstError());
            $this->redirect('/admin/users');
        }

        $newUserId = $userModel->create($data);
        $this->logActivity('USER_CREATE', 'Users', "Administrator created {$data['role']} account #{$newUserId}: {$data['full_name']} ({$data['username']}).");

        set_flash('success', "Created {$data['role']} account for {$data['full_name']}.");
        $this->redirect('/admin/users/' . $newUserId);
    }

    public function update(string $id): void
    {
        $this->verifyCsrf();
        $targetId = (int) $id;
        $admin = current_user();
        $userModel = new User();

        $existing = $userModel->findByIdSafe($targetId);
        if ($existing === null) {
            set_flash('error', 'User account not found.');
            $this->redirect('/admin/users');
        }

        $data = [
            'full_name' => trim((string) ($_POST['full_name'] ?? '')),
            'username'  => trim((string) ($_POST['username'] ?? '')),
            'email'     => strtolower(trim((string) ($_POST['email'] ?? ''))),
            'phone'     => trim((string) ($_POST['phone'] ?? '')),
            'role'      => (string) ($_POST['role'] ?? $existing['role']),
            'status'    => (string) ($_POST['status'] ?? $existing['status']),
        ];

        $validator = Validator::make($data)
            ->required('full_name', 'Full name')->minLength('full_name', 3, 'Full name')
            ->required('username', 'Username')->username('username')
            ->required('email', 'Email address')->email('email')
            ->in('role', ['admin', 'staff', 'alumni'], 'Account role')
            ->in('status', ['active', 'pending', 'suspended', 'rejected'], 'Account status')
            ->phone('phone');

        if ($data['username'] !== '' && $userModel->usernameExists($data['username'], $targetId)) {
            $validator->addError('username', 'Username is already taken by another user.');
        }
        if ($data['email'] !== '' && $userModel->emailExists($data['email'], $targetId)) {
            $validator->addError('email', 'Email is already assigned to another user.');
        }

        // Prevent locking out the last active administrator or self-suspension
        if ($targetId === (int) $admin['user_id']) {
            if ($data['status'] !== 'active') {
                $validator->addError('status', 'You cannot suspend or deactivate your own active Administrator session.');
            }
            if ($data['role'] !== 'admin') {
                $validator->addError('role', 'You cannot demote your own Administrator role.');
            }
        } elseif ($existing['role'] === 'admin' && ($data['role'] !== 'admin' || $data['status'] !== 'active')) {
            if ($userModel->countActiveAdmins() <= 1) {
                $validator->addError('role', 'At least one active Administrator must remain in the system.');
            }
        }

        // Role changes require explicit admin password confirmation
        $roleChanged = ($data['role'] !== $existing['role']);
        if ($roleChanged) {
            $adminConfirm = (string) ($_POST['admin_confirm_password'] ?? '');
            if ($adminConfirm === '' || !$userModel->verifyCurrentPassword((int) $admin['user_id'], $adminConfirm)) {
                $validator->addError('admin_confirm_password', 'Enter your current Administrator password to authorize changing an account role.');
            }
        }

        if ($validator->fails()) {
            set_validation_errors($validator->errors());
            set_flash('error', $validator->firstError());
            $this->redirect('/admin/users/' . $targetId);
        }

        $userModel->beginTransaction();
        try {
            $userModel->updateAccount($targetId, $data);

            // Sync status to staff/alumni records if linked
            (new Staff())->updateStatusByUserId($targetId, $data['status']);
            $linkedAlumni = (new Alumni())->findByUserId($targetId);
            if ($linkedAlumni !== null && in_array($data['status'], ['active', 'suspended'], true)) {
                (new Alumni())->updateRecordStatus((int) $linkedAlumni['alumni_id'], $data['status']);
            }

            if ($roleChanged) {
                $this->logActivity('ROLE_CHANGE', 'Users', "Changed role of user #{$targetId} ({$data['username']}) from {$existing['role']} to {$data['role']}.");
            }
            if ($data['status'] !== $existing['status']) {
                $act = $data['status'] === 'active' ? 'ACCOUNT_ACTIVATE' : 'ACCOUNT_SUSPEND';
                $this->logActivity($act, 'Users', "Changed account status of user #{$targetId} ({$data['username']}) from {$existing['status']} to {$data['status']}.");
                (new Notification())->notifyUser(
                    $targetId,
                    'Account Status Updated',
                    "Your account status has been updated to '{$data['status']}'.",
                    $data['status'] === 'active' ? 'success' : 'warning',
                    null,
                    (int) $admin['user_id']
                );
            } else {
                $this->logActivity('USER_UPDATE', 'Users', "Updated account information for user #{$targetId} ({$data['username']}).");
            }

            $userModel->commit();
        } catch (\Throwable $e) {
            $userModel->rollBack();
            log_system_error('User Update Error: ' . $e->getMessage());
            set_flash('error', 'Failed to update account.');
            $this->redirect('/admin/users/' . $targetId);
        }

        set_flash('success', "Account for {$data['full_name']} updated successfully.");
        $this->redirect('/admin/users/' . $targetId);
    }

    public function changeStatus(string $id): void
    {
        $this->verifyCsrf();
        $targetId = (int) $id;
        $newStatus = (string) ($_POST['status'] ?? '');
        $admin = current_user();
        $userModel = new User();

        if (!in_array($newStatus, ['active', 'suspended', 'rejected'], true)) {
            set_flash('error', 'Invalid status requested.');
            $this->redirect('/admin/users');
        }

        if ($targetId === (int) $admin['user_id']) {
            set_flash('error', 'You cannot alter the status of your own currently signed-in account.');
            $this->redirect('/admin/users');
        }

        $target = $userModel->findByIdSafe($targetId);
        if ($target === null) {
            set_flash('error', 'User account not found.');
            $this->redirect('/admin/users');
        }

        if ($target['role'] === 'admin' && $newStatus !== 'active' && $userModel->countActiveAdmins() <= 1) {
            set_flash('error', 'Cannot suspend the last active Administrator account.');
            $this->redirect('/admin/users');
        }

        $userModel->beginTransaction();
        try {
            $userModel->updateStatus($targetId, $newStatus);
            (new Staff())->updateStatusByUserId($targetId, $newStatus);
            $linkedAlumni = (new Alumni())->findByUserId($targetId);
            if ($linkedAlumni !== null && in_array($newStatus, ['active', 'suspended'], true)) {
                (new Alumni())->updateRecordStatus((int) $linkedAlumni['alumni_id'], $newStatus);
            }

            (new Notification())->notifyUser(
                $targetId,
                'Account Status Changed',
                "Your account status is now '{$newStatus}'.",
                $newStatus === 'active' ? 'success' : 'warning',
                '/portal/dashboard',
                (int) $admin['user_id']
            );

            $act = $newStatus === 'active'
                ? ($target['status'] === 'pending' ? 'STAFF_APPROVE' : 'ACCOUNT_ACTIVATE')
                : 'ACCOUNT_SUSPEND';
            $this->logActivity($act, 'Users', "Set user #{$targetId} ({$target['username']}) status from {$target['status']} to {$newStatus}.");
            $userModel->commit();
        } catch (\Throwable $e) {
            $userModel->rollBack();
            set_flash('error', 'Failed to update account status.');
            $this->redirect('/admin/users');
        }

        set_flash('success', "Account '{$target['username']}' marked as {$newStatus}.");
        $this->redirect('/admin/users');
    }

    /**
     * Initiates a secure, time-limited single-use password reset token for a user.
     */
    public function initiatePasswordReset(string $id): void
    {
        $this->verifyCsrf();
        $targetId = (int) $id;
        $admin = current_user();
        $userModel = new User();

        $target = $userModel->findByIdSafe($targetId);
        if ($target === null) {
            set_flash('error', 'User account not found.');
            $this->redirect('/admin/users');
        }

        $expiry = (int) app_config('security.reset_expiry_minutes', 60);
        $plainToken = $userModel->createPasswordResetToken($targetId, $expiry, (int) $admin['user_id']);
        $resetUrl = url('/reset-password?token=' . urlencode($plainToken));

        $_SESSION['_admin_reset_link'] = [
            'username' => $target['username'],
            'email'    => $target['email'],
            'url'      => $resetUrl,
            'expires'  => $expiry . ' minutes',
        ];

        (new Notification())->notifyUser(
            $targetId,
            'Administrator Initiated Password Reset',
            'An administrator generated a secure time-limited password recovery link for your account.',
            'warning',
            null,
            (int) $admin['user_id']
        );

        $this->logActivity('ADMIN_INITIATE_RESET', 'Users', "Initiated secure password reset token for user #{$targetId} ({$target['username']}).");
        set_flash('success', "Generated a secure, single-use {$expiry}-minute password reset link for {$target['full_name']}.");
        $this->redirect('/admin/users/' . $targetId);
    }
}
