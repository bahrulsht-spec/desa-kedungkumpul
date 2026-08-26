<?php
require_once '../../config/functions.php';
require_admin_relative('../login.php');

$id = (int)($_GET['id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $status = (string)($_POST['status'] ?? 'baru');
    if (!in_array($status, ['baru','diproses','selesai','ditolak'], true)) $status = 'baru';

    $catatanPlain = trim((string)($_POST['catatan_admin'] ?? ''));
    $catatanEnc = encrypt_private_data($catatanPlain);

    $update = $conn->prepare("UPDATE pengajuan_layanan SET status=?,catatan_admin=? WHERE id=?");
    $update->bind_param('ssi', $status, $catatanEnc, $id);
    $update->execute();

    audit_log($conn, 'update_status', 'pelayanan', $id, 'Status pelayanan menjadi ' . $status);
    flash('success', 'Status pelayanan diperbarui.');
    redirect('detail.php?id=' . $id);
}

$stmt = $conn->prepare("SELECT * FROM pengajuan_layanan WHERE id=? LIMIT 1");
$stmt->bind_param('i', $id);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
if (!$row) exit('Data tidak ditemukan.');

$nama = decrypt_private_data($row['nama'] ?? '');
$wa = decrypt_private_data($row['whatsapp'] ?? '');
$keterangan = decrypt_private_data($row['keterangan'] ?? '');
$catatan = decrypt_private_data($row['catatan_admin'] ?? '');

$adminPageTitle = 'Detail Pelayanan';
$adminActive = 'layanan';
$adminBase = '../../';

include '../includes/header.php';
?>
<section class="panel">
    <div class="panel-head">
        <h2><?= e($row['kode_layanan']) ?></h2>
        <a class="btn btn-light" href="index.php">Kembali</a>
    </div>
    <div class="privacy-warning">Data berikut bersifat internal. Gunakan hanya untuk proses pelayanan yang terkait.</div>
    <dl class="detail-list">
        <dt>Nama</dt><dd><?= e($nama) ?></dd>
        <dt>WhatsApp</dt><dd><?= e($wa) ?></dd>
        <dt>Layanan</dt><dd><?= e($row['jenis_layanan']) ?></dd>
        <dt>Keterangan</dt><dd><?= nl2br(e($keterangan)) ?></dd>
        <dt>Masuk</dt><dd><?= e($row['created_at']) ?></dd>
    </dl>
</section>

<section class="panel">
    <form class="form-grid" method="post">
        <?= csrf_field() ?>
        <label>Status
            <select name="status">
                <?php foreach (['baru','diproses','selesai','ditolak'] as $status): ?>
                    <option value="<?= e($status) ?>" <?= $row['status'] === $status ? 'selected' : '' ?>><?= e(ucfirst($status)) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>Catatan Admin
            <textarea name="catatan_admin" rows="6"><?= e($catatan) ?></textarea>
        </label>
        <p class="muted">Catatan ini disimpan terenkripsi.</p>
        <button class="btn btn-primary" type="submit">Simpan Status</button>
    </form>
</section>
<?php include '../includes/footer.php'; ?>
