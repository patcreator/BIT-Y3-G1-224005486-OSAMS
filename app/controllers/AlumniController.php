<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Alumni;
use App\Models\Donation;
use App\Models\Notification;
use App\Models\User;
use Validator;

/**
 * AlumniController
 * Module 2: Alumni Management (Admin + Staff with `manage_alumni` permission).
 */
class AlumniController extends Controller
{
    private function baseRoutePrefix(): string
    {
        return is_admin() ? '/admin/alumni' : '/portal/manage/alumni';
    }

    public function index(): void
    {
        $alumniModel = new Alumni();
        $userModel = new User();

        $filters = [
            'q'               => trim((string) ($_GET['q'] ?? '')),
            'graduation_year' => trim((string) ($_GET['graduation_year'] ?? '')),
            'course'          => trim((string) ($_GET['course'] ?? '')),
            'status'          => trim((string) ($_GET['status'] ?? '')),
        ];
        $page = max(1, (int) ($_GET['page'] ?? 1));

        $result = $alumniModel->paginate($filters, $page, 10);

        $this->view('alumni/manage_index', [
            'pageTitle'           => 'Alumni Management',
            'breadcrumbs'         => [['label' => 'Alumni Management']],
            'alumniList'          => $result['items'],
            'meta'                => $result['meta'],
            'filters'             => $filters,
            'graduationYears'     => $alumniModel->getDistinctGraduationYears(),
            'courses'             => $alumniModel->getDistinctCourses(),
            'unlinkedAlumniUsers' => $userModel->getUnlinkedAlumniUsers(),
            'routePrefix'         => $this->baseRoutePrefix(),
            'errors'              => validation_errors(),
        ], $this->resolveManagementLayout());
        clear_old_input();
    }

    public function show(string $id): void
    {
        $alumniModel = new Alumni();
        $alumni = $alumniModel->findDetailed((int) $id);

        if ($alumni === null) {
            set_flash('error', 'Alumni record not found.');
            $this->redirect($this->baseRoutePrefix());
        }

        $donations = (new Donation())->getForAlumni((int) $alumni['alumni_id']);
        $unlinkedUsers = (new User())->getUnlinkedAlumniUsers();

        $this->view('alumni/manage_show', [
            'pageTitle'     => 'Alumni Profile - ' . $alumni['full_name'],
            'breadcrumbs'   => [
                ['label' => 'Alumni Management', 'url' => $this->baseRoutePrefix()],
                ['label' => $alumni['full_name']],
            ],
            'alumni'        => $alumni,
            'donations'     => $donations,
            'unlinkedUsers' => $unlinkedUsers,
            'routePrefix'   => $this->baseRoutePrefix(),
            'errors'        => validation_errors(),
        ], $this->resolveManagementLayout());
    }

