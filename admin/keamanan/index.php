<?php
require_once '../../config/functions.php';
require_admin_relative('../login.php');
require_superadmin();

$adminPageTitle = 'Keamanan Data';
$adminActive = 'keamanan';
$adminBase = '../../';
$error = null;

function migrate_secure_table(mysqli $conn, string $table, string $codeColumn, string $bodyColumn): int {
    $allowed = [
        'pengajuan_layanan' => ['kode_layanan','keterangan'],
        'pengaduan' => ['kode_pengaduan','isi'],
    ];
    if (!isset($allowed[$table])) return 0;

    $result = $conn->query("SELECT id,nama,whatsapp,whatsapp_hash,{$bodyColumn},catatan_admin FROM {$table}");
    $count = 0;

    while ($row = $result->fetch_assoc()) {
        $namaPlain = decrypt_private_data($row['nama'] ?? '');
        $waPlain = decrypt_private_data($row['whatsapp'] ?? '');
        $bodyPlain = decrypt_private_data($row[$bodyColumn] ?? '');
        $catPlain = decrypt_private_data($row['catatan_admin'] ?? '');

        $namaEnc = encrypt_private_data($namaPlain);
        $waEnc = encrypt_private_data($waPlain);
        $bodyEnc = encrypt_private_data($bodyPlain);
        $catEnc = $catPlain !== '' ? encrypt_private_data($catPlain) : null;
        $hash = $waPlain !== '' ? private_phone_hash($waPlain) : null;

        $stmt = $conn->prepare(
            "UPDATE {$table}
             SET nama=?,whatsapp=?,whatsapp_hash=?,{$bodyColumn}=?,catatan_admin=?
             WHERE id=?"
        );
        $rid = (int)$row['id'];
        $stmt->bind_param('sssssi', $namaEnc, $waEnc, $hash, $bodyEnc, $catEnc, $rid);
        $stmt->execute();
        $count++;
    }

    return $count;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    try {
        if (($_POST['action'] ?? '') === 'encrypt_existing') {
            app_private_key(); // Pastikan key ada sebelum migrasi.
            $a = migrate_secure_table($conn, 'pengajuan_layanan', 'kode_layanan', 'keterangan');
            $b = migrate_secure_table($conn, 'pengaduan', 'kode_pengaduan', 'isi');
            audit_log($conn, 'encrypt_migration', 'security', null, "Migrasi enkripsi: {$a} pelayanan, {$b} pengaduan");
            flash('success', "Migrasi selesai: {$a} data pelayanan dan {$b} data pengaduan diproses.");
            redirect('index.php');
        }
    } catch (Throwable $e) {
        error_log('[Security Migration] ' . $e->getMessage());
        $error = 'Migrasi gagal. Pastikan upgrade_final_to_secure.sql sudah di-import dan folder storage/private dapat ditulis PHP.';
    }
}

$keyFile = dirname(__DIR__, 2) . '/storage/private/app.key';
$serviceTotal = (int)($conn->query("SELECT COUNT(*) total FROM pengajuan_layanan")->fetch_assoc()['total'] ?? 0);
$complaintTotal = (int)($conn->query("SELECT COUNT(*) total FROM pengaduan")->fetch_assoc()['total'] ?? 0);

include '../includes/header.php';
?>
<?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>

<section class="panel">
    <div class="panel-head"><h2>Enkripsi Data Warga</h2></div>

    <div class="security-grid">
        <div class="security-card">
            <span>Kunci Enkripsi</span>
            <strong><?= is_file($keyFile) ? 'Aktif' : 'Belum dibuat' ?></strong>
            <p>Kunci akan dibuat otomatis saat data pribadi pertama kali dienkripsi.</p>
        </div>
        <div class="security-card">
            <span>Data Pelayanan</span><strong><?= $serviceTotal ?></strong><p>Baris tersimpan</p>
        </div>
        <div class="security-card">
            <span>Data Pengaduan</span><strong><?= $complaintTotal ?></strong><p>Baris tersimpan</p>
        </div>
    </div>

    <div class="privacy-warning">
        Backup <code>storage/private/app.key</code> ke tempat yang aman. Jangan menyimpan backup di folder publik dan jangan mengirimkannya melalui grup WhatsApp.
    </div>

    <form method="post" onsubmit="return confirm('Enkripsi/migrasikan seluruh data pelayanan dan pengaduan yang sudah ada?')">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="encrypt_existing">
        <button class="btn btn-primary" type="submit">Enkripsi / Migrasikan Data Lama</button>
    </form>
</section>
<?php include '../includes/footer.php'; ?>
