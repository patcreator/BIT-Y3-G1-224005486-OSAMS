<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Notification;
use App\Models\Staff;
use App\Models\User;
use App\Models\UserPermission;
use Validator;

/**
 * StaffController
 * Module 3: Staff Management & Configurable Staff Permissions (Administrator Portal).
 */
class StaffController extends Controller
{
    public function index(): void
    {
        $staffModel = new Staff();
        $filters = [
            'q'          => trim((string) ($_GET['q'] ?? '')),
            'department' => trim((string) ($_GET['department'] ?? '')),
            'status'     => trim((string) ($_GET['status'] ?? '')),
        ];
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $result = $staffModel->paginate($filters, $page, 10);

        $this->view('staff/manage_index', [
            'pageTitle'           => 'Staff Management',
            'breadcrumbs'         => [['label' => 'Staff Management']],
            'staffList'           => $result['items'],
            'meta'                => $result['meta'],
            'filters'             => $filters,
            'departments'         => $staffModel->getDistinctDepartments(),
            'availablePerms'      => (array) app_config('staff_permissions', []),
            'errors'              => validation_errors(),
        ], 'admin');
        clear_old_input();
    }

    public function show(string $id): void
    {
        $staffModel = new Staff();
        $staff = $staffModel->findDetailed((int) $id);
        if ($staff === null) {
            set_flash('error', 'Staff record not found.');
            $this->redirect('/admin/staff');
        }

        $assignedPerms = !empty($staff['user_id'])
            ? (new UserPermission())->getUserPermissionKeys((int) $staff['user_id'])
            : [];

        $this->view('staff/manage_show', [
            'pageTitle'      => 'Staff Profile - ' . $staff['full_name'],
            'breadcrumbs'    => [
                ['label' => 'Staff Management', 'url' => '/admin/staff'],
                ['label' => $staff['full_name']],
            ],
            'staff'          => $staff,
            'assignedPerms'  => $assignedPerms,
            'availablePerms' => (array) app_config('staff_permissions', []),
            'errors'         => validation_errors(),
        ], 'admin');
    }

    public function store(): void
    {
        $this->verifyCsrf();

        $data = [
            'full_name'  => trim((string) ($_POST['full_name'] ?? '')),
            'username'   => trim((string) ($_POST['username'] ?? '')),
            'email'      => strtolower(trim((string) ($_POST['email'] ?? ''))),
            'phone'      => trim((string) ($_POST['phone'] ?? '')),
            'department' => trim((string) ($_POST['department'] ?? '')),
            'position'   => trim((string) ($_POST['position'] ?? '')),
            'password'   => (string) ($_POST['password'] ?? ''),
            'status'     => in_array($_POST['status'] ?? 'active', ['active', 'pending', 'suspended'], true) ? $_POST['status'] : 'active',
        ];
        $permissions = isset($_POST['permissions']) && is_array($_POST['permissions']) ? $_POST['permissions'] : [];

        $validator = Validator::make($data)
            ->required('full_name', 'Full name')->minLength('full_name', 3, 'Full name')
            ->required('username', 'Username')->username('username')
            ->required('email', 'Email address')->email('email')
            ->required('department', 'Department')
            ->required('position', 'Position')
            ->required('password', 'Initial password')->passwordStrength('password', 'Initial password')
            ->phone('phone');

        $userModel = new User();
        $staffModel = new Staff();

        if ($data['username'] !== '' && $userModel->usernameExists($data['username'])) {
            $validator->addError('username', 'Username is already taken.');
        }
        if ($data['email'] !== '' && ($userModel->emailExists($data['email']) || $staffModel->emailExists($data['email']))) {
            $validator->addError('email', 'Email address is already registered.');
        }

        if ($validator->fails()) {
            set_validation_errors($validator->errors());
            set_old_input($data);
            set_flash('error', $validator->firstError());
            $this->redirect('/admin/staff');
        }

        $adminId = (int) current_user()['user_id'];

        $userModel->beginTransaction();
        try {
            $userId = $userModel->create([
                'full_name' => $data['full_name'],
                'username'  => $data['username'],
                'email'     => $data['email'],
                'phone'     => $data['phone'],
                'password'  => $data['password'],
                'role'      => 'staff',
                'status'    => $data['status'],
            ]);

            $staffId = $staffModel->create([
                'user_id'    => $userId,
                'full_name'  => $data['full_name'],
                'department' => $data['department'],
                'position'   => $data['position'],
                'phone'      => $data['phone'],
                'email'      => $data['email'],
                'status'     => $data['status'],
            ]);

            (new UserPermission())->syncPermissions($userId, $permissions, $adminId);

            (new Notification())->notifyUser(
                $userId,
                'Staff Account Created',
                "An administrator created your staff account ({$data['position']} - {$data['department']}).",
                'success',
                '/portal/dashboard',
                $adminId
            );

            $this->logActivity('STAFF_CREATE', 'Staff', "Created staff record #{$staffId} & user #{$userId}: {$data['full_name']} ({$data['department']}).");
            $userModel->commit();
        } catch (\Throwable $e) {
            $userModel->rollBack();
            log_system_error('Staff Store Error: ' . $e->getMessage());
            set_flash('error', 'Failed to create staff record.');
            $this->redirect('/admin/staff');
        }

        set_flash('success', "Staff member {$data['full_name']} added successfully.");
        $this->redirect('/admin/staff');
    }