    public function store(): void
    {
        $this->verifyCsrf();
        $prefix = $this->baseRoutePrefix();

        $data = [
            'full_name'            => trim((string) ($_POST['full_name'] ?? '')),
            'graduation_year'      => trim((string) ($_POST['graduation_year'] ?? '')),
            'course'               => trim((string) ($_POST['course'] ?? '')),
            'email'                => strtolower(trim((string) ($_POST['email'] ?? ''))),
            'phone'                => trim((string) ($_POST['phone'] ?? '')),
            'current_organization' => trim((string) ($_POST['current_organization'] ?? '')),
            'job_title'            => trim((string) ($_POST['job_title'] ?? '')),
            'bio'                  => trim((string) ($_POST['bio'] ?? '')),
            'is_public'            => isset($_POST['is_public']) ? 1 : 0,
            'record_status'        => in_array($_POST['record_status'] ?? 'active', ['active', 'suspended'], true) ? $_POST['record_status'] : 'active',
            'user_id'              => !empty($_POST['user_id']) ? (int) $_POST['user_id'] : null,
        ];

        $validator = Validator::make($data)
            ->required('full_name', 'Full name')->minLength('full_name', 3, 'Full name')->maxLength('full_name', 150, 'Full name')
            ->required('graduation_year', 'Graduation year')->year('graduation_year')
            ->required('course', 'Course / Program')->minLength('course', 2, 'Course / Program')
            ->required('email', 'Email address')->email('email')
            ->phone('phone');

        $alumniModel = new Alumni();
        $userModel = new User();

        if ($data['email'] !== '' && $alumniModel->emailExists($data['email'])) {
            $validator->addError('email', 'An alumni record with this email already exists. Edit or link that record instead to prevent duplicates.');
        }

        if ($data['user_id'] !== null) {
            $targetUser = $userModel->findByIdSafe($data['user_id']);
            if ($targetUser === null || $targetUser['role'] !== 'alumni') {
                $validator->addError('user_id', 'Selected user account is invalid or not an alumni account.');
            } elseif ($alumniModel->findByUserId($data['user_id']) !== null) {
                $validator->addError('user_id', 'That user account is already linked to another alumni record.');
            }
        }

        if ($validator->fails()) {
            if ($this->isAjax()) {
                $this->json(['success' => false, 'message' => $validator->firstError(), 'errors' => $validator->errors()], 422);
            }
            set_validation_errors($validator->errors());
            set_old_input($data);
            set_flash('error', $validator->firstError());
            $this->redirect($prefix);
        }

        $newId = $alumniModel->create($data);
        $this->logActivity('ALUMNI_CREATE', 'Alumni', "Created alumni record #{$newId}: {$data['full_name']} (Class of {$data['graduation_year']}).");

        if ($this->isAjax()) {
            $this->json(['success' => true, 'message' => 'Alumni record created successfully.', 'alumni_id' => $newId]);
        }

        set_flash('success', "Alumni record for {$data['full_name']} created successfully.");
        $this->redirect($prefix);
    }

    public function update(string $id): void
    {
        $this->verifyCsrf();
        $alumniId = (int) $id;
        $prefix = $this->baseRoutePrefix();

        $alumniModel = new Alumni();
        $existing = $alumniModel->findById($alumniId);
        if ($existing === null) {
            set_flash('error', 'Alumni record not found.');
            $this->redirect($prefix);
        }

        $userId = array_key_exists('user_id', $_POST)
            ? (!empty($_POST['user_id']) ? (int) $_POST['user_id'] : null)
            : ($existing['user_id'] !== null ? (int) $existing['user_id'] : null);

        $data = [
            'user_id'              => $userId,
            'full_name'            => trim((string) ($_POST['full_name'] ?? '')),
            'graduation_year'      => trim((string) ($_POST['graduation_year'] ?? '')),
            'course'               => trim((string) ($_POST['course'] ?? '')),
            'email'                => strtolower(trim((string) ($_POST['email'] ?? ''))),
            'phone'                => trim((string) ($_POST['phone'] ?? '')),
            'current_organization' => trim((string) ($_POST['current_organization'] ?? '')),
            'job_title'            => trim((string) ($_POST['job_title'] ?? '')),
            'bio'                  => trim((string) ($_POST['bio'] ?? '')),
            'is_public'            => isset($_POST['is_public']) ? 1 : 0,
            'record_status'        => in_array($_POST['record_status'] ?? 'active', ['active', 'suspended'], true) ? $_POST['record_status'] : 'active',
        ];

        $validator = Validator::make($data)
            ->required('full_name', 'Full name')->minLength('full_name', 3, 'Full name')
            ->required('graduation_year', 'Graduation year')->year('graduation_year')
            ->required('course', 'Course / Program')
            ->required('email', 'Email address')->email('email')
            ->phone('phone');

        if ($data['email'] !== '' && $alumniModel->emailExists($data['email'], $alumniId)) {
            $validator->addError('email', 'Another alumni record already uses this email address.');
        }

        if ($userId !== null && $userId !== (int) ($existing['user_id'] ?? 0)) {
            $other = $alumniModel->findByUserId($userId);
            if ($other !== null && (int) $other['alumni_id'] !== $alumniId) {
                $validator->addError('user_id', 'Selected user account is already linked to another alumni profile.');
            }
        }

        if ($validator->fails()) {
            set_validation_errors($validator->errors());
            set_flash('error', $validator->firstError());
            $this->redirect($prefix . '/' . $alumniId);
        }

        $alumniModel->beginTransaction();
        try {
            $alumniModel->update($alumniId, $data);

            // Keep linked user profile contact info synchronized if linked
            if ($userId !== null) {
                $userModel = new User();
                $linkedUser = $userModel->findByIdSafe($userId);
                if ($linkedUser !== null && !$userModel->emailExists($data['email'], $userId)) {
                    $userModel->updateProfileFields($userId, [
                        'full_name' => $data['full_name'],
                        'username'  => $linkedUser['username'],
                        'email'     => $data['email'],
                        'phone'     => $data['phone'],
                    ]);
                }
            }

            $this->logActivity('ALUMNI_UPDATE', 'Alumni', "Updated alumni record #{$alumniId}: {$data['full_name']}.");
            $alumniModel->commit();
        } catch (\Throwable $e) {
            $alumniModel->rollBack();
            log_system_error('Alumni Update Error: ' . $e->getMessage());
            set_flash('error', 'Failed to update alumni record.');
            $this->redirect($prefix . '/' . $alumniId);
        }

        set_flash('success', "Alumni profile for {$data['full_name']} updated.");
        $this->redirect($prefix . '/' . $alumniId);
    }

