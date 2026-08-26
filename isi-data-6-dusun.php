<?php
declare(strict_types=1);

$remote = $_SERVER['REMOTE_ADDR'] ?? '';
if (!in_array($remote, ['127.0.0.1', '::1'], true)) {
    http_response_code(403);
    exit('Halaman pembaruan ini hanya dapat dijalankan dari localhost/XAMPP.');
}

require_once __DIR__ . '/config/database.php';
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$officialDusun = [
    'kedung' => ['nama'=>'Dusun Kedung','total'=>432,'laki'=>221,'perempuan'=>211,'kk'=>102,'rt'=>4,'rw'=>1,'urutan'=>1],
    'kemlaten' => ['nama'=>'Dusun Kemlaten','total'=>258,'laki'=>126,'perempuan'=>132,'kk'=>77,'rt'=>2,'rw'=>1,'urutan'=>2],
    'keduwul' => ['nama'=>'Dusun Keduwul','total'=>213,'laki'=>109,'perempuan'=>104,'kk'=>54,'rt'=>2,'rw'=>1,'urutan'=>3],
    'prembukan' => ['nama'=>'Dusun Prembukan','total'=>284,'laki'=>146,'perempuan'=>138,'kk'=>71,'rt'=>2,'rw'=>1,'urutan'=>4],
    'kepuh' => ['nama'=>'Dusun Kepuh','total'=>421,'laki'=>207,'perempuan'=>214,'kk'=>128,'rt'=>5,'rw'=>1,'urutan'=>5],
    'walangkopo' => ['nama'=>'Dusun Walangkopo','total'=>594,'laki'=>286,'perempuan'=>308,'kk'=>162,'rt'=>5,'rw'=>1,'urutan'=>6],
];

$done = false;
$error = null;
$logs = [];

