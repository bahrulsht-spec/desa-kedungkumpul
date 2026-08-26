<?php
declare(strict_types=1);

require_once __DIR__ . '/database.php';

function admin_logged_in(): bool {
    return !empty($_SESSION['admin_id']);
}

function destroy_admin_session(): void {
    $_SESSION = [];

    if (session_status() === PHP_SESSION_ACTIVE && ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'],
            $params['domain'],
            (bool)$params['secure'],
            (bool)$params['httponly']
        );
    }

    if (session_status() === PHP_SESSION_ACTIVE) {
        session_destroy();
    }
}

function require_admin_relative(string $loginPath): void {
    no_cache_headers();

    if (!admin_logged_in()) {
        flash('error', 'Silakan login terlebih dahulu.');
        redirect($loginPath);
    }

    $last = (int)($_SESSION['admin_last_activity'] ?? 0);
    if ($last > 0 && (time() - $last) > ADMIN_IDLE_TIMEOUT) {
        destroy_admin_session();
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }
        flash('error', 'Sesi admin berakhir karena terlalu lama tidak aktif. Silakan login kembali.');
        redirect($loginPath);
    }

    $_SESSION['admin_last_activity'] = time();
}

function is_superadmin(): bool {
    return ($_SESSION['admin_role'] ?? '') === 'superadmin';
}

function is_pejabat(): bool {
    return ($_SESSION['admin_role'] ?? '') === 'pejabat';
}

function require_editor(): void {
    if (is_pejabat()) {
        http_response_code(403);
        exit('Akun Pejabat hanya dapat melihat pelayanan/pengaduan dan tidak dapat mengubah konten website.');
    }
}

function require_superadmin(): void {
    if (!is_superadmin()) {
        http_response_code(403);
        exit('Menu ini hanya dapat digunakan oleh Super Admin.');
    }
}

function get_site_settings(mysqli $conn): array {
    $result = $conn->query("SELECT * FROM site_settings WHERE id=1 LIMIT 1");
    $row = $result->fetch_assoc();
    return $row ?: [];
}

function get_home_settings(mysqli $conn): array {
    $result = $conn->query("SELECT * FROM home_settings WHERE id=1 LIMIT 1");
    $row = $result->fetch_assoc();
    return $row ?: [];
}

function unique_slug(mysqli $conn, string $table, string $title, ?int $ignoreId = null): string {
    $allowed = ['berita', 'dusun', 'umkm'];
    if (!in_array($table, $allowed, true)) {
        throw new RuntimeException('Tabel slug tidak valid.');
    }

    $base = slugify($title);
    $slug = $base;
    $n = 2;

    while (true) {
        if ($ignoreId) {
            $stmt = $conn->prepare("SELECT id FROM {$table} WHERE slug=? AND id!=? LIMIT 1");
            $stmt->bind_param('si', $slug, $ignoreId);
        } else {
            $stmt = $conn->prepare("SELECT id FROM {$table} WHERE slug=? LIMIT 1");
            $stmt->bind_param('s', $slug);
        }

        $stmt->execute();

        if (!$stmt->get_result()->fetch_assoc()) {
            return $slug;
        }

        $slug = $base . '-' . $n++;
    }
}

function upload_file(
    array $file,
    string $folder,
    array $allowedMime,
    int $maxMb = 5,
    ?string $current = null
): ?string {
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return $current;
    }

    if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Upload file gagal. Coba gunakan file yang lebih kecil.');
    }

    if (($file['size'] ?? 0) > $maxMb * 1024 * 1024) {
        throw new RuntimeException("Ukuran file maksimal {$maxMb} MB.");
    }

    if (!is_uploaded_file((string)$file['tmp_name'])) {
        throw new RuntimeException('File upload tidak valid.');
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = (string)$finfo->file($file['tmp_name']);

    if (!isset($allowedMime[$mime])) {
        throw new RuntimeException('Format file tidak didukung.');
    }

    $filename = bin2hex(random_bytes(16)) . '.' . $allowedMime[$mime];
    $folder = preg_replace('/[^a-zA-Z0-9_-]/', '', trim($folder, '/'));
    if ($folder === '') {
        throw new RuntimeException('Folder upload tidak valid.');
    }

    $targetDir = dirname(__DIR__) . '/uploads/' . $folder;
    if (!is_dir($targetDir) && !mkdir($targetDir, 0755, true) && !is_dir($targetDir)) {
        throw new RuntimeException('Folder upload tidak dapat dibuat.');
    }

    $target = $targetDir . '/' . $filename;

    if (!move_uploaded_file($file['tmp_name'], $target)) {
        throw new RuntimeException('File tidak dapat disimpan.');
    }

    @chmod($target, 0644);

    if ($current && str_starts_with($current, 'uploads/')) {
        $old = dirname(__DIR__) . '/' . $current;
        $uploadsRoot = realpath(dirname(__DIR__) . '/uploads');
        $oldReal = realpath($old);

        if ($uploadsRoot && $oldReal && str_starts_with($oldReal, $uploadsRoot) && is_file($oldReal)) {
            @unlink($oldReal);
        }
    }

    return 'uploads/' . $folder . '/' . $filename;
}

