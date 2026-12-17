<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Alumni;
use App\Models\Donation;
use App\Models\Event;
use App\Models\Notification;
use Validator;

/**
 * DonationController
 * Module 5: Donation Recording & History Management.
 * Important: Records official contributions accurately; never claims external payment gateway processing.
 */
class DonationController extends Controller
{
    private function manageRoutePrefix(): string
    {
        return is_admin() ? '/admin/donations' : '/portal/manage/donations';
    }

    /**
     * Alumni Personal Donation History (strictly scoped to current authenticated alumnus).
     */
    public function myDonations(): void
    {
        $user = current_user();
        if ($user === null) {
            $this->redirect('/login');
        }

        $alumniModel = new Alumni();
        $donationModel = new Donation();

        $alumniProfile = $alumniModel->findByUserId((int) $user['user_id']);
        $donations = $alumniProfile ? $donationModel->getForAlumni((int) $alumniProfile['alumni_id']) : [];
        $summary = $alumniProfile
            ? $donationModel->getSummaryForAlumni((int) $alumniProfile['alumni_id'])
            : ['donation_count' => 0, 'total_amount' => 0.0, 'last_donation_date' => null, 'events_supported' => 0];

        $this->view('donations/my_donations', [
            'pageTitle'     => 'My Donations',
            'breadcrumbs'   => [['label' => 'My Donations']],
            'alumniProfile' => $alumniProfile,
            'donations'     => $donations,
            'summary'       => $summary,
        ], 'portal');
    }

    /**
     * Management Index (Administrator + Staff with `manage_donations` permission).
     */
    public function manageIndex(): void
    {
        $donationModel = new Donation();
        $alumniModel = new Alumni();
        $eventModel = new Event();

        $filters = [
            'q'         => trim((string) ($_GET['q'] ?? '')),
            'alumni_id' => trim((string) ($_GET['alumni_id'] ?? '')),
            'event_id'  => trim((string) ($_GET['event_id'] ?? '')),
            'date_from' => trim((string) ($_GET['date_from'] ?? '')),
            'date_to'   => trim((string) ($_GET['date_to'] ?? '')),
        ];
        $page = max(1, (int) ($_GET['page'] ?? 1));

        $result = $donationModel->paginate($filters, $page, 10);

        $this->view('donations/manage_index', [
            'pageTitle'     => 'Donation Management',
            'breadcrumbs'   => [['label' => 'Donation Management']],
            'donations'     => $result['items'],
            'meta'          => $result['meta'],
            'filteredSum'   => $result['filtered_sum'],
            'globalSummary' => $donationModel->getGlobalSummary(),
            'filters'       => $filters,
            'alumniOptions' => $alumniModel->getAllForSelect(),
            'eventOptions'  => $eventModel->getAllForSelect(),
            'routePrefix'   => $this->manageRoutePrefix(),
            'errors'        => validation_errors(),
        ], $this->resolveManagementLayout());
        clear_old_input();
    }

    public function showManage(string $id): void
    {
        $donationModel = new Donation();
        $donation = $donationModel->findDetailed((int) $id);
        $prefix = $this->manageRoutePrefix();

        if ($donation === null) {
            set_flash('error', 'Donation record not found.');
            $this->redirect($prefix);
        }

        $this->view('donations/manage_show', [
            'pageTitle'     => 'Donation Record - ' . ($donation['reference_code'] ?: '#' . $donation['donation_id']),
            'breadcrumbs'   => [
                ['label' => 'Donation Management', 'url' => $prefix],
                ['label' => $donation['reference_code'] ?: '#' . $donation['donation_id']],
            ],
            'donation'      => $donation,
            'alumniOptions' => (new Alumni())->getAllForSelect(),
            'eventOptions'  => (new Event())->getAllForSelect(),
            'routePrefix'   => $prefix,
            'errors'        => validation_errors(),
        ], $this->resolveManagementLayout());
    }

    public function store(): void
    {
        $this->verifyCsrf();
        $prefix = $this->manageRoutePrefix();

        $data = [
            'alumni_id'  => trim((string) ($_POST['alumni_id'] ?? '')),
            'event_id'   => trim((string) ($_POST['event_id'] ?? '')),
            'amount'     => trim((string) ($_POST['amount'] ?? '')),
            'donated_at' => trim((string) ($_POST['donated_at'] ?? '')),
            'notes'      => trim((string) ($_POST['notes'] ?? '')),
            'created_by' => (int) current_user()['user_id'],
        ];

        $validator = Validator::make($data)
            ->required('alumni_id', 'Alumnus')
            ->required('event_id', 'School Event')
            ->required('amount', 'Donation amount')->positiveAmount('amount', 'Donation amount')
            ->required('donated_at', 'Donation date')->date('donated_at', 'Donation date');

        $alumniModel = new Alumni();
        $eventModel = new Event();

        $alumni = ctype_digit($data['alumni_id']) ? $alumniModel->findById((int) $data['alumni_id']) : null;
        $event = ctype_digit($data['event_id']) ? $eventModel->findById((int) $data['event_id']) : null;

        if ($alumni === null) {
            $validator->addError('alumni_id', 'Please select a valid alumnus record.');
        }
        if ($event === null) {
            $validator->addError('event_id', 'Please select a valid school event.');
        }

        if ($validator->fails()) {
            set_validation_errors($validator->errors());
            set_old_input($data);
            set_flash('error', $validator->firstError());
            $this->redirect($prefix);
        }

        $donationModel = new Donation();
        $donationId = $donationModel->create($data);
        $created = $donationModel->findDetailed($donationId);
        $formattedAmount = format_money((float) $data['amount']);

        if (!empty($alumni['user_id'])) {
            (new Notification())->notifyUser(
                (int) $alumni['user_id'],
                'Official Donation Record Added - ' . ($created['reference_code'] ?? '#' . $donationId),
                "A contribution of {$formattedAmount} toward '{$event['title']}' has been officially recorded on your alumni profile.",
                'success',
                '/portal/donations',
                (int) current_user()['user_id']
            );
        }

        $this->logActivity(
            'DONATION_CREATE',
            'Donations',
            "Recorded donation #{$donationId} ({$created['reference_code']}): {$formattedAmount} by {$alumni['full_name']} for '{$event['title']}'."
        );

        set_flash('success', "Donation of {$formattedAmount} from {$alumni['full_name']} recorded successfully.");
        $this->redirect($prefix);
    }