    public function update(string $id): void
    {
        $this->verifyCsrf();
        $staffId = (int) $id;

        $staffModel = new Staff();
        $userModel = new User();
        $staff = $staffModel->findDetailed($staffId);

        if ($staff === null) {
            set_flash('error', 'Staff record not found.');
            $this->redirect('/admin/staff');
        }

        $data = [
            'full_name'  => trim((string) ($_POST['full_name'] ?? '')),
            'department' => trim((string) ($_POST['department'] ?? '')),
            'position'   => trim((string) ($_POST['position'] ?? '')),
            'email'      => strtolower(trim((string) ($_POST['email'] ?? ''))),
            'phone'      => trim((string) ($_POST['phone'] ?? '')),
            'status'     => in_array($_POST['status'] ?? 'active', ['pending', 'active', 'suspended', 'rejected'], true) ? $_POST['status'] : 'active',
        ];
        $permissions = isset($_POST['permissions']) && is_array($_POST['permissions']) ? $_POST['permissions'] : [];

        $validator = Validator::make($data)
            ->required('full_name', 'Full name')->minLength('full_name', 3, 'Full name')
            ->required('department', 'Department')
            ->required('position', 'Position')
            ->required('email', 'Email address')->email('email')
            ->phone('phone');

        if ($data['email'] !== '' && $staffModel->emailExists($data['email'], $staffId)) {
            $validator->addError('email', 'Email is already assigned to another staff member.');
        }
        if (!empty($staff['user_id']) && $userModel->emailExists($data['email'], (int) $staff['user_id'])) {
            $validator->addError('email', 'Email is already used by another user account.');
        }

        if ($validator->fails()) {
            set_validation_errors($validator->errors());
            set_flash('error', $validator->firstError());
            $this->redirect('/admin/staff/' . $staffId);
        }

        $adminId = (int) current_user()['user_id'];
        $staffModel->beginTransaction();
        try {
            $staffModel->update($staffId, $data);

            if (!empty($staff['user_id'])) {
                $uid = (int) $staff['user_id'];
                $userRecord = $userModel->findByIdSafe($uid);
                if ($userRecord !== null) {
                    $userModel->updateAccount($uid, [
                        'full_name' => $data['full_name'],
                        'username'  => $userRecord['username'],
                        'email'     => $data['email'],
                        'phone'     => $data['phone'],
                        'role'      => $userRecord['role'],
                        'status'    => $data['status'],
                    ]);
                }
                (new UserPermission())->syncPermissions($uid, $permissions, $adminId);

                (new Notification())->notifyUser(
                    $uid,
                    'Staff Profile & Permissions Updated',
                    "Your staff assignment ({$data['position']} - {$data['department']}) and portal permissions were updated by the Administrator.",
                    'info',
                    '/portal/dashboard',
                    $adminId
                );
            }

            $this->logActivity(
                'STAFF_UPDATE',
                'Staff',
                "Updated staff #{$staffId} ({$data['full_name']}), status={$data['status']}, permissions=[" . implode(',', $permissions) . "]."
            );
            $staffModel->commit();
        } catch (\Throwable $e) {
            $staffModel->rollBack();
            log_system_error('Staff Update Error: ' . $e->getMessage());
            set_flash('error', 'Failed to update staff member.');
            $this->redirect('/admin/staff/' . $staffId);
        }

        set_flash('success', "Staff record & permissions for {$data['full_name']} updated.");
        $this->redirect('/admin/staff/' . $staffId);
    }

    public function approve(string $id): void
    {
        $this->verifyCsrf();
        $staffId = (int) $id;
        $staffModel = new Staff();
        $userModel = new User();

        $staff = $staffModel->findDetailed($staffId);
        if ($staff === null) {
            set_flash('error', 'Staff record not found.');
            $this->redirect('/admin/staff');
        }

        $adminId = (int) current_user()['user_id'];
        $staffModel->beginTransaction();
        try {
            $staffModel->updateStatus($staffId, 'active');
            if (!empty($staff['user_id'])) {
                $userModel->updateStatus((int) $staff['user_id'], 'active');
                (new Notification())->notifyUser(
                    (int) $staff['user_id'],
                    'Staff Registration Approved',
                    'Congratulations! Your staff registration has been approved by the Administrator. You can now access the portal.',
                    'success',
                    '/portal/dashboard',
                    $adminId
                );
            }
            $this->logActivity('STAFF_APPROVE', 'Staff', "Approved staff registration for {$staff['full_name']} (staff_id #{$staffId}).");
            $staffModel->commit();
        } catch (\Throwable $e) {
            $staffModel->rollBack();
            log_system_error('Staff Approve Error: ' . $e->getMessage());
            set_flash('error', 'Unable to approve staff member.');
            $this->redirect('/admin/staff');
        }

        set_flash('success', "Approved staff account for {$staff['full_name']}. You may also configure their module permissions.");
        $this->redirect('/admin/staff/' . $staffId);
    }