function upload_image(array $file, string $folder, ?string $current = null): ?string {
    return upload_file(
        $file,
        $folder,
        [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
        ],
        5,
        $current
    );
}

function upload_video(array $file, string $folder, ?string $current = null): ?string {
    return upload_file(
        $file,
        $folder,
        [
            'video/mp4' => 'mp4',
            'video/webm' => 'webm',
        ],
        50,
        $current
    );
}

function map_embed_url($lat, $lng): ?string {
    if ($lat === null || $lng === null || $lat === '' || $lng === '') {
        return null;
    }

    if (!is_numeric($lat) || !is_numeric($lng)) {
        return null;
    }

    $latFloat = (float)$lat;
    $lngFloat = (float)$lng;

    if ($latFloat < -90 || $latFloat > 90 || $lngFloat < -180 || $lngFloat > 180) {
        return null;
    }

    return 'https://www.google.com/maps?q=' .
        rawurlencode((string)$latFloat . ',' . (string)$lngFloat) .
        '&z=16&output=embed';
}

function lines_to_array(?string $text): array {
    if (!$text) {
        return [];
    }

    return array_values(
        array_filter(
            array_map('trim', preg_split('/\r\n|\r|\n/', $text) ?: [])
        )
    );
}

function admin_count(mysqli $conn): int {
    $row = $conn->query("SELECT COUNT(*) AS total FROM admins")->fetch_assoc();
    return (int)($row['total'] ?? 0);
}

function superadmin_count(mysqli $conn): int {
    $row = $conn->query("SELECT COUNT(*) AS total FROM admins WHERE role='superadmin'")->fetch_assoc();
    return (int)($row['total'] ?? 0);
}

/*
|--------------------------------------------------------------------------
| LOGIN THROTTLING
|--------------------------------------------------------------------------
*/
function cleanup_login_attempts(mysqli $conn): void {
    $conn->query("DELETE FROM login_attempts WHERE attempted_at < (NOW() - INTERVAL 1 DAY)");
}

function login_is_blocked(mysqli $conn, string $identity, string $ip): bool {
    cleanup_login_attempts($conn);

    $minutes = LOGIN_LOCK_MINUTES;
    $stmt = $conn->prepare(
        "SELECT COUNT(*) AS total
         FROM login_attempts
         WHERE success=0
           AND attempted_at >= (NOW() - INTERVAL {$minutes} MINUTE)
           AND (ip_address=? OR identity=?)"
    );
    $stmt->bind_param('ss', $ip, $identity);
    $stmt->execute();

    $count = (int)($stmt->get_result()->fetch_assoc()['total'] ?? 0);
    return $count >= LOGIN_MAX_ATTEMPTS;
}

function record_login_attempt(mysqli $conn, string $identity, string $ip, bool $success): void {
    $successInt = $success ? 1 : 0;

    $stmt = $conn->prepare(
        "INSERT INTO login_attempts(identity,ip_address,success) VALUES(?,?,?)"
    );
    $stmt->bind_param('ssi', $identity, $ip, $successInt);
    $stmt->execute();

    if ($success) {
        $clear = $conn->prepare(
            "DELETE FROM login_attempts WHERE success=0 AND (identity=? OR ip_address=?)"
        );
        $clear->bind_param('ss', $identity, $ip);
        $clear->execute();
    }
}

/*
|--------------------------------------------------------------------------
| LOG AKTIVITAS ADMIN
|--------------------------------------------------------------------------
*/
function audit_log(
    mysqli $conn,
    string $action,
    string $entity = '',
    ?int $entityId = null,
    string $details = ''
): void {
    $adminId = isset($_SESSION['admin_id']) ? (int)$_SESSION['admin_id'] : null;
    $ip = client_ip();

    $stmt = $conn->prepare(
        "INSERT INTO audit_logs(admin_id,action,entity,entity_id,details,ip_address)
         VALUES(?,?,?,?,?,?)"
    );
    $stmt->bind_param('ississ', $adminId, $action, $entity, $entityId, $details, $ip);
    $stmt->execute();
}

