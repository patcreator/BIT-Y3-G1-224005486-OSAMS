<?php
declare(strict_types=1);

/**
 * Response, Escaping, URL, Flash, and Environment Helpers
 */

function env_val(string $key, ?string $default = null): ?string
{
    if (array_key_exists($key, $_ENV)) {
        return (string) $_ENV[$key];
    }
    $val = getenv($key);
    return $val !== false ? (string) $val : $default;
}

function load_env_file(string $path): void
{
    if (!is_file($path)) {
        return;
    }
    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if ($lines === false) {
        return;
    }
    foreach ($lines as $line) {
        $trimmed = trim($line);
        if ($trimmed === '' || str_starts_with($trimmed, '#')) {
            continue;
        }
        $parts = explode('=', $trimmed, 2);
        if (count($parts) !== 2) {
            continue;
        }
        $name = trim($parts[0]);
        $value = trim($parts[1]);
        if (
            (str_starts_with($value, '"') && str_ends_with($value, '"')) ||
            (str_starts_with($value, "'") && str_ends_with($value, "'"))
        ) {
            $value = substr($value, 1, -1);
        }
        $_ENV[$name] = $value;
        putenv("{$name}={$value}");
    }
}

function app_config(?string $key = null, mixed $default = null): mixed
{
    static $config = null;
    if ($config === null) {
        $config = require BASE_PATH . '/config/app.php';
    }
    if ($key === null) {
        return $config;
    }
    $segments = explode('.', $key);
    $val = $config;
    foreach ($segments as $seg) {
        if (!is_array($val) || !array_key_exists($seg, $val)) {
            return $default;
        }
        $val = $val[$seg];
    }
    return $val;
}

function system_settings(?string $key = null, mixed $default = null, bool $refresh = false): mixed
{
    static $cache = null;
    if ($cache === null || $refresh) {
        try {
            $model = new \App\Models\SystemSetting();
            $cache = $model->getAllKeyValue();
        } catch (\Throwable $e) {
            $cache = [];
        }
    }
    if ($key === null) {
        return $cache;
    }
    return $cache[$key] ?? $default;
}

function e(mixed $value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function base_url_path(): string
{
    $configured = rtrim((string) env_val('APP_URL', ''), '/');
    if ($configured !== '') {
        $parsed = parse_url($configured, PHP_URL_PATH);
        return $parsed ? rtrim($parsed, '/') : '';
    }
    $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
    $dir = str_replace('\\', '/', dirname($scriptName));
    if ($dir === '/' || $dir === '.') {
        return '';
    }
    return rtrim($dir, '/');
}

function url(string $path = '/'): string
{
    $base = base_url_path();
    $clean = '/' . ltrim($path, '/');
    if ($clean === '//') {
        $clean = '/';
    }
    if ($base === '') {
        return $clean;
    }
    return $clean === '/' ? $base . '/' : $base . $clean;
}

function asset(string $path): string
{
    return url('assets/' . ltrim($path, '/'));
}

function redirect_to(string $path): never
{
    if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
        header('Location: ' . $path);
        exit;
    }
    header('Location: ' . url($path));
    exit;
}

function is_ajax_request(): bool
{
    $xhr = $_SERVER['HTTP_X_REQUESTED_WITH'] ?? '';
    $accept = $_SERVER['HTTP_ACCEPT'] ?? '';
    return strtolower($xhr) === 'xmlhttprequest' || str_contains($accept, 'application/json');
}

function json_response(array $data, int $status = 200): never
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function set_flash(string $type, string $message): void
{
    $_SESSION['_flash'][$type] = $message;
}

function get_flashes(): array
{
    $flashes = $_SESSION['_flash'] ?? [];
    unset($_SESSION['_flash']);
    return $flashes;
}

function set_old_input(array $data): void
{
    unset($data['password'], $data['password_confirmation'], $data['current_password'], $data['_csrf_token']);
    $_SESSION['_old_input'] = $data;
}

function old(string $key, mixed $default = ''): string
{
    $val = $_SESSION['_old_input'][$key] ?? $default;
    return is_scalar($val) ? (string) $val : '';
}

function clear_old_input(): void
{
    unset($_SESSION['_old_input']);
}

function set_validation_errors(array $errors): void
{
    $_SESSION['_validation_errors'] = $errors;
}

function validation_errors(): array
{
    $errors = $_SESSION['_validation_errors'] ?? [];
    unset($_SESSION['_validation_errors']);
    return $errors;
}

function client_ip(): string
{
    $ip = $_SERVER['HTTP_X_FORWARDED_FOR'] ?? $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    if (str_contains($ip, ',')) {
        $ip = trim(explode(',', $ip)[0]);
    }
    return substr($ip, 0, 45);
}

function client_user_agent(): string
{
    return substr((string) ($_SERVER['HTTP_USER_AGENT'] ?? 'Unknown'), 0, 255);
}

function format_money(float|string|int $amount): string
{
    $symbol = (string) system_settings('currency_symbol', 'RWF');
    return $symbol . ' ' . number_format((float) $amount, 2);
}

function format_datetime(?string $dt, string $format = 'M j, Y · H:i'): string
{
    if ($dt === null || $dt === '') {
        return '—';
    }
    $ts = strtotime($dt);
    return $ts ? date($format, $ts) : $dt;
}

function format_date(?string $dt, string $format = 'M j, Y'): string
{
    if ($dt === null || $dt === '') {
        return '—';
    }
    $ts = strtotime($dt);
    return $ts ? date($format, $ts) : $dt;
}

function current_path(): string
{
    $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    $base = base_url_path();
    if ($base !== '' && str_starts_with($path, $base)) {
        $path = substr($path, strlen($base)) ?: '/';
    }
    return '/' . trim($path, '/');
}

function is_active_nav(string|array $prefixes, bool $exact = false): string
{
    $cur = current_path();
    foreach ((array) $prefixes as $prefix) {
        $norm = '/' . trim($prefix, '/');
        if ($exact && $cur === $norm) {
            return 'active';
        }
        if (!$exact && ($cur === $norm || ($norm !== '/' && str_starts_with($cur, $norm . '/')))) {
            return 'active';
        }
    }
    return '';
}

function log_system_error(string $message): void
{
    $logDir = BASE_PATH . '/storage/logs';
    if (!is_dir($logDir)) {
        @mkdir($logDir, 0755, true);
    }
    $line = sprintf("[%s] %s | URI: %s | IP: %s\n", date('Y-m-d H:i:s'), $message, $_SERVER['REQUEST_URI'] ?? 'CLI', client_ip());
    @file_put_contents($logDir . '/app.log', $line, FILE_APPEND | LOCK_EX);
}

function csv_download(string $filename, array $headers, array $rows): never
{
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $filename) . '"');
    header('Pragma: no-cache');
    header('Expires: 0');

    $out = fopen('php://output', 'wb');
    // UTF-8 BOM for Excel compatibility
    fwrite($out, "\xEF\xBB\xBF");
    fputcsv($out, $headers);
    foreach ($rows as $row) {
        fputcsv($out, $row);
    }
    fclose($out);
    exit;
}
