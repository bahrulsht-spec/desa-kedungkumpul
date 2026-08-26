<?php
require_once '../../config/functions.php';
require_admin_relative('../login.php');

$adminPageTitle = 'Pengaduan Warga';
$adminActive = 'pengaduan';
$adminBase = '../../';
$list = $conn->query("SELECT * FROM pengaduan ORDER BY id DESC");

include '../includes/header.php';
?>
<section class="panel">
    <div class="panel-head"><h2>Pengaduan Masuk</h2></div>
    <table>
        <thead><tr><th>Kode</th><th>Nama</th><th>Kategori</th><th>Status</th><th>Aksi</th></tr></thead>
        <tbody>
        <?php if ($list->num_rows === 0): ?>
            <tr><td colspan="5">Belum ada pengaduan.</td></tr>
        <?php else: while ($r = $list->fetch_assoc()): ?>
            <?php $nama = decrypt_private_data($r['nama'] ?? ''); $wa = decrypt_private_data($r['whatsapp'] ?? ''); ?>
            <tr>
                <td><?= e($r['kode_pengaduan']) ?></td>
                <td><?= e($nama) ?><br><small><?= e(mask_phone($wa)) ?></small></td>
                <td><?= e($r['kategori']) ?></td>
                <td><span class="badge badge-<?= e($r['status']) ?>"><?= e($r['status']) ?></span></td>
                <td><a class="btn btn-light" href="detail.php?id=<?= (int)$r['id'] ?>">Buka</a></td>
            </tr>
        <?php endwhile; endif; ?>
        </tbody>
    </table>
</section>
<?php include '../includes/footer.php'; ?>
