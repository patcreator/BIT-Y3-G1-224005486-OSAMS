<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Alumni;
use App\Models\Staff;
use App\Models\User;
use Validator;

/**
 * ProfileController
 * Module 11: Personal Profile & Password Change (Alumni, Staff, and Administrator).
 * Strictly enforces server-side user identity (`current_user()['user_id']`) so no ID tampering is possible.
 */
class ProfileController extends Controller
{
    public function show(): void
    {
        $user = current_user();
        if ($user === null) {
            $this->redirect('/login');
        }

        $layout = $user['role'] === 'admin' ? 'admin' : 'portal';
        $alumniProfile = $user['role'] === 'alumni' ? (new Alumni())->findByUserId((int) $user['user_id']) : null;
        $staffProfile = $user['role'] === 'staff' ? (new Staff())->findByUserId((int) $user['user_id']) : null;

        $this->view('profile/index', [
            'pageTitle'     => 'My Profile',
            'breadcrumbs'   => [['label' => 'My Profile']],
            'user'          => $user,
            'alumniProfile' => $alumniProfile,
            'staffProfile'  => $staffProfile,
            'formAction'    => $user['role'] === 'admin' ? '/admin/profile' : '/portal/profile',
            'errors'        => validation_errors(),
        ], $layout);
    }

    public function update(): void
    {
        $this->verifyCsrf();
        $user = current_user();
        if ($user === null) {
            $this->redirect('/login');
        }

        $userId = (int) $user['user_id'];
        $redirectPath = $user['role'] === 'admin' ? '/admin/profile' : '/portal/profile';

        $data = [
            'full_name' => trim((string) ($_POST['full_name'] ?? '')),
            'username'  => trim((string) ($_POST['username'] ?? '')),
            'email'     => strtolower(trim((string) ($_POST['email'] ?? ''))),
            'phone'     => trim((string) ($_POST['phone'] ?? '')),
        ];

        $validator = Validator::make($data)
            ->required('full_name', 'Full name')->minLength('full_name', 3, 'Full name')
            ->required('username', 'Username')->username('username')
            ->required('email', 'Email address')->email('email')
            ->phone('phone');

        $userModel = new User();
        $alumniModel = new Alumni();
        $staffModel = new Staff();

        if ($data['username'] !== '' && $userModel->usernameExists($data['username'], $userId)) {
            $validator->addError('username', 'Username is already taken.');
        }
        if ($data['email'] !== '' && $userModel->emailExists($data['email'], $userId)) {
            $validator->addError('email', 'Email address is already used by another account.');
        }

        $alumniRecord = $user['role'] === 'alumni' ? $alumniModel->findByUserId($userId) : null;
        $staffRecord = $user['role'] === 'staff' ? $staffModel->findByUserId($userId) : null;

        if ($user['role'] === 'alumni') {
            $data['graduation_year'] = trim((string) ($_POST['graduation_year'] ?? ''));
            $data['course'] = trim((string) ($_POST['course'] ?? ''));
            $data['current_organization'] = trim((string) ($_POST['current_organization'] ?? ''));
            $data['job_title'] = trim((string) ($_POST['job_title'] ?? ''));
            $data['bio'] = trim((string) ($_POST['bio'] ?? ''));
            $data['is_public'] = isset($_POST['is_public']) ? 1 : 0;

            $validator->required('graduation_year', 'Graduation year')->year('graduation_year')
                      ->required('course', 'Course / Program');

            if ($alumniRecord !== null && $alumniModel->emailExists($data['email'], (int) $alumniRecord['alumni_id'])) {
                $validator->addError('email', 'Email address conflicts with an existing alumni record.');
            }
        } elseif ($user['role'] === 'staff' && $staffRecord !== null) {
            $data['department'] = trim((string) ($_POST['department'] ?? $staffRecord['department']));
            $data['position'] = trim((string) ($_POST['position'] ?? $staffRecord['position']));
            $validator->required('department', 'Department')->required('position', 'Position');
        }

        if ($validator->fails()) {
            set_validation_errors($validator->errors());
            set_flash('error', $validator->firstError());
            $this->redirect($redirectPath);
        }

        $userModel->beginTransaction();
        try {
            $userModel->updateProfileFields($userId, $data);

            if ($user['role'] === 'alumni') {
                if ($alumniRecord !== null) {
                    $alumniModel->updateSelfProfile((int) $alumniRecord['alumni_id'], $data);
                } else {
                    $alumniModel->create(array_merge($data, ['user_id' => $userId, 'record_status' => 'active']));
                }
            } elseif ($user['role'] === 'staff' && $staffRecord !== null) {
                $staffModel->updateSelfProfile((int) $staffRecord['staff_id'], $data);
            }

            $this->logActivity('PROFILE_UPDATE', 'Profile', "Updated personal profile details ({$data['username']}).");
            $userModel->commit();
        } catch (\Throwable $e) {
            $userModel->rollBack();
            log_system_error('Profile Update Error: ' . $e->getMessage());
            set_flash('error', 'Could not save profile changes.');
            $this->redirect($redirectPath);
        }

        current_user(true);
        set_flash('success', 'Your profile information has been updated.');
        $this->redirect($redirectPath);
    }

    public function showChangePassword(): void
    {
        $user = current_user();
        if ($user === null) {
            $this->redirect('/login');
        }

        $layout = $user['role'] === 'admin' ? 'admin' : 'portal';
        $this->view('profile/change_password', [
            'pageTitle'   => 'Change Password',
            'breadcrumbs' => [['label' => 'Change Password']],
            'formAction'  => $user['role'] === 'admin' ? '/admin/change-password' : '/portal/change-password',
            'errors'      => validation_errors(),
        ], $layout);
    }

    public function updatePassword(): void
    {
        $this->verifyCsrf();
        $user = current_user();
        if ($user === null) {
            $this->redirect('/login');
        }

        $userId = (int) $user['user_id'];
        $redirectPath = $user['role'] === 'admin' ? '/admin/change-password' : '/portal/change-password';

        $currentPassword = (string) ($_POST['current_password'] ?? '');
        $newPassword = (string) ($_POST['password'] ?? '');

        $validator = Validator::make($_POST)
            ->required('current_password', 'Current password')
            ->required('password', 'New password')->passwordStrength('password', 'New password')
            ->required('password_confirmation', 'Confirm new password')
            ->matches('password', 'password_confirmation', 'New password confirmation does not match.');

        $userModel = new User();
        if ($currentPassword !== '' && !$userModel->verifyCurrentPassword($userId, $currentPassword)) {
            $validator->addError('current_password', 'The current password you entered is incorrect.');
        }

        if ($currentPassword !== '' && $currentPassword === $newPassword) {
            $validator->addError('password', 'Please choose a new password different from your current password.');
        }

        if ($validator->fails()) {
            set_validation_errors($validator->errors());
            set_flash('error', $validator->firstError());
            $this->redirect($redirectPath);
        }

        $userModel->updatePassword($userId, $newPassword);
        session_regenerate_id(true);
        $this->logActivity('PASSWORD_CHANGE', 'Profile', 'Changed account password after verifying current password.');

        set_flash('success', 'Your account password has been securely updated.');
        $this->redirect($redirectPath);
    }
}