    public function linkAccount(string $id): void
    {
        $this->verifyCsrf();
        $alumniId = (int) $id;
        $prefix = $this->baseRoutePrefix();

        $alumniModel = new Alumni();
        $userModel = new User();

        $alumni = $alumniModel->findById($alumniId);
        if ($alumni === null) {
            set_flash('error', 'Alumni record not found.');
            $this->redirect($prefix);
        }

        $userId = !empty($_POST['user_id']) ? (int) $_POST['user_id'] : null;

        if ($userId !== null) {
            $targetUser = $userModel->findByIdSafe($userId);
            if ($targetUser === null || $targetUser['role'] !== 'alumni') {
                set_flash('error', 'Please select a valid registered alumni user account.');
                $this->redirect($prefix . '/' . $alumniId);
            }
            $existingLink = $alumniModel->findByUserId($userId);
            if ($existingLink !== null && (int) $existingLink['alumni_id'] !== $alumniId) {
                set_flash('error', 'That user account is already linked to another alumni record.');
                $this->redirect($prefix . '/' . $alumniId);
            }
        }

        $alumniModel->linkUserAccount($alumniId, $userId);

        if ($userId !== null) {
            (new Notification())->notifyUser(
                $userId,
                'Alumni Record Linked',
                "Your user account has been linked to official alumni record #{$alumniId} ({$alumni['full_name']}).",
                'info',
                '/portal/profile',
                (int) current_user()['user_id']
            );
            $this->logActivity('ALUMNI_LINK_USER', 'Alumni', "Linked alumni record #{$alumniId} ({$alumni['full_name']}) to user_id #{$userId}.");
            set_flash('success', 'User account linked to alumni record successfully.');
        } else {
            $this->logActivity('ALUMNI_UNLINK_USER', 'Alumni', "Unlinked user account from alumni record #{$alumniId} ({$alumni['full_name']}).");
            set_flash('success', 'User account unlinked from alumni record.');
        }

        $this->redirect($prefix . '/' . $alumniId);
    }