function safe_internal_link(string $link, string $fallback = 'index.php'): string {
    $link = trim($link);

    if ($link === '') {
        return $fallback;
    }

    if (preg_match('/^(https?:\/\/|mailto:|tel:)/i', $link)) {
        return $link;
    }

    if (str_contains($link, "\r") || str_contains($link, "\n")) {
        return $fallback;
    }

    return ltrim($link, '/');
}


/*
|--------------------------------------------------------------------------
| BASIC ANTI-SPAM FORM PUBLIK
|--------------------------------------------------------------------------
*/
function form_rate_limited(string $key, int $seconds = 30): bool {
    $last = (int)($_SESSION['_form_rate'][$key] ?? 0);
    return $last > 0 && (time() - $last) < $seconds;
}

function mark_form_submission(string $key): void {
    $_SESSION['_form_rate'][$key] = time();
}

function normalize_phone_number(string $phone): string {
    return preg_replace('/\D+/', '', $phone) ?? '';
}
/*
|--------------------------------------------------------------------------
| KEAMANAN DATA PRIBADI WARGA
|--------------------------------------------------------------------------
| Data nama, WhatsApp, isi pelayanan/pengaduan, dan catatan admin
| disimpan terenkripsi dengan AES-256-GCM.
|
| Kunci dibuat otomatis per instalasi pada storage/private/app.key.
| Backup file kunci tersebut secara aman. Tanpa kunci, data terenkripsi
| tidak dapat dipulihkan.
*/
function app_private_key(): string {
    static $key = null;
    if (is_string($key) && strlen($key) === 32) {
        return $key;
    }

    $env = trim((string)(getenv('APP_DATA_KEY') ?: ''));
    if ($env !== '') {
        if (preg_match('/^[a-f0-9]{64}$/i', $env)) {
            $decoded = hex2bin($env);
        } else {
            $decoded = base64_decode($env, true);
        }

        if (is_string($decoded) && strlen($decoded) === 32) {
            $key = $decoded;
            return $key;
        }
    }

    $dir = dirname(__DIR__) . '/storage/private';
    $file = $dir . '/app.key';

    if (!is_dir($dir) && !mkdir($dir, 0700, true) && !is_dir($dir)) {
        throw new RuntimeException('Folder kunci enkripsi tidak dapat dibuat.');
    }

    if (is_file($file)) {
        $raw = trim((string)file_get_contents($file));
        $decoded = base64_decode($raw, true);

        if (!is_string($decoded) || strlen($decoded) !== 32) {
            throw new RuntimeException('Kunci enkripsi tidak valid.');
        }

        $key = $decoded;
        return $key;
    }

    $generated = random_bytes(32);
    $encoded = base64_encode($generated);

    if (file_put_contents($file, $encoded, LOCK_EX) === false) {
        throw new RuntimeException('Kunci enkripsi tidak dapat disimpan.');
    }

    @chmod($file, 0600);
    $key = $generated;
    return $key;
}

function is_private_encrypted(?string $value): bool {
    return is_string($value) && str_starts_with($value, 'enc:v1:');
}

function encrypt_private_data(?string $plain): ?string {
    if ($plain === null) {
        return null;
    }

    if ($plain === '' || is_private_encrypted($plain)) {
        return $plain;
    }

    if (!function_exists('openssl_encrypt')) {
        throw new RuntimeException('Ekstensi OpenSSL PHP diperlukan untuk enkripsi data.');
    }

    $key = app_private_key();
    $iv = random_bytes(12);
    $tag = '';

    $cipher = openssl_encrypt(
        $plain,
        'aes-256-gcm',
        $key,
        OPENSSL_RAW_DATA,
        $iv,
        $tag,
        'kedungkumpul-pdp-v1',
        16
    );

    if ($cipher === false) {
        throw new RuntimeException('Data pribadi tidak dapat dienkripsi.');
    }

    return 'enc:v1:' . base64_encode($iv . $tag . $cipher);
}

