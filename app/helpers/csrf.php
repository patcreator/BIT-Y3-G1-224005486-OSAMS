<?php
declare(strict_types=1);

/**
 * CSRF Protection Helpers
 */

function csrf_token(): string
{
    $lifetime = (int) app_config('security.csrf_lifetime', 7200);
    $now = time();

    if (
        empty($_SESSION['_csrf_token']) ||
        empty($_SESSION['_csrf_token_time']) ||
        ($now - (int) $_SESSION['_csrf_token_time']) > $lifetime
    ) {
        $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
        $_SESSION['_csrf_token_time'] = $now;
    }

    return (string) $_SESSION['_csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_csrf_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf_request(): bool
{
    $sessionToken = $_SESSION['_csrf_token'] ?? '';
    if ($sessionToken === '') {
        return false;
    }

    $submitted = $_POST['_csrf_token']
        ?? $_SERVER['HTTP_X_CSRF_TOKEN']
        ?? '';

    if (!is_string($submitted) || $submitted === '') {
        return false;
    }

    return hash_equals($sessionToken, $submitted);
}
