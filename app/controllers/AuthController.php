<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Alumni;
use App\Models\LoginHistory;
use App\Models\Notification;
use App\Models\Staff;
use App\Models\User;
use Validator;

/**
 * AuthController
 * Handles Login, Alumni Signup, Staff Signup, Logout, Forgot/Reset Password, and Initial Admin Setup.
 */
class AuthController extends Controller
{
    public function showLogin(): void
    {
        $userModel = new User();
        $needsInitialAdmin = ($userModel->countAllAdmins() === 0);

        $this->view('auth/login', [
            'pageTitle'         => 'Sign In',
            'needsInitialAdmin' => $needsInitialAdmin,
            'errors'            => validation_errors(),
        ], 'public');
        clear_old_input();
    }

    public function login(): void
    {
        $this->verifyCsrf();

        $identifier = trim((string) ($_POST['identifier'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        $ip = client_ip();
        $ua = client_user_agent();

        $validator = Validator::make($_POST)
            ->required('identifier', 'Username or Email')
            ->required('password', 'Password');

        if ($validator->fails()) {
            set_validation_errors($validator->errors());
            set_old_input(['identifier' => $identifier]);
            $this->redirect('/login');
        }

        $loginHistory = new LoginHistory();
        $maxAttempts = (int) app_config('security.login_max_attempts', 5);
        $lockoutMinutes = (int) app_config('security.login_lockout_minutes', 15);

        $recentFailures = $loginHistory->countRecentFailedAttempts($ip, $identifier, $lockoutMinutes);
        if ($recentFailures >= $maxAttempts) {
            $this->logActivity('LOGIN_RATE_LIMITED', 'Auth', "Rate limit triggered for identifier '{$identifier}'.");
            set_flash('error', "Too many failed login attempts. Please wait {$lockoutMinutes} minutes before trying again.");
            set_old_input(['identifier' => $identifier]);
            $this->redirect('/login');
        }

        $userModel = new User();
        $user = $userModel->findForAuth($identifier);

        if ($user === null || !password_verify($password, (string) $user['password_hash'])) {
            $reason = $user === null ? 'Account not found' : 'Invalid password';
            $loginHistory->record($user ? (int) $user['user_id'] : null, $identifier, 'failed', $reason, $ip, $ua);
            $this->logActivity(
                'LOGIN_FAILED',
                'Auth',
                "Failed sign-in attempt for '{$identifier}' ({$reason}).",
                $user ? (int) $user['user_id'] : null
            );

            set_flash('error', 'Invalid username/email or password.');
            set_old_input(['identifier' => $identifier]);
            $this->redirect('/login');
        }

        // Verify account status
        if ($user['status'] === 'pending') {
            $loginHistory->record((int) $user['user_id'], $identifier, 'failed', 'Account pending administrator approval', $ip, $ua);
            $this->logActivity('LOGIN_BLOCKED_PENDING', 'Auth', "Pending account '{$user['username']}' attempted to sign in.", (int) $user['user_id']);
            set_flash('warning', 'Your account registration is currently pending administrator review and approval.');
            $this->redirect('/login');
        }

        if ($user['status'] === 'suspended') {
            $loginHistory->record((int) $user['user_id'], $identifier, 'failed', 'Account suspended', $ip, $ua);
            $this->logActivity('LOGIN_BLOCKED_SUSPENDED', 'Auth', "Suspended account '{$user['username']}' attempted to sign in.", (int) $user['user_id']);
            set_flash('error', 'Your account has been suspended. Please contact the school administration office.');
            $this->redirect('/login');
        }

        if ($user['status'] === 'rejected') {
            $loginHistory->record((int) $user['user_id'], $identifier, 'failed', 'Account registration rejected', $ip, $ua);
            set_flash('error', 'Your registration request was declined by the administrator.');
            $this->redirect('/login');
        }

        // Successful authentication
        login_user_session($user);
        $userModel->touchLastLogin((int) $user['user_id']);
        $loginHistory->record((int) $user['user_id'], $identifier, 'success', null, $ip, $ua);
        $this->logActivity('USER_LOGIN', 'Auth', "{$user['full_name']} ({$user['role']}) signed in successfully.", (int) $user['user_id']);

        clear_old_input();
        set_flash('success', 'Welcome back, ' . $user['full_name'] . '!');
        $this->redirect(home_dashboard_for_user($user));
    }

    public function showRegisterChoice(): void
    {
        $this->view('auth/register_choice', [
            'pageTitle' => 'Choose Registration Type',
        ], 'public');
    }

    public function showRegisterAlumni(): void
    {
        if (system_settings('allow_alumni_registration', '1') !== '1') {
            set_flash('warning', 'Public alumni registration is currently closed by the administrator.');
            $this->redirect('/login');
        }

        $this->view('auth/register_alumni', [
            'pageTitle' => 'Register as an Alumni',
            'errors'    => validation_errors(),
        ], 'public');
        clear_old_input();
    }

    public function registerAlumni(): void
    {
        $this->verifyCsrf();

        if (system_settings('allow_alumni_registration', '1') !== '1') {
            set_flash('error', 'Public alumni registration is currently disabled.');
            $this->redirect('/login');
        }

        $data = [
            'full_name'             => trim((string) ($_POST['full_name'] ?? '')),
            'username'              => trim((string) ($_POST['username'] ?? '')),
            'email'                 => strtolower(trim((string) ($_POST['email'] ?? ''))),
            'phone'                 => trim((string) ($_POST['phone'] ?? '')),
            'graduation_year'       => trim((string) ($_POST['graduation_year'] ?? '')),
            'course'                => trim((string) ($_POST['course'] ?? '')),
            'password'              => (string) ($_POST['password'] ?? ''),
            'password_confirmation' => (string) ($_POST['password_confirmation'] ?? ''),
        ];

        $validator = Validator::make($data)
            ->required('full_name', 'Full name')->minLength('full_name', 3, 'Full name')->maxLength('full_name', 150, 'Full name')
            ->required('username', 'Username')->username('username', 'Username')
            ->required('email', 'Email address')->email('email')
            ->required('phone', 'Phone number')->phone('phone')
            ->required('graduation_year', 'Graduation year')->year('graduation_year')
            ->required('course', 'Course / Program')->minLength('course', 2, 'Course / Program')->maxLength('course', 150, 'Course / Program')
            ->required('password', 'Password')->passwordStrength('password')
            ->required('password_confirmation', 'Confirm password')
            ->matches('password', 'password_confirmation', 'Password confirmation does not match.');

        $userModel = new User();
        $alumniModel = new Alumni();

        if ($data['username'] !== '' && $userModel->usernameExists($data['username'])) {
            $validator->addError('username', 'This username is already taken.');
        }
        if ($data['email'] !== '' && $userModel->emailExists($data['email'])) {
            $validator->addError('email', 'An account with this email address already exists.');
        }

        // Check if an existing alumni record with this email is already linked to another user
        $existingAlumniRecord = $data['email'] !== '' ? $alumniModel->findByEmail($data['email']) : null;
        if ($existingAlumniRecord !== null && $existingAlumniRecord['user_id'] !== null) {
            $validator->addError('email', 'This alumni email is already linked to an active registered account.');
        }

        if ($validator->fails()) {
            set_validation_errors($validator->errors());
            set_old_input($data);
            $this->redirect('/register/alumni');
        }

        // Public users can NEVER grant themselves admin/staff privileges here; role is strictly 'alumni'
        $autoApprove = system_settings('alumni_auto_approve', '1') === '1';
        $initialStatus = $autoApprove ? 'active' : 'pending';

        $userModel->beginTransaction();
        try {
            $userId = $userModel->create([
                'full_name' => $data['full_name'],
                'username'  => $data['username'],
                'email'     => $data['email'],
                'phone'     => $data['phone'],
                'password'  => $data['password'],
                'role'      => 'alumni',
                'status'    => $initialStatus,
            ]);

            // Avoid duplicate alumni records: if an admin-created unlinked record matches email, link & update it!
            if ($existingAlumniRecord !== null && $existingAlumniRecord['user_id'] === null) {
                $alumniModel->update((int) $existingAlumniRecord['alumni_id'], [
                    'user_id'              => $userId,
                    'full_name'            => $data['full_name'],
                    'graduation_year'      => (int) $data['graduation_year'],
                    'course'               => $data['course'],
                    'phone'                => $data['phone'],
                    'email'                => $data['email'],
                    'bio'                  => $existingAlumniRecord['bio'],
                    'current_organization' => $existingAlumniRecord['current_organization'],
                    'job_title'            => $existingAlumniRecord['job_title'],
                    'is_public'            => $existingAlumniRecord['is_public'],
                    'record_status'        => 'active',
                ]);
                $linkedNote = " (automatically linked to existing alumni record #{$existingAlumniRecord['alumni_id']})";
            } else {
                $alumniModel->create([
                    'user_id'         => $userId,
                    'full_name'       => $data['full_name'],
                    'graduation_year' => (int) $data['graduation_year'],
                    'course'          => $data['course'],
                    'phone'           => $data['phone'],
                    'email'           => $data['email'],
                    'is_public'       => 1,
                    'record_status'   => 'active',
                ]);
                $linkedNote = '';
            }

            $notifModel = new Notification();
            $notifModel->notifyUser(
                $userId,
                'Welcome to the Alumni Portal',
                'Your alumni profile has been registered. You can update your career details, browse school events, and view your contribution records.',
                'success',
                '/portal/profile'
            );

            if (!$autoApprove) {
                $notifModel->notifyAdmins(
                    'New Alumni Registration Pending Verification',
                    "{$data['full_name']} (Class of {$data['graduation_year']}) registered and awaits verification.",
                    'info',
                    '/admin/users?status=pending'
                );
            }

            $this->logActivity(
                'ACCOUNT_REGISTER',
                'Auth',
                "Alumni registration completed for {$data['full_name']} ({$data['username']}, Class of {$data['graduation_year']}){$linkedNote}.",
                $userId
            );

            $userModel->commit();
        } catch (\Throwable $e) {
            $userModel->rollBack();
            log_system_error('Alumni Registration Error: ' . $e->getMessage());
            set_flash('error', 'An unexpected error occurred while creating your account. Please try again.');
            set_old_input($data);
            $this->redirect('/register/alumni');
        }

        clear_old_input();

        if ($autoApprove) {
            $createdUser = $userModel->findByIdSafe($userId);
            if ($createdUser !== null) {
                login_user_session($createdUser);
                $userModel->touchLastLogin($userId);
                (new LoginHistory())->record($userId, $data['username'], 'success', null, client_ip(), client_user_agent());
            }
            set_flash('success', 'Registration successful! Welcome to the Online School Alumni Portal.');
            $this->redirect('/portal/dashboard');
        }

        set_flash('success', 'Registration submitted! Your alumni account will be activated once verified by the school administrator.');
        $this->redirect('/login');
    }

    public function showRegisterStaff(): void
    {
        if (system_settings('allow_staff_registration', '1') !== '1') {
            set_flash('warning', 'Public staff registration is currently closed by the administrator.');
            $this->redirect('/login');
        }

        $this->view('auth/register_staff', [
            'pageTitle' => 'Register as Staff',
            'errors'    => validation_errors(),
        ], 'public');
        clear_old_input();
    }

    public function registerStaff(): void
    {
        $this->verifyCsrf();

        if (system_settings('allow_staff_registration', '1') !== '1') {
            set_flash('error', 'Public staff registration is currently disabled.');
            $this->redirect('/login');
        }

        $data = [
            'full_name'             => trim((string) ($_POST['full_name'] ?? '')),
            'username'              => trim((string) ($_POST['username'] ?? '')),
            'email'                 => strtolower(trim((string) ($_POST['email'] ?? ''))),
            'phone'                 => trim((string) ($_POST['phone'] ?? '')),
            'department'            => trim((string) ($_POST['department'] ?? '')),
            'position'              => trim((string) ($_POST['position'] ?? '')),
            'password'              => (string) ($_POST['password'] ?? ''),
            'password_confirmation' => (string) ($_POST['password_confirmation'] ?? ''),
        ];

        $validator = Validator::make($data)
            ->required('full_name', 'Full name')->minLength('full_name', 3, 'Full name')->maxLength('full_name', 150, 'Full name')
            ->required('username', 'Username')->username('username', 'Username')
            ->required('email', 'Email address')->email('email')
            ->required('phone', 'Phone number')->phone('phone')
            ->required('department', 'Department')->minLength('department', 2, 'Department')->maxLength('department', 120, 'Department')
            ->required('position', 'Position')->minLength('position', 2, 'Position')->maxLength('position', 120, 'Position')
            ->required('password', 'Password')->passwordStrength('password')
            ->required('password_confirmation', 'Confirm password')
            ->matches('password', 'password_confirmation', 'Password confirmation does not match.');

        $userModel = new User();
        $staffModel = new Staff();

        if ($data['username'] !== '' && $userModel->usernameExists($data['username'])) {
            $validator->addError('username', 'This username is already taken.');
        }
        if ($data['email'] !== '' && ($userModel->emailExists($data['email']) || $staffModel->emailExists($data['email']))) {
            $validator->addError('email', 'An account or staff record with this email address already exists.');
        }

        if ($validator->fails()) {
            set_validation_errors($validator->errors());
            set_old_input($data);
            $this->redirect('/register/staff');
        }

        // Staff registration strictly creates a PENDING account requiring administrator approval
        $userModel->beginTransaction();
        try {
            $userId = $userModel->create([
                'full_name' => $data['full_name'],
                'username'  => $data['username'],
                'email'     => $data['email'],
                'phone'     => $data['phone'],
                'password'  => $data['password'],
                'role'      => 'staff',
                'status'    => 'pending',
            ]);

            $staffModel->create([
                'user_id'    => $userId,
                'full_name'  => $data['full_name'],
                'department' => $data['department'],
                'position'   => $data['position'],
                'phone'      => $data['phone'],
                'email'      => $data['email'],
                'status'     => 'pending',
            ]);

            $notifModel = new Notification();
            $notifModel->notifyAdmins(
                'Pending Staff Registration Requires Approval',
                "{$data['full_name']} ({$data['position']} — {$data['department']}) submitted a staff registration request.",
                'warning',
                '/admin/staff?status=pending'
            );

            $this->logActivity(
                'ACCOUNT_REGISTER',
                'Auth',
                "Staff registration submitted (pending approval): {$data['full_name']} ({$data['department']} - {$data['position']}).",
                $userId
            );

            $userModel->commit();
        } catch (\Throwable $e) {
            $userModel->rollBack();
            log_system_error('Staff Registration Error: ' . $e->getMessage());
            set_flash('error', 'Unable to complete staff registration. Please try again.');
            set_old_input($data);
            $this->redirect('/register/staff');
        }

        clear_old_input();
        set_flash('success', 'Staff registration submitted! Your account is pending administrator verification and approval before you can sign in.');
        $this->redirect('/login');
    }

    public function logout(): void
    {
        $this->verifyCsrf();
        $user = current_user();
        if ($user !== null) {
            $this->logActivity('USER_LOGOUT', 'Auth', "{$user['full_name']} signed out.", (int) $user['user_id']);
        }
        logout_user_session();
        init_secure_session();
        set_flash('success', 'You have been securely signed out.');
        $this->redirect('/login');
    }

    public function showForgotPassword(): void
    {
        $resetLinkPreview = $_SESSION['_dev_reset_link'] ?? null;
        unset($_SESSION['_dev_reset_link']);

        $this->view('auth/forgot_password', [
            'pageTitle'        => 'Forgot Password',
            'errors'           => validation_errors(),
            'resetLinkPreview' => $resetLinkPreview,
        ], 'public');
        clear_old_input();
    }

    public function sendResetLink(): void
    {
        $this->verifyCsrf();
        $email = strtolower(trim((string) ($_POST['email'] ?? '')));

        $validator = Validator::make(['email' => $email])
            ->required('email', 'Email address')
            ->email('email');

        if ($validator->fails()) {
            set_validation_errors($validator->errors());
            set_old_input(['email' => $email]);
            $this->redirect('/forgot-password');
        }

        $userModel = new User();
        $user = $userModel->findSafeByEmail($email);

        if ($user !== null && $user['status'] === 'active') {
            $expiry = (int) app_config('security.reset_expiry_minutes', 60);
            $plainToken = $userModel->createPasswordResetToken((int) $user['user_id'], $expiry);
            $this->logActivity('PASSWORD_RESET_REQUEST', 'Auth', "Password reset token requested for {$user['email']}.", (int) $user['user_id']);

            // In local XAMPP/offline academic deployments without an SMTP relay, surface the one-time reset URL cleanly
            $_SESSION['_dev_reset_link'] = url('/reset-password?token=' . urlencode($plainToken));
        }

        set_flash('success', 'If an active account matches that email address, a time-limited password reset link has been generated.');
        $this->redirect('/forgot-password');
    }

    public function showResetPassword(): void
    {
        $token = trim((string) ($_GET['token'] ?? ''));
        $userModel = new User();
        $resetRow = $token !== '' ? $userModel->findValidResetToken($token) : null;

        if ($resetRow === null) {
            set_flash('error', 'This password reset link is invalid, already used, or expired. Please request a new reset token.');
            $this->redirect('/forgot-password');
        }

        $this->view('auth/reset_password', [
            'pageTitle' => 'Reset Password',
            'token'     => $token,
            'resetUser' => $resetRow,
            'errors'    => validation_errors(),
        ], 'public');
    }

    public function resetPassword(): void
    {
        $this->verifyCsrf();

        $token = trim((string) ($_POST['token'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        $confirm = (string) ($_POST['password_confirmation'] ?? '');

        $userModel = new User();
        $resetRow = $token !== '' ? $userModel->findValidResetToken($token) : null;

        if ($resetRow === null) {
            set_flash('error', 'This password reset link is invalid or has expired.');
            $this->redirect('/forgot-password');
        }

        $validator = Validator::make($_POST)
            ->required('password', 'New password')->passwordStrength('password', 'New password')
            ->required('password_confirmation', 'Confirm password')
            ->matches('password', 'password_confirmation', 'Passwords do not match.');

        if ($validator->fails()) {
            set_validation_errors($validator->errors());
            $this->redirect('/reset-password?token=' . urlencode($token));
        }

        $userModel->beginTransaction();
        try {
            $userModel->updatePassword((int) $resetRow['user_id'], $password);
            $userModel->markResetTokenUsed((int) $resetRow['reset_id']);

            (new Notification())->notifyUser(
                (int) $resetRow['user_id'],
                'Account Password Reset Completed',
                'Your password was successfully reset using a secure recovery token.',
                'info',
                '/portal/profile'
            );

            $this->logActivity(
                'PASSWORD_RESET_COMPLETE',
                'Auth',
                "Password reset completed via secure token for {$resetRow['username']}.",
                (int) $resetRow['user_id']
            );
            $userModel->commit();
        } catch (\Throwable $e) {
            $userModel->rollBack();
            log_system_error('Password Reset Error: ' . $e->getMessage());
            set_flash('error', 'Could not update password. Please try again.');
            $this->redirect('/reset-password?token=' . urlencode($token));
        }

        set_flash('success', 'Your password has been reset! You may now sign in with your new password.');
        $this->redirect('/login');
    }

    /**
     * Secure Initial Administrator Setup Process
     * Accessible ONLY when zero administrator accounts exist in the database.
     */
    public function showInitialSetup(): void
    {
        $userModel = new User();
        if ($userModel->countAllAdmins() > 0) {
            set_flash('info', 'System administrator setup has already been completed.');
            $this->redirect('/login');
        }

        $this->view('auth/setup_admin', [
            'pageTitle' => 'Initial Administrator Setup',
            'errors'    => validation_errors(),
        ], 'public');
        clear_old_input();
    }

    public function completeInitialSetup(): void
    {
        $this->verifyCsrf();
        $userModel = new User();

        if ($userModel->countAllAdmins() > 0) {
            set_flash('error', 'Initial administrator setup is locked because an administrator account already exists.');
            $this->redirect('/login');
        }

        $expectedKey = (string) app_config('security.initial_setup_key', 'OSAMS-SETUP-2026');
        $submittedKey = trim((string) ($_POST['setup_key'] ?? ''));

        $data = [
            'full_name'             => trim((string) ($_POST['full_name'] ?? '')),
            'username'              => trim((string) ($_POST['username'] ?? '')),
            'email'                 => strtolower(trim((string) ($_POST['email'] ?? ''))),
            'phone'                 => trim((string) ($_POST['phone'] ?? '')),
            'password'              => (string) ($_POST['password'] ?? ''),
            'password_confirmation' => (string) ($_POST['password_confirmation'] ?? ''),
        ];

        $validator = Validator::make($data)
            ->required('full_name', 'Administrator full name')->minLength('full_name', 3, 'Administrator full name')
            ->required('username', 'Username')->username('username')
            ->required('email', 'Email address')->email('email')
            ->required('password', 'Password')->passwordStrength('password')
            ->matches('password', 'password_confirmation', 'Passwords do not match.');

        if (!hash_equals($expectedKey, $submittedKey)) {
            $validator->addError('setup_key', 'Invalid INITIAL_SETUP_KEY. Check your .env configuration.');
        }
        if ($data['username'] !== '' && $userModel->usernameExists($data['username'])) {
            $validator->addError('username', 'Username already exists.');
        }
        if ($data['email'] !== '' && $userModel->emailExists($data['email'])) {
            $validator->addError('email', 'Email already exists.');
        }

        if ($validator->fails()) {
            set_validation_errors($validator->errors());
            set_old_input($data);
            $this->redirect('/setup-admin');
        }

        $adminId = $userModel->create([
            'full_name' => $data['full_name'],
            'username'  => $data['username'],
            'email'     => $data['email'],
            'phone'     => $data['phone'],
            'password'  => $data['password'],
            'role'      => 'admin',
            'status'    => 'active',
        ]);

        $this->logActivity('ADMIN_INITIAL_SETUP', 'Settings', "Initial Administrator account created: {$data['full_name']} ({$data['username']}).", $adminId);
        set_flash('success', 'Initial Administrator account configured! You may now sign in.');
        $this->redirect('/login');
    }
}