function column_exists(mysqli $db, string $table, string $column): bool {
    $dbName = $db->query("SELECT DATABASE() AS db")->fetch_assoc()['db'];

    $stmt = $db->prepare(
        "SELECT 1 FROM information_schema.COLUMNS
         WHERE TABLE_SCHEMA=? AND TABLE_NAME=? AND COLUMN_NAME=? LIMIT 1"
    );
    $stmt->bind_param('sss', $dbName, $table, $column);
    $stmt->execute();

    return (bool)$stmt->get_result()->fetch_row();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        foreach ([
            'jumlah_penduduk' => 'INT UNSIGNED NULL',
            'jumlah_laki_laki' => 'INT UNSIGNED NULL',
            'jumlah_perempuan' => 'INT UNSIGNED NULL',
            'jumlah_kk' => 'INT UNSIGNED NULL',
            'jumlah_rt' => 'INT UNSIGNED NULL',
            'jumlah_rw' => 'INT UNSIGNED NULL',
            'urutan' => 'INT NOT NULL DEFAULT 0',
            'aktif' => 'TINYINT(1) NOT NULL DEFAULT 1'
        ] as $column => $definition) {
            if (!column_exists($conn, 'dusun', $column)) {
                $conn->query("ALTER TABLE dusun ADD COLUMN `$column` $definition");
                $logs[] = "Menambahkan kolom $column.";
            }
        }

        $conn->begin_transaction();

        $insert = $conn->prepare(
            "INSERT INTO dusun
             (nama,slug,ringkasan,urutan,aktif)
             VALUES(?,?,?,?,1)
             ON DUPLICATE KEY UPDATE
             nama=VALUES(nama),urutan=VALUES(urutan),aktif=1"
        );

        $update = $conn->prepare(
            "UPDATE dusun SET
             nama=?,jumlah_penduduk=?,jumlah_laki_laki=?,jumlah_perempuan=?,
             jumlah_kk=?,jumlah_rt=?,jumlah_rw=?,urutan=?,aktif=1
             WHERE slug=?"
        );

        foreach ($officialDusun as $slug => $d) {
            $ringkasan = 'Profil ' . $d['nama'];
            $insert->bind_param('sssi', $d['nama'], $slug, $ringkasan, $d['urutan']);
            $insert->execute();

            $update->bind_param(
                'siiiiiiis',
                $d['nama'],
                $d['total'],
                $d['laki'],
                $d['perempuan'],
                $d['kk'],
                $d['rt'],
                $d['rw'],
                $d['urutan'],
                $slug
            );
            $update->execute();

            $logs[] = $d['nama'] . ': ' . $d['total'] . ' jiwa, ' .
                $d['laki'] . ' L, ' . $d['perempuan'] . ' P, ' .
                $d['kk'] . ' KK, ' . $d['rt'] . ' RT, ' . $d['rw'] . ' RW.';
        }

        // Hanya enam dusun resmi yang ditampilkan.
        // Data lama tidak dihapus, hanya dinonaktifkan agar aman.
        $officialSlugs = array_keys($officialDusun);
        $escaped = array_map(
            fn($slug) => "'" . $conn->real_escape_string($slug) . "'",
            $officialSlugs
        );
        $conn->query(
            "UPDATE dusun SET aktif=0
             WHERE slug NOT IN (" . implode(',', $escaped) . ")"
        );

        $conn->commit();

        $logs[] = 'Dusun di luar enam dusun resmi dinonaktifkan, bukan dihapus.';
        $logs[] = 'Total Desa Kedungkumpul: 2202 jiwa, 594 KK, 20 RT, 6 RW.';
        $done = true;
    } catch (Throwable $e) {
        if ($conn->errno === 0 || true) {
            try { $conn->rollback(); } catch (Throwable $ignore) {}
        }
        $error = $e->getMessage();
    }
}
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Isi Data 6 Dusun</title>
<style>
body{font-family:Arial,sans-serif;background:#f2f6f4;color:#17231f;padding:28px}
.box{max-width:900px;margin:auto;background:#fff;border:1px solid #dce5e1;border-radius:20px;padding:30px}
h1{margin-top:0}
table{width:100%;border-collapse:collapse;margin:20px 0}
th,td{padding:10px;border-bottom:1px solid #e1e8e5;text-align:left;font-size:14px}
th{color:#0d6047}
.btn{display:inline-block;border:0;border-radius:10px;background:#0d6047;color:#fff;padding:13px 18px;font-weight:700;cursor:pointer}
.ok{background:#e7f6ee;color:#0a6242;padding:16px;border-radius:12px}
.err{background:#fff0ef;color:#9b2c25;padding:16px;border-radius:12px}
a{color:#0d6047;font-weight:700}
</style>
</head>
<body>
<div class="box">
<h1>Data Lengkap 6 Dusun</h1>
<p>Halaman ini mengisi data resmi enam dusun sekaligus. Tidak perlu mengedit phpMyAdmin.</p>

<table>
<thead>
<tr><th>Dusun</th><th>Penduduk</th><th>L</th><th>P</th><th>KK</th><th>RT</th><th>RW</th></tr>
</thead>
<tbody>
<?php foreach ($officialDusun as $d): ?>
<tr>
<td><?= htmlspecialchars($d['nama']) ?></td>
<td><?= number_format($d['total']) ?></td>
<td><?= number_format($d['laki']) ?></td>
<td><?= number_format($d['perempuan']) ?></td>
<td><?= number_format($d['kk']) ?></td>
<td><?= number_format($d['rt']) ?></td>
<td><?= number_format($d['rw']) ?></td>
</tr>
<?php endforeach; ?>
</tbody>
<tfoot>
<tr>
<th>Total Desa</th>
<th>2202</th>
<th>1095</th>
<th>1107</th>
<th>594</th>
<th>20</th>
<th>6</th>
</tr>
</tfoot>
</table>

<?php if ($error): ?>
<div class="err"><strong>Gagal:</strong> <?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<?php if ($done): ?>
<div class="ok">
<strong>Berhasil.</strong>
<ul>
<?php foreach ($logs as $log): ?>
<li><?= htmlspecialchars($log) ?></li>
<?php endforeach; ?>
</ul>
</div>
<p>
<a href="dusun.php">Lihat Semua Dusun</a> ·
<a href="dusun-detail.php?slug=kedung">Buka Kedung</a> ·
<a href="admin/dusun/index.php">Buka Admin Dusun</a>
</p>
<?php else: ?>
<form method="post">
<button class="btn" type="submit">Masukkan Data 6 Dusun Sekarang</button>
</form>
<?php endif; ?>
</div>
</body>
</html>
