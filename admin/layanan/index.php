<?php
require_once '../../config/functions.php';
require_admin_relative('../login.php');

$adminPageTitle = 'Pelayanan';
$adminActive = 'layanan';
$adminBase = '../../';
$list = $conn->query("SELECT * FROM pengajuan_layanan ORDER BY id DESC");

include '../includes/header.php';
?>
<section class="panel">
    <div class="panel-head">
        <h2>Pengajuan Warga</h2>
        <a class="btn btn-primary" href="jenis.php">Kelola Jenis Pelayanan</a>
    </div>
    <table>
        <thead><tr><th>Kode</th><th>Nama</th><th>Layanan</th><th>Status</th><th>Aksi</th></tr></thead>
        <tbody>
        <?php if ($list->num_rows === 0): ?>
            <tr><td colspan="5">Belum ada pengajuan.</td></tr>
        <?php else: while ($r = $list->fetch_assoc()): ?>
            <?php $nama = decrypt_private_data($r['nama'] ?? ''); $wa = decrypt_private_data($r['whatsapp'] ?? ''); ?>
            <tr>
                <td><?= e($r['kode_layanan']) ?></td>
                <td><?= e($nama) ?><br><small><?= e(mask_phone($wa)) ?></small></td>
                <td><?= e($r['jenis_layanan']) ?></td>
                <td><span class="badge badge-<?= e($r['status']) ?>"><?= e($r['status']) ?></span></td>
                <td><a class="btn btn-light" href="detail.php?id=<?= (int)$r['id'] ?>">Buka</a></td>
            </tr>
        <?php endwhile; endif; ?>
        </tbody>
    </table>
</section>
<?php include '../includes/footer.php'; ?>
