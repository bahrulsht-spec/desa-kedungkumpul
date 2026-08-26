<?php
declare(strict_types=1);

require_once __DIR__ . '/app.php';

/*
|--------------------------------------------------------------------------
| KONEKSI DATABASE
|--------------------------------------------------------------------------
| 1. Untuk XAMPP default, konfigurasi di bawah langsung dapat dipakai.
| 2. Untuk hosting, salin:
|       database.private.example.php
|    menjadi:
|       database.private.php
|    lalu isi host, nama database, user, dan password dari cPanel/hosting.
| 3. database.private.php tidak perlu dibagikan ke orang lain.
*/

$config = [
    'host' => getenv('DB_HOST') ?: 'localhost',
    'name' => getenv('DB_NAME') ?: 'kedungkumpul_db',
    'user' => getenv('DB_USER') ?: 'root',
    'pass' => getenv('DB_PASS') ?: '',
    'port' => (int)(getenv('DB_PORT') ?: 3306),
];

$privateFile = __DIR__ . '/database.private.php';
if (is_file($privateFile)) {
    $privateConfig = require $privateFile;
    if (is_array($privateConfig)) {
        $config = array_merge($config, $privateConfig);
    }
}

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = new mysqli(
        (string)$config['host'],
        (string)$config['user'],
        (string)$config['pass'],
        (string)$config['name'],
        (int)$config['port']
    );
    $conn->set_charset('utf8mb4');
} catch (Throwable $e) {
    error_log('[Kedungkumpul DB] ' . $e->getMessage());
    http_response_code(500);

    exit(
        '<!doctype html><html lang="id"><head><meta charset="utf-8">' .
        '<meta name="viewport" content="width=device-width,initial-scale=1">' .
        '<title>Website sedang dikonfigurasi</title>' .
        '<style>body{font-family:Arial,sans-serif;background:#f4f7f5;color:#173229;padding:40px}' .
        '.box{max-width:680px;margin:50px auto;background:#fff;padding:32px;border-radius:18px;border:1px solid #dce5e1}' .
        'code{background:#edf3f0;padding:3px 7px;border-radius:6px}</style></head><body><div class="box">' .
        '<h2>Koneksi database belum siap.</h2>' .
        '<p>Jika website baru dipindahkan ke hosting, isi kredensial database pada <code>config/database.private.php</code> lalu coba kembali.</p>' .
        '<p>Detail error disembunyikan demi keamanan.</p>' .
        '</div></body></html>'
    );
}