function decrypt_private_data(?string $encrypted): string {
    if ($encrypted === null || $encrypted === '') {
        return '';
    }

    // Mendukung data lama yang masih plaintext sampai dimigrasikan.
    if (!is_private_encrypted($encrypted)) {
        return $encrypted;
    }

    $payload = base64_decode(substr($encrypted, 7), true);
    if (!is_string($payload) || strlen($payload) < 29) {
        return '[Data terenkripsi rusak]';
    }

    $iv = substr($payload, 0, 12);
    $tag = substr($payload, 12, 16);
    $cipher = substr($payload, 28);

    try {
        $key = app_private_key();
    } catch (Throwable $e) {
        error_log('[PDP key] ' . $e->getMessage());
        return '[Kunci data tidak tersedia]';
    }

    $plain = openssl_decrypt(
        $cipher,
        'aes-256-gcm',
        $key,
        OPENSSL_RAW_DATA,
        $iv,
        $tag,
        'kedungkumpul-pdp-v1'
    );

    if ($plain === false) {
        return '[Data terenkripsi tidak dapat dibuka]';
    }

    return $plain;
}

function private_phone_hash(string $phone): string {
    $normalized = normalize_phone_number($phone);
    return hash_hmac('sha256', $normalized, app_private_key());
}

function mask_phone(string $phone): string {
    $n = normalize_phone_number($phone);
    if (strlen($n) <= 6) return $n;
    return substr($n, 0, 4) . str_repeat('•', max(3, strlen($n) - 7)) . substr($n, -3);
}

/*
|--------------------------------------------------------------------------
| HAPUS FILE UPLOAD DENGAN AMAN
|--------------------------------------------------------------------------
*/
function delete_uploaded_file(?string $path): bool {
    $path = trim((string)$path);
    if ($path === '' || !str_starts_with($path, 'uploads/')) {
        return false;
    }

    $root = realpath(dirname(__DIR__) . '/uploads');
    $candidate = dirname(__DIR__) . '/' . $path;
    $real = realpath($candidate);

    if (!$root || !$real || !str_starts_with($real, $root . DIRECTORY_SEPARATOR) || !is_file($real)) {
        return false;
    }

    return @unlink($real);
}



/*
|--------------------------------------------------------------------------
| HERO HALAMAN
|--------------------------------------------------------------------------
| Hero Home tetap memakai home_settings (video + poster).
| Halaman Berita, Dusun, UMKM, Pelayanan/Pengaduan dan Kontak memakai
| page_hero_settings. Tabel dibuat otomatis agar update tidak memerlukan
| import SQL manual melalui phpMyAdmin.
*/
function ensure_page_hero_settings_table(mysqli $conn): void {
    static $ready = false;
    if ($ready) return;

    $conn->query(
        "CREATE TABLE IF NOT EXISTS page_hero_settings (
            page_key VARCHAR(40) PRIMARY KEY,
            image VARCHAR(255) NULL,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
    );

    $keys = ['berita','dusun','umkm','pelayanan_pengaduan','kontak'];

    $stmt = $conn->prepare(
        "INSERT INTO page_hero_settings (page_key,image)
         VALUES (?,NULL)
         ON DUPLICATE KEY UPDATE page_key=VALUES(page_key)"
    );

    foreach ($keys as $key) {
        $stmt->bind_param('s', $key);
        $stmt->execute();
    }

    $ready = true;
}

function get_page_hero_setting(mysqli $conn, string $pageKey): array {
    $allowed = ['berita','dusun','umkm','pelayanan_pengaduan','kontak'];

    if (!in_array($pageKey, $allowed, true)) {
        return ['page_key' => $pageKey, 'image' => null];
    }

    try {
        ensure_page_hero_settings_table($conn);

        $stmt = $conn->prepare(
            "SELECT page_key,image
             FROM page_hero_settings
             WHERE page_key=?
             LIMIT 1"
        );
        $stmt->bind_param('s', $pageKey);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc()
            ?: ['page_key' => $pageKey, 'image' => null];
    } catch (Throwable $e) {
        error_log('[Page Hero] ' . $e->getMessage());
        return ['page_key' => $pageKey, 'image' => null];
    }
}

function page_hero_image(mysqli $conn, string $pageKey): ?string {
    $row = get_page_hero_setting($conn, $pageKey);
    $image = trim((string)($row['image'] ?? ''));
    return $image !== '' ? $image : null;
}

function referenced_upload_paths(mysqli $conn): array {
    $paths = [];

    $collect = function ($result, array $columns) use (&$paths): void {
        if (!$result) return;
        while ($row = $result->fetch_assoc()) {
            foreach ($columns as $column) {
                $value = trim((string)($row[$column] ?? ''));
                if (str_starts_with($value, 'uploads/')) {
                    $paths[$value] = true;
                }
            }
        }
    };

    try { $collect($conn->query("SELECT logo FROM site_settings"), ['logo']); } catch (Throwable $e) {}
    try { $collect($conn->query("SELECT hero_video,hero_image FROM home_settings"), ['hero_video','hero_image']); } catch (Throwable $e) {}
    try {
        ensure_page_hero_settings_table($conn);
        $collect($conn->query("SELECT image FROM page_hero_settings"), ['image']);
    } catch (Throwable $e) {}
    try { $collect($conn->query("SELECT gambar FROM berita"), ['gambar']); } catch (Throwable $e) {}
    try { $collect($conn->query("SELECT gambar FROM dusun"), ['gambar']); } catch (Throwable $e) {}
    try { $collect($conn->query("SELECT foto FROM aparatur"), ['foto']); } catch (Throwable $e) {}
    try { $collect($conn->query("SELECT gambar FROM umkm"), ['gambar']); } catch (Throwable $e) {}

    return array_keys($paths);
}

