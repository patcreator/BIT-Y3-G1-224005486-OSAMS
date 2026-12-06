<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\SystemSetting;
use App\Models\User;
use Validator;

/**
 * SettingsController
 * Module 11: Administrator System Settings + Database Operational Diagnostics.
 */
class SettingsController extends Controller
{
    public function index(): void
    {
        $dbInfo = (new User())->getDatabaseOperationalInfo();

        $this->view('settings/index', [
            'pageTitle'   => 'System Settings & Diagnostics',
            'breadcrumbs' => [['label' => 'System Settings']],
            'settings'    => system_settings(null, null, true),
            'dbInfo'      => $dbInfo,
            'errors'      => validation_errors(),
        ], 'admin');
    }

    public function update(): void
    {
        $this->verifyCsrf();
        $admin = current_user();

        $schoolName = trim((string) ($_POST['school_name'] ?? ''));
        $systemName = trim((string) ($_POST['system_name'] ?? ''));
        $tagline = trim((string) ($_POST['system_tagline'] ?? ''));
        $logoText = strtoupper(substr(trim((string) ($_POST['logo_text'] ?? 'SP')), 0, 4));
        $logoUrl = trim((string) ($_POST['logo_url'] ?? ''));
        $contactEmail = strtolower(trim((string) ($_POST['contact_email'] ?? '')));
        $contactPhone = trim((string) ($_POST['contact_phone'] ?? ''));
        $contactAddress = trim((string) ($_POST['contact_address'] ?? ''));
        $accentBlue = trim((string) ($_POST['theme_accent_blue'] ?? '#3B82F6'));
        $currencySymbol = strtoupper(substr(trim((string) ($_POST['currency_symbol'] ?? 'RWF')), 0, 8));

        $allowAlumniReg = isset($_POST['allow_alumni_registration']) ? '1' : '0';
        $allowStaffReg = isset($_POST['allow_staff_registration']) ? '1' : '0';
        $alumniAutoApprove = isset($_POST['alumni_auto_approve']) ? '1' : '0';

        $validator = Validator::make([
            'school_name'   => $schoolName,
            'system_name'   => $systemName,
            'contact_email' => $contactEmail,
            'contact_phone' => $contactPhone,
        ])
            ->required('school_name', 'School Name')
            ->required('system_name', 'System Name')
            ->required('contact_email', 'Contact Email')->email('contact_email', 'Contact Email')
            ->required('contact_phone', 'Contact Phone');

        if (!preg_match('/^#[0-9A-Fa-f]{6}$/', $accentBlue)) {
            $accentBlue = '#3B82F6';
        }

        if ($validator->fails()) {
            set_validation_errors($validator->errors());
            set_flash('error', $validator->firstError());
            $this->redirect('/admin/settings');
        }

        (new SystemSetting())->setMany([
            'school_name'               => ['value' => $schoolName, 'group' => 'general'],
            'system_name'               => ['value' => $systemName, 'group' => 'general'],
            'system_tagline'            => ['value' => $tagline, 'group' => 'general'],
            'currency_symbol'           => ['value' => $currencySymbol ?: 'RWF', 'group' => 'general'],
            'logo_text'                 => ['value' => $logoText ?: 'SP', 'group' => 'branding'],
            'logo_url'                  => ['value' => $logoUrl, 'group' => 'branding'],
            'contact_email'             => ['value' => $contactEmail, 'group' => 'contact'],
            'contact_phone'             => ['value' => $contactPhone, 'group' => 'contact'],
            'contact_address'           => ['value' => $contactAddress, 'group' => 'contact'],
            'theme_accent_blue'         => ['value' => $accentBlue, 'group' => 'theme'],
            'allow_alumni_registration' => ['value' => $allowAlumniReg, 'group' => 'registration'],
            'allow_staff_registration'  => ['value' => $allowStaffReg, 'group' => 'registration'],
            'alumni_auto_approve'       => ['value' => $alumniAutoApprove, 'group' => 'registration'],
        ], (int) $admin['user_id']);

        system_settings(null, null, true);
        $this->logActivity(
            'SETTINGS_UPDATE',
            'Settings',
            "Updated system settings (school='{$schoolName}', alumni_signup={$allowAlumniReg}, staff_signup={$allowStaffReg}, accent={$accentBlue})."
        );

        set_flash('success', 'System settings saved and applied immediately.');
        $this->redirect('/admin/settings');
    }
}