    public function toggleStatus(string $id): void
    {
        $this->verifyCsrf();
        $alumniId = (int) $id;
        $prefix = $this->baseRoutePrefix();

        $alumniModel = new Alumni();
        $userModel = new User();
        $alumni = $alumniModel->findDetailed($alumniId);

        if ($alumni === null) {
            set_flash('error', 'Alumni record not found.');
            $this->redirect($prefix);
        }

        $newStatus = ($alumni['record_status'] === 'active' && ($alumni['account_status'] ?? 'active') === 'active')
            ? 'suspended'
            : 'active';

        $alumniModel->beginTransaction();
        try {
            $alumniModel->updateRecordStatus($alumniId, $newStatus);
            if (!empty($alumni['user_id'])) {
                $userModel->updateStatus((int) $alumni['user_id'], $newStatus);
                (new Notification())->notifyUser(
                    (int) $alumni['user_id'],
                    'Account Status Updated',
                    "Your alumni account status has been set to '{$newStatus}'.",
                    $newStatus === 'active' ? 'success' : 'warning',
                    '/portal/dashboard',
                    (int) current_user()['user_id']
                );
            }

            $actionCode = $newStatus === 'active' ? 'ACCOUNT_ACTIVATE' : 'ACCOUNT_SUSPEND';
            $this->logActivity($actionCode, 'Alumni', "Changed status of alumni #{$alumniId} ({$alumni['full_name']}) to {$newStatus}.");
            $alumniModel->commit();
        } catch (\Throwable $e) {
            $alumniModel->rollBack();
            log_system_error('Alumni Toggle Status Error: ' . $e->getMessage());
            set_flash('error', 'Unable to update alumni status.');
            $this->redirect($prefix);
        }

        if ($this->isAjax()) {
            $this->json(['success' => true, 'status' => $newStatus, 'message' => "Alumni status changed to {$newStatus}."]);
        }

        set_flash('success', "Alumni status updated to {$newStatus}.");
        $this->redirect($prefix);
    }

    public function delete(string $id): void
    {
        $this->verifyCsrf();
        $alumniId = (int) $id;
        $prefix = $this->baseRoutePrefix();

        // Only full Administrator can permanently delete alumni records
        if (!is_admin()) {
            set_flash('error', 'Only the System Administrator can permanently delete alumni records.');
            $this->redirect($prefix);
        }

        $alumniModel = new Alumni();
        $alumni = $alumniModel->findById($alumniId);
        if ($alumni === null) {
            set_flash('error', 'Alumni record not found.');
            $this->redirect($prefix);
        }

        // Safely guard financial dependencies!
        $donationCount = $alumniModel->countDonations($alumniId);
        if ($donationCount > 0) {
            set_flash(
                'error',
                "Cannot delete {$alumni['full_name']} because {$donationCount} financial donation record(s) depend on this alumnus. Suspend the record instead to preserve audit and financial integrity."
            );
            $this->redirect($prefix);
        }

        $alumniModel->delete($alumniId);
        $this->logActivity('ALUMNI_DELETE', 'Alumni', "Deleted alumni record #{$alumniId} ({$alumni['full_name']}, Class of {$alumni['graduation_year']}).");

        set_flash('success', "Alumni record for {$alumni['full_name']} was deleted.");
        $this->redirect($prefix);
    }

    public function exportCsv(): void
    {
        $filters = [
            'q'               => trim((string) ($_GET['q'] ?? '')),
            'graduation_year' => trim((string) ($_GET['graduation_year'] ?? '')),
            'course'          => trim((string) ($_GET['course'] ?? '')),
            'status'          => trim((string) ($_GET['status'] ?? '')),
        ];

        $items = (new Alumni())->getAllForExport($filters);
        $this->logActivity('ALUMNI_EXPORT', 'Alumni', 'Exported ' . count($items) . ' alumni records to CSV.');

        $rows = [];
        foreach ($items as $item) {
            $rows[] = [
                $item['alumni_id'],
                $item['full_name'],
                $item['graduation_year'],
                $item['course'],
                $item['email'],
                $item['phone'] ?? '',
                $item['current_organization'] ?? '',
                $item['job_title'] ?? '',
                $item['linked_username'] ?? 'Unlinked',
                $item['user_account_status'] ?? $item['record_status'],
                number_format((float) $item['total_donated'], 2, '.', ''),
                $item['created_at'],
            ];
        }

        csv_download(
            'alumni_records_' . date('Ymd_His') . '.csv',
            ['Alumni ID', 'Full Name', 'Graduation Year', 'Course / Program', 'Email', 'Phone', 'Organization', 'Job Title', 'Portal Username', 'Status', 'Total Donated', 'Created At'],
            $rows
        );
    }
}
