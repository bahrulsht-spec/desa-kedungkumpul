<?php
declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| APLIKASI WEBSITE DESA KEDUNGKUMPUL
|--------------------------------------------------------------------------
| Konfigurasi produksi/hosting.
*/

date_default_timezone_set('Asia/Jakarta');

const APP_NAME = 'Website Desa Kedungkumpul';
const ADMIN_IDLE_TIMEOUT = 7200; // 2 jam tanpa aktivitas
const LOGIN_MAX_ATTEMPTS = 5;
const LOGIN_LOCK_MINUTES = 15;

function is_https(): bool {
    return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['SERVER_PORT'] ?? null) === '443');
}

if (PHP_SAPI !== 'cli' && session_status() === PHP_SESSION_NONE) {
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    ini_set('session.cookie_httponly', '1');
    ini_set('session.cookie_samesite', 'Lax');
    if (is_https()) {
        ini_set('session.cookie_secure', '1');
    }

    session_name('KEDUNGKUMPULSESSID');
    session_start();
}

if (PHP_SAPI !== 'cli' && !headers_sent()) {
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Permissions-Policy: camera=(), microphone=(), geolocation=(self)');
}

/*
|--------------------------------------------------------------------------
| Jangan tampilkan detail error sensitif ke pengunjung.
|--------------------------------------------------------------------------
| Error tetap masuk error_log hosting.
*/
ini_set('display_errors', '0');
ini_set('display_startup_errors', '0');
ini_set('log_errors', '1');

function e($value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function redirect(string $path): never {
    header('Location: ' . $path);
    exit;
}

function flash(string $key, ?string $message = null): ?string {
    if ($message !== null) {
        $_SESSION['_flash'][$key] = $message;
        return null;
    }

    if (!isset($_SESSION['_flash'][$key])) {
        return null;
    }

    $message = (string)$_SESSION['_flash'][$key];
    unset($_SESSION['_flash'][$key]);
    return $message;
}

function csrf_token(): string {
    if (empty($_SESSION['_csrf'])) {
        $_SESSION['_csrf'] = bin2hex(random_bytes(32));
    }
    return (string)$_SESSION['_csrf'];
}

function csrf_field(): string {
    return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">';
}

function verify_csrf(): void {
    $token = (string)($_POST['_csrf'] ?? '');
    if ($token === '' || !hash_equals((string)($_SESSION['_csrf'] ?? ''), $token)) {
        http_response_code(419);
        exit('Sesi formulir sudah tidak valid. Silakan kembali, muat ulang halaman, lalu coba lagi.');
    }
}

function slugify(string $text): string {
    $text = trim(mb_strtolower($text));
    $text = preg_replace('/[^a-z0-9]+/u', '-', $text);
    $text = trim((string)$text, '-');
    return $text !== '' ? $text : 'item';
}

function excerpt(string $text, int $length = 160): string {
    $plain = trim(strip_tags($text));
    if (mb_strlen($plain) <= $length) {
        return $plain;
    }
    return rtrim(mb_substr($plain, 0, $length)) . '…';
}

function generate_code(string $prefix): string {
    return strtoupper($prefix) . '-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
}

function generate_recovery_code(): string {
    return 'KDK-' . strtoupper(bin2hex(random_bytes(4))) . '-' . strtoupper(bin2hex(random_bytes(4)));
}

function client_ip(): string {
    return substr((string)($_SERVER['REMOTE_ADDR'] ?? 'unknown'), 0, 45);
}

function normalize_email(?string $email): ?string {
    $email = trim((string)$email);
    if ($email === '') {
        return null;
    }
    return filter_var($email, FILTER_VALIDATE_EMAIL) ? $email : null;
}

function valid_username(string $username): bool {
    return (bool)preg_match('/^[A-Za-z0-9_.-]{4,50}$/', $username);
}

function strong_enough_password(string $password): bool {
    return strlen($password) >= 10;
}

function no_cache_headers(): void {
    if (PHP_SAPI !== 'cli' && !headers_sent()) {
        header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
        header('Pragma: no-cache');
        header('Expires: 0');
    }
}
