<?php
declare(strict_types=1);

/**
 * Application Configuration
 * Online School Alumni Management System
 */

return [
    'name'        => env_val('APP_NAME', 'Online School Alumni Management System'),
    'env'         => env_val('APP_ENV', 'production'),
    'debug'       => filter_var(env_val('APP_DEBUG', 'false'), FILTER_VALIDATE_BOOLEAN),
    'url'         => rtrim((string) env_val('APP_URL', ''), '/'),
    'timezone'    => env_val('APP_TIMEZONE', 'Africa/Kigali'),
    'owner'       => 'NSHIMIYIMANA PATRICK',
    'reg_number'  => '224005486',
    'project_no'  => '85',

    'session' => [
        'name'     => env_val('SESSION_NAME', 'OSAMS_SESSION'),
        'lifetime' => (int) env_val('SESSION_LIFETIME', '7200'),
    ],

    'security' => [
        'csrf_lifetime'         => (int) env_val('CSRF_TOKEN_LIFETIME', '7200'),
        'login_max_attempts'    => (int) env_val('LOGIN_MAX_ATTEMPTS', '5'),
        'login_lockout_minutes' => (int) env_val('LOGIN_LOCKOUT_MINUTES', '15'),
        'reset_expiry_minutes'  => (int) env_val('PASSWORD_RESET_EXPIRY_MINUTES', '60'),
        'initial_setup_key'     => env_val('INITIAL_SETUP_KEY', 'OSAMS-SETUP-2026'),
    ],

    'staff_permissions' => [
        'manage_alumni'      => 'Manage Alumni Records (Create, Edit, Link, Status)',
        'manage_events'      => 'Manage School Events (Create, Edit, Publish)',
        'manage_donations'   => 'Record & Manage Alumni Donations',
        'view_reports'       => 'Access Analytics & Export Reports',
        'view_activity_logs' => 'View Relevant System Activity Records',
    ],
];