    public function reject(string $id): void
    {
        $this->verifyCsrf();
        $staffId = (int) $id;
        $staffModel = new Staff();
        $userModel = new User();

        $staff = $staffModel->findDetailed($staffId);
        if ($staff === null) {
            set_flash('error', 'Staff record not found.');
            $this->redirect('/admin/staff');
        }

        $adminId = (int) current_user()['user_id'];
        $staffModel->beginTransaction();
        try {
            $staffModel->updateStatus($staffId, 'rejected');
            if (!empty($staff['user_id'])) {
                $userModel->updateStatus((int) $staff['user_id'], 'rejected');
                (new Notification())->notifyUser(
                    (int) $staff['user_id'],
                    'Staff Registration Declined',
                    'Your staff registration request could not be verified and was declined by the Administrator.',
                    'danger',
                    null,
                    $adminId
                );
            }
            $this->logActivity('STAFF_REJECT', 'Staff', "Rejected pending staff registration for {$staff['full_name']} (staff_id #{$staffId}).");
            $staffModel->commit();
        } catch (\Throwable $e) {
            $staffModel->rollBack();
            set_flash('error', 'Unable to reject staff registration.');
            $this->redirect('/admin/staff');
        }

        set_flash('info', "Declined staff registration for {$staff['full_name']}.");
        $this->redirect('/admin/staff');
    }

    public function toggleStatus(string $id): void
    {
        $this->verifyCsrf();
        $staffId = (int) $id;
        $staffModel = new Staff();
        $userModel = new User();

        $staff = $staffModel->findDetailed($staffId);
        if ($staff === null) {
            set_flash('error', 'Staff record not found.');
            $this->redirect('/admin/staff');
        }

        $newStatus = $staff['status'] === 'active' ? 'suspended' : 'active';
        $adminId = (int) current_user()['user_id'];

        $staffModel->beginTransaction();
        try {
            $staffModel->updateStatus($staffId, $newStatus);
            if (!empty($staff['user_id'])) {
                $userModel->updateStatus((int) $staff['user_id'], $newStatus);
                (new Notification())->notifyUser(
                    (int) $staff['user_id'],
                    'Account Status Changed',
                    "Your staff account status was changed to '{$newStatus}'.",
                    $newStatus === 'active' ? 'success' : 'warning',
                    '/portal/dashboard',
                    $adminId
                );
            }
            $act = $newStatus === 'active' ? 'ACCOUNT_ACTIVATE' : 'ACCOUNT_SUSPEND';
            $this->logActivity($act, 'Staff', "Set staff #{$staffId} ({$staff['full_name']}) status to {$newStatus}.");
            $staffModel->commit();
        } catch (\Throwable $e) {
            $staffModel->rollBack();
            set_flash('error', 'Could not update staff status.');
            $this->redirect('/admin/staff');
        }

        set_flash('success', "Staff status for {$staff['full_name']} set to {$newStatus}.");
        $this->redirect('/admin/staff');
    }

    public function delete(string $id): void
    {
        $this->verifyCsrf();
        $staffId = (int) $id;
        $staffModel = new Staff();
        $userModel = new User();

        $staff = $staffModel->findDetailed($staffId);
        if ($staff === null) {
            set_flash('error', 'Staff record not found.');
            $this->redirect('/admin/staff');
        }

        $staffModel->beginTransaction();
        try {
            $staffModel->delete($staffId);
            // If linked user is a non-admin staff account, suspend or delete safely (audit/donation FKs use ON DELETE SET NULL)
            if (!empty($staff['user_id'])) {
                $linked = $userModel->findByIdSafe((int) $staff['user_id']);
                if ($linked !== null && $linked['role'] === 'staff') {
                    $userModel->deleteUserSafely((int) $staff['user_id']);
                }
            }
            $this->logActivity('STAFF_DELETE', 'Staff', "Deleted staff record #{$staffId} ({$staff['full_name']} - {$staff['department']}).");
            $staffModel->commit();
        } catch (\Throwable $e) {
            $staffModel->rollBack();
            log_system_error('Staff Delete Error: ' . $e->getMessage());
            set_flash('error', 'Unable to delete staff record.');
            $this->redirect('/admin/staff');
        }

        set_flash('success', "Deleted staff record for {$staff['full_name']}.");
        $this->redirect('/admin/staff');
    }
}