    public function update(string $id): void
    {
        $this->verifyCsrf();
        $donationId = (int) $id;
        $prefix = $this->manageRoutePrefix();

        $donationModel = new Donation();
        $existing = $donationModel->findDetailed($donationId);
        if ($existing === null) {
            set_flash('error', 'Donation record not found.');
            $this->redirect($prefix);
        }

        $data = [
            'alumni_id'  => trim((string) ($_POST['alumni_id'] ?? '')),
            'event_id'   => trim((string) ($_POST['event_id'] ?? '')),
            'amount'     => trim((string) ($_POST['amount'] ?? '')),
            'donated_at' => trim((string) ($_POST['donated_at'] ?? '')),
            'notes'      => trim((string) ($_POST['notes'] ?? '')),
        ];

        $validator = Validator::make($data)
            ->required('alumni_id', 'Alumnus')
            ->required('event_id', 'School Event')
            ->required('amount', 'Donation amount')->positiveAmount('amount', 'Donation amount')
            ->required('donated_at', 'Donation date')->date('donated_at', 'Donation date');

        $alumni = ctype_digit($data['alumni_id']) ? (new Alumni())->findById((int) $data['alumni_id']) : null;
        $event = ctype_digit($data['event_id']) ? (new Event())->findById((int) $data['event_id']) : null;

        if ($alumni === null) {
            $validator->addError('alumni_id', 'Please select a valid alumnus.');
        }
        if ($event === null) {
            $validator->addError('event_id', 'Please select a valid event.');
        }

        if ($validator->fails()) {
            set_validation_errors($validator->errors());
            set_flash('error', $validator->firstError());
            $this->redirect($prefix . '/' . $donationId);
        }

        $donationModel->update($donationId, $data);
        $this->logActivity(
            'DONATION_UPDATE',
            'Donations',
            "Updated donation #{$donationId} ({$existing['reference_code']}): amount=" . format_money((float) $data['amount']) . ", alumnus={$alumni['full_name']}."
        );

        set_flash('success', 'Donation record updated successfully.');
        $this->redirect($prefix . '/' . $donationId);
    }

    public function delete(string $id): void
    {
        $this->verifyCsrf();
        $donationId = (int) $id;
        $prefix = $this->manageRoutePrefix();

        // Deleting financial records requires Administrator authorization + current password confirmation
        if (!is_admin()) {
            set_flash('error', 'Deleting recorded financial contributions requires Administrator authorization.');
            $this->redirect($prefix);
        }

        $confirmPassword = (string) ($_POST['admin_password'] ?? '');
        $admin = current_user();
        if ($confirmPassword === '' || !(new \App\Models\User())->verifyCurrentPassword((int) $admin['user_id'], $confirmPassword)) {
            set_flash('error', 'Administrator password confirmation is required to delete a financial donation record.');
            $this->redirect($prefix);
        }

        $donationModel = new Donation();
        $existing = $donationModel->findDetailed($donationId);
        if ($existing === null) {
            set_flash('error', 'Donation record not found.');
            $this->redirect($prefix);
        }

        $donationModel->delete($donationId);
        $this->logActivity(
            'DONATION_DELETE',
            'Donations',
            "Authorized deletion of donation #{$donationId} ({$existing['reference_code']}, " . format_money((float) $existing['amount']) . " from {$existing['alumni_name']})."
        );

        set_flash('success', "Donation record {$existing['reference_code']} deleted and logged.");
        $this->redirect($prefix);
    }

    public function exportCsv(): void
    {
        $filters = [
            'q'         => trim((string) ($_GET['q'] ?? '')),
            'alumni_id' => trim((string) ($_GET['alumni_id'] ?? '')),
            'event_id'  => trim((string) ($_GET['event_id'] ?? '')),
            'date_from' => trim((string) ($_GET['date_from'] ?? '')),
            'date_to'   => trim((string) ($_GET['date_to'] ?? '')),
        ];

        $result = (new Donation())->paginate($filters, 1, 10000);
        $this->logActivity('DONATION_EXPORT', 'Donations', 'Exported ' . count($result['items']) . ' donation records to CSV.');

        $rows = [];
        foreach ($result['items'] as $d) {
            $rows[] = [
                $d['donation_id'],
                $d['reference_code'] ?? '',
                $d['alumni_name'],
                $d['graduation_year'],
                $d['event_title'],
                number_format((float) $d['amount'], 2, '.', ''),
                $d['donated_at'],
                $d['recorded_by_name'] ?? 'System',
                $d['notes'] ?? '',
            ];
        }

        csv_download(
            'donations_export_' . date('Ymd_His') . '.csv',
            ['Donation ID', 'Reference Code', 'Alumni Name', 'Graduation Year', 'Event Title', 'Amount', 'Donated Date', 'Recorded By', 'Notes'],
            $rows
        );
    }
}
