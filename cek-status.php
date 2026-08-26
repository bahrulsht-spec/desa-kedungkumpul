<?php
$pageTitle = 'Cek Status';
$activePage = 'pelayanan';
$basePath = '';

include 'includes/header.php';

$type = ($_GET['jenis'] ?? $_POST['jenis'] ?? 'layanan') === 'pengaduan' ? 'pengaduan' : 'layanan';
$error = null;
$result = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $type = ($_POST['jenis'] ?? '') === 'pengaduan' ? 'pengaduan' : 'layanan';
    $kode = strtoupper(trim((string)($_POST['kode'] ?? '')));
    $whatsapp = trim((string)($_POST['whatsapp'] ?? ''));

    if (form_rate_limited('cek_status', 4)) {
        $error = 'Mohon tunggu beberapa detik lalu coba kembali.';
    } elseif ($kode === '' || $whatsapp === '') {
        $error = 'Kode dan nomor WhatsApp wajib diisi.';
    } else {
        mark_form_submission('cek_status');
        $phoneHash = private_phone_hash($whatsapp);

        if ($type === 'pengaduan') {
            $stmt = $conn->prepare(
                "SELECT kode_pengaduan AS kode,nama,kategori AS jenis,status,catatan_admin,
                        created_at,updated_at,whatsapp,whatsapp_hash
                 FROM pengaduan WHERE kode_pengaduan=? LIMIT 1"
            );
        } else {
            $stmt = $conn->prepare(
                "SELECT kode_layanan AS kode,nama,jenis_layanan AS jenis,status,catatan_admin,
                        created_at,updated_at,whatsapp,whatsapp_hash
                 FROM pengajuan_layanan WHERE kode_layanan=? LIMIT 1"
            );
        }

        $stmt->bind_param('s', $kode);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();

        $matched = false;
        if ($row) {
            if (!empty($row['whatsapp_hash'])) {
                $matched = hash_equals((string)$row['whatsapp_hash'], $phoneHash);
            } else {
                // Kompatibilitas data lama sebelum migrasi enkripsi.
                $matched = normalize_phone_number(decrypt_private_data($row['whatsapp'] ?? ''))
                    === normalize_phone_number($whatsapp);
            }
        }

        if (!$row || !$matched) {
            $error = 'Data tidak ditemukan. Periksa kembali kode dan nomor WhatsApp.';
        } else {
            $row['nama'] = decrypt_private_data($row['nama'] ?? '');
            $row['catatan_admin'] = decrypt_private_data($row['catatan_admin'] ?? '');
            unset($row['whatsapp'], $row['whatsapp_hash']);
            $result = $row;
        }
    }
}

$statusLabels = [
    'baru' => 'Baru',
    'diproses' => 'Diproses',
    'selesai' => 'Selesai',
    'ditolak' => 'Ditolak',
];
?>
<main>
    <section class="page-hero">
        <div class="container">
            <p class="eyebrow">Pelayanan Digital</p>
            <h1>Cek Status</h1>
            <p>Status hanya dapat dibuka dengan kode permohonan dan nomor WhatsApp yang sesuai.</p>
        </div>
    </section>

    <section class="section">
        <div class="container form-layout">
            <div>
                <p class="eyebrow dark">Pantau Permohonan</p>
                <h2>Status layanan & pengaduan</h2>
                <p class="muted">Nomor WhatsApp tidak ditampilkan pada hasil pencarian.</p>
            </div>

            <form class="village-form" method="post">
                <?= csrf_field() ?>
                <?php if ($error): ?><div class="form-alert error"><?= e($error) ?></div><?php endif; ?>

                <label>Jenis
                    <select name="jenis" required>
                        <option value="layanan" <?= $type === 'layanan' ? 'selected' : '' ?>>Pengajuan Pelayanan</option>
                        <option value="pengaduan" <?= $type === 'pengaduan' ? 'selected' : '' ?>>Pengaduan</option>
                    </select>
                </label>

                <label>Kode
                    <input name="kode" maxlength="40" placeholder="Contoh: LYN-20260819-ABC123" value="<?= e($_POST['kode'] ?? '') ?>" required>
                </label>

                <label>Nomor WhatsApp
                    <input name="whatsapp" maxlength="20" placeholder="Nomor yang dipakai saat mengirim" value="<?= e($_POST['whatsapp'] ?? '') ?>" required>
                </label>

                <button class="btn btn-primary" type="submit">Cek Status</button>
            </form>
        </div>
    </section>

    <?php if ($result): ?>
        <section class="section section-soft">
            <div class="container">
                <div class="status-result">
                    <div>
                        <p class="eyebrow dark">Hasil Pencarian</p>
                        <h2><?= e($result['kode']) ?></h2>
                        <p><?= e($result['nama']) ?> • <?= e($result['jenis']) ?></p>
                    </div>

                    <div class="status-badge status-<?= e($result['status']) ?>">
                        <?= e($statusLabels[$result['status']] ?? ucfirst($result['status'])) ?>
                    </div>

                    <div class="status-detail-grid">
                        <div><span>Dikirim</span><strong><?= date('d-m-Y H:i', strtotime($result['created_at'])) ?> WIB</strong></div>
                        <div><span>Terakhir diperbarui</span><strong><?= date('d-m-Y H:i', strtotime($result['updated_at'])) ?> WIB</strong></div>
                    </div>

                    <?php if (!empty($result['catatan_admin'])): ?>
                        <div class="status-note">
                            <strong>Catatan dari admin</strong>
                            <p><?= nl2br(e($result['catatan_admin'])) ?></p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>
</main>
<?php include 'includes/footer.php'; ?>
