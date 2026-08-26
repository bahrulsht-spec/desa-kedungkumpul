<?php
require_once '../../config/functions.php';
require_admin_relative('../login.php');
require_superadmin();

$adminPageTitle = 'Aktivitas Admin';
$adminActive = 'aktivitas';
$adminBase = '../../';

$page = max(1, (int)($_GET['page'] ?? 1));
$limit = 50;
$offset = ($page - 1) * $limit;

$total = (int)($conn->query("SELECT COUNT(*) AS total FROM audit_logs")->fetch_assoc()['total'] ?? 0);
$totalPages = max(1, (int)ceil($total / $limit));

$stmt = $conn->prepare(
    "SELECT l.*,a.nama AS admin_nama,a.username
     FROM audit_logs l
     LEFT JOIN admins a ON a.id=l.admin_id
     ORDER BY l.id DESC
     LIMIT ? OFFSET ?"
);
$stmt->bind_param('ii', $limit, $offset);
$stmt->execute();
$list = $stmt->get_result();

include '../includes/header.php';
?>
<section class="panel">
    <div class="panel-head">
        <div>
            <h2>Riwayat Aktivitas</h2>
            <p class="muted">Catatan login dan perubahan penting yang dilakukan admin.</p>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Waktu</th>
                <th>Admin</th>
                <th>Aksi</th>
                <th>Data</th>
                <th>Keterangan</th>
                <th>IP</th>
            </tr>
        </thead>
        <tbody>
        <?php if ($list->num_rows === 0): ?>
            <tr><td colspan="6">Belum ada aktivitas tercatat.</td></tr>
        <?php else: ?>
            <?php while ($row = $list->fetch_assoc()): ?>
                <tr>
                    <td><?= date('d-m-Y H:i:s', strtotime($row['created_at'])) ?></td>
                    <td>
                        <?= e($row['admin_nama'] ?: 'Sistem') ?>
                        <?php if ($row['username']): ?><br><small>@<?= e($row['username']) ?></small><?php endif; ?>
                    </td>
                    <td><strong><?= e($row['action']) ?></strong></td>
                    <td>
                        <?= e($row['entity'] ?: '-') ?>
                        <?= $row['entity_id'] ? '#' . (int)$row['entity_id'] : '' ?>
                    </td>
                    <td><?= e($row['details'] ?: '-') ?></td>
                    <td><?= e($row['ip_address'] ?: '-') ?></td>
                </tr>
            <?php endwhile; ?>
        <?php endif; ?>
        </tbody>
    </table>

    <?php if ($totalPages > 1): ?>
        <div class="pagination">
            <?php if ($page > 1): ?>
                <a class="btn btn-light" href="?page=<?= $page - 1 ?>">← Sebelumnya</a>
            <?php endif; ?>

            <span>Halaman <?= $page ?> / <?= $totalPages ?></span>

            <?php if ($page < $totalPages): ?>
                <a class="btn btn-light" href="?page=<?= $page + 1 ?>">Berikutnya →</a>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</section>

<?php include '../includes/footer.php'; ?>