/*
|--------------------------------------------------------------------------
| WHATSAPP WA.ME SEKDES
|--------------------------------------------------------------------------
| Tidak memakai API dan tidak mengirim pesan otomatis.
| Setelah data pelayanan/pengaduan berhasil disimpan, website membuat
| link wa.me ke nomor Sekdes dengan pesan yang sudah terisi.
| Warga tinggal membuka WhatsApp lalu menekan tombol Kirim.
*/
function get_wame_settings(mysqli $conn): array {
    $defaults = [
        'sekdes_name' => 'Sekretaris Desa',
        'sekdes_whatsapp' => '',
        'aktif' => 0,
        'template_layanan' =>
            "Halo Bapak/Ibu Sekdes Desa Kedungkumpul.\n\n" .
            "Saya {nama} telah mengajukan pelayanan melalui website desa.\n" .
            "Kode pengajuan: {kode}\n" .
            "Jenis layanan: {layanan}\n\n" .
            "Mohon dapat ditindaklanjuti. Terima kasih.",
        'template_pengaduan' =>
            "Halo Bapak/Ibu Sekdes Desa Kedungkumpul.\n\n" .
            "Saya {nama} telah mengirim pengaduan melalui website desa.\n" .
            "Kode pengaduan: {kode}\n" .
            "Kategori: {kategori}\n\n" .
            "Mohon dapat ditindaklanjuti. Terima kasih.",
    ];

    try {
        $row = $conn->query(
            "SELECT * FROM whatsapp_link_settings WHERE id=1 LIMIT 1"
        )->fetch_assoc();
    } catch (Throwable $e) {
        return $defaults;
    }

    if (!$row) {
        return $defaults;
    }

    $row['sekdes_whatsapp'] = decrypt_private_data(
        $row['sekdes_whatsapp'] ?? ''
    );

    return array_merge($defaults, $row);
}

function normalize_wame_recipient(string $phone): string {
    $number = preg_replace('/\D+/', '', $phone);

    if ($number === '') {
        return '';
    }

    if (str_starts_with($number, '0')) {
        $number = '62' . substr($number, 1);
    } elseif (str_starts_with($number, '8')) {
        $number = '62' . $number;
    }

    return $number;
}

function render_wame_template(string $template, array $values): string {
    $replacements = [];

    foreach ($values as $key => $value) {
        $value = trim(strip_tags((string)$value));

        // Hindari pesan WA terlalu panjang jika admin memakai {isi}/{keterangan}.
        if (in_array($key, ['isi', 'keterangan'], true) && mb_strlen($value) > 800) {
            $value = mb_substr($value, 0, 800) . '…';
        }

        $replacements['{' . $key . '}'] = $value;
    }

    return trim(strtr($template, $replacements));
}

function build_wame_url(string $phone, string $message): ?string {
    $number = normalize_wame_recipient($phone);

    if ($number === '' || trim($message) === '') {
        return null;
    }

    return 'https://wa.me/' . rawurlencode($number) .
        '?text=' . rawurlencode($message);
}

function build_submission_wame(
    mysqli $conn,
    string $type,
    array $values
): ?array {
    $settings = get_wame_settings($conn);

    if (empty($settings['aktif'])) {
        return null;
    }

    $phone = trim((string)($settings['sekdes_whatsapp'] ?? ''));
    if ($phone === '') {
        return null;
    }

    if ($type === 'pelayanan') {
        $template = (string)$settings['template_layanan'];
    } elseif ($type === 'pengaduan') {
        $template = (string)$settings['template_pengaduan'];
    } else {
        return null;
    }

    $message = render_wame_template($template, $values);
    $url = build_wame_url($phone, $message);

    if (!$url) {
        return null;
    }

    return [
        'url' => $url,
        'message' => $message,
        'recipient_name' => trim((string)($settings['sekdes_name'] ?? 'Sekretaris Desa')),
        'recipient_phone' => $phone,
    ];
}
