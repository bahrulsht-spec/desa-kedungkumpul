<?php
require_once __DIR__ . '/config/functions.php';

header('Content-Type: application/xml; charset=UTF-8');

$site = get_site_settings($conn);
$base = rtrim((string)($site['website_url'] ?? ''), '/');

if ($base === '') {
    $scheme = is_https() ? 'https' : 'http';
    $host = preg_replace('/[^A-Za-z0-9.\-:]/', '', (string)($_SERVER['HTTP_HOST'] ?? 'localhost'));
    $scriptDir = trim(str_replace('\\', '/', dirname((string)($_SERVER['SCRIPT_NAME'] ?? '/'))), '/');
    $base = $scheme . '://' . $host . ($scriptDir !== '' ? '/' . $scriptDir : '');
}

$urls = [
    $base . '/',
    $base . '/berita.php',
    $base . '/dusun.php',
    $base . '/umkm.php',
    $base . '/pelayanan.php',
    $base . '/pengaduan.php',
    $base . '/cek-status.php',
    $base . '/kontak.php',
];

$news = $conn->query("SELECT slug,updated_at FROM berita WHERE status='publish' ORDER BY id DESC");
while ($row = $news->fetch_assoc()) {
    $urls[] = $base . '/detail/berita.php?slug=' . rawurlencode($row['slug']);
}

$dusun = $conn->query("SELECT slug,updated_at FROM dusun WHERE aktif=1 ORDER BY urutan,nama");
while ($row = $dusun->fetch_assoc()) {
    $urls[] = $base . '/detail/dusun.php?slug=' . rawurlencode($row['slug']);
}

$umkm = $conn->query("SELECT slug,updated_at FROM umkm WHERE aktif=1 ORDER BY id DESC");
while ($row = $umkm->fetch_assoc()) {
    $urls[] = $base . '/detail/umkm.php?slug=' . rawurlencode($row['slug']);
}

echo '<?xml version="1.0" encoding="UTF-8"?>' . PHP_EOL;
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
<?php foreach ($urls as $url): ?>
    <url>
        <loc><?= htmlspecialchars($url, ENT_XML1 | ENT_QUOTES, 'UTF-8') ?></loc>
    </url>
<?php endforeach; ?>
</urlset>
