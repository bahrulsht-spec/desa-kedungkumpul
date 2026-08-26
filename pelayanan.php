<?php
$pageTitle = 'Pelayanan';
$activePage = 'pelayanan';
$basePath = '';

include 'includes/header.php';

$services = $conn->query("SELECT * FROM pelayanan_jenis WHERE aktif=1 ORDER BY urutan,nama");
$serviceOptions = $conn->query("SELECT * FROM pelayanan_jenis WHERE aktif=1 ORDER BY urutan,nama");
$wameSettings = get_wame_settings($conn);
$wamePreview = render_wame_template(
    $wameSettings['template_layanan'],
    [
        'nama' => 'Nama Anda',
        'kode' => 'KODE OTOMATIS',
        'layanan' => 'Jenis layanan yang dipilih',
        'keterangan' => 'Keterangan pengajuan Anda',
        'nomor_wa' => 'Nomor WhatsApp Anda',
    ]
);

$error = null;
$success = null;
$kode = null;
$whatsappSekdes = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $honeypot = trim((string)($_POST['website'] ?? ''));
    $nama = trim((string)($_POST['nama'] ?? ''));
    $wa = trim((string)($_POST['whatsapp'] ?? ''));
    $pelayananId = (int)($_POST['pelayanan_id'] ?? 0);
    $keterangan = trim((string)($_POST['keterangan'] ?? ''));
    $consent = ($_POST['persetujuan_privasi'] ?? '') === '1';

    if ($honeypot !== '') {
        $error = 'Form tidak dapat diproses.';
    } elseif (form_rate_limited('pelayanan', 30)) {
        $error = 'Mohon tunggu sebentar sebelum mengirim pengajuan berikutnya.';
    } elseif (!$consent) {
        $error = 'Persetujuan pemrosesan data diperlukan untuk mengirim pelayanan.';
    } elseif ($nama === '' || $wa === '' || $pelayananId <= 0 || $keterangan === '') {
        $error = 'Semua kolom wajib diisi.';
    } elseif (mb_strlen($nama) > 120 || mb_strlen($keterangan) > 3000) {
        $error = 'Data yang dimasukkan terlalu panjang.';
    } elseif (!preg_match('/^[0-9+\-\s]{8,20}$/', $wa)) {
        $error = 'Nomor WhatsApp tidak valid.';
    } else {
        $serviceStmt = $conn->prepare("SELECT nama FROM pelayanan_jenis WHERE id=? AND aktif=1 LIMIT 1");
        $serviceStmt->bind_param('i', $pelayananId);
        $serviceStmt->execute();
        $jenisRow = $serviceStmt->get_result()->fetch_assoc();

        if (!$jenisRow) {
            $error = 'Jenis pelayanan tidak ditemukan.';
        } else {
            try {
                $kode = generate_code('LYN');
                $jenis = (string)$jenisRow['nama'];

                $namaEnc = encrypt_private_data($nama);
                $waEnc = encrypt_private_data($wa);
                $ketEnc = encrypt_private_data($keterangan);
                $waHash = private_phone_hash($wa);

                $stmt = $conn->prepare(
                    "INSERT INTO pengajuan_layanan
                     (kode_layanan,pelayanan_id,nama,whatsapp,whatsapp_hash,jenis_layanan,keterangan,consent_at)
                     VALUES(?,?,?,?,?,?,?,NOW())"
                );
                $stmt->bind_param(
                    'sisssss',
                    $kode,
                    $pelayananId,
                    $namaEnc,
                    $waEnc,
                    $waHash,
                    $jenis,
                    $ketEnc
                );
                $stmt->execute();

                mark_form_submission('pelayanan');

                $whatsappSekdes = build_submission_wame(
                    $conn,
                    'pelayanan',
                    [
                        'nama' => $nama,
                        'kode' => $kode,
                        'layanan' => $jenis,
                        'keterangan' => $keterangan,
                        'nomor_wa' => $wa,
                    ]
                );

                $success = 'Pengajuan berhasil disimpan. Simpan kode berikut untuk mengecek status.';
            } catch (Throwable $e) {
                error_log('[Pelayanan] ' . $e->getMessage());
                $error = 'Pengajuan belum dapat disimpan. Silakan coba kembali beberapa saat lagi.';
            }
        }
    }
}
?>
<main>
    <?php
    $heroKey = 'pelayanan_pengaduan';
    $heroLabel = 'Layanan Publik';
    $heroTitle = 'Pelayanan Desa';
    $heroDescription = 'Ajukan layanan secara online dan simpan kode pengajuan untuk memantau statusnya.';
    include 'includes/page-hero.php';
    ?>

    <section class="section">
        <div class="container service-grid">
            <?php while ($service = $services->fetch_assoc()): ?>
                <article class="service-card">
                    <span><?= str_pad((string)$service['urutan'], 2, '0', STR_PAD_LEFT) ?></span>
                    <h3><?= e($service['nama']) ?></h3>
                    <p><?= e($service['deskripsi'] ?? '') ?></p>
                    <?php if ($service['persyaratan']): ?>
                        <details>
                            <summary>Persyaratan</summary>
                            <div class="requirements"><?= nl2br(e($service['persyaratan'])) ?></div>
                        </details>
                    <?php endif; ?>
                </article>
            <?php endwhile; ?>
        </div>
    </section>

    <section class="section section-soft">
        <div class="container form-layout">
            <div>
                <p class="eyebrow dark">Pengajuan Online</p>
                <h2>Kirim permohonan layanan</h2>
                <p class="muted">
                    Data pribadi pada formulir ini disimpan terenkripsi. Admin yang berwenang
                    membuka detail melalui dashboard untuk menindaklanjuti permohonan.
                </p>
                <a class="text-link" href="cek-status.php?jenis=layanan">Cek status pengajuan →</a>
            </div>

            <form class="village-form" method="post">
                <?= csrf_field() ?>
                <div class="hp-field" aria-hidden="true">
                    <label>Website<input type="text" name="website" tabindex="-1" autocomplete="off"></label>
                </div>

                <?php if ($error): ?><div class="form-alert error"><?= e($error) ?></div><?php endif; ?>
                <?php if ($success): ?>
                    <div class="form-alert success wa-success-box">
                        <strong><?= e($success) ?></strong><br>
                        Kode: <span class="ticket-code"><?= e($kode) ?></span>

                        <?php if ($whatsappSekdes): ?>
                            <div class="wa-ready-panel">
                                <span>Pesan WhatsApp sudah disiapkan untuk <?= e($whatsappSekdes['recipient_name']) ?>:</span>
                                <pre><?= e($whatsappSekdes['message']) ?></pre>
                                <a
                                    class="btn btn-whatsapp"
                                    href="<?= e($whatsappSekdes['url']) ?>"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                >
                                    Buka WhatsApp Sekdes
                                </a>
                                <small>WhatsApp akan membuka chat dengan teks di atas. Anda tinggal menekan Kirim.</small>
                            </div>
                        <?php else: ?>
                            <p class="wa-disabled-note">Nomor WhatsApp Sekdes belum diaktifkan oleh admin. Data Anda tetap sudah tersimpan.</p>
                        <?php endif; ?>

                        <a class="text-link" href="cek-status.php?jenis=layanan">Cek status pengajuan →</a>
                    </div>
                <?php endif; ?>

                <label>Nama
                    <input name="nama" maxlength="120" required value="<?= e($_POST['nama'] ?? '') ?>">
                </label>

                <label>WhatsApp
                    <input name="whatsapp" maxlength="20" placeholder="08xxxxxxxxxx" required value="<?= e($_POST['whatsapp'] ?? '') ?>">
                </label>

                <label>Jenis Layanan
                    <select name="pelayanan_id" required>
                        <option value="">-- Pilih --</option>
                        <?php while ($option = $serviceOptions->fetch_assoc()): ?>
                            <option value="<?= (int)$option['id'] ?>" <?= (int)($_POST['pelayanan_id'] ?? 0) === (int)$option['id'] ? 'selected' : '' ?>>
                                <?= e($option['nama']) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </label>

                <label>Keterangan
                    <textarea name="keterangan" rows="6" maxlength="3000" required><?= e($_POST['keterangan'] ?? '') ?></textarea>
                </label>

                <label class="checkbox-row privacy-consent">
                    <input type="checkbox" name="persetujuan_privasi" value="1" required <?= !empty($_POST['persetujuan_privasi']) ? 'checked' : '' ?>>
                    <span>Saya menyetujui data di atas diproses untuk keperluan pelayanan desa sesuai <a href="privasi.php" target="_blank">Kebijakan Privasi</a>.</span>
                </label>

                <?php if (!empty($wameSettings['aktif'])): ?>
                    <details class="wa-template-preview">
                        <summary>Lihat contoh pesan WhatsApp ke Sekdes</summary>
                        <pre><?= e($wamePreview) ?></pre>
                    </details>
                <?php endif; ?>

                <div class="wa-form-note">
                    Setelah data tersimpan, website akan menyiapkan pesan WhatsApp ke Sekdes.
                </div>
                <button class="btn btn-primary" type="submit">Simpan & Siapkan WhatsApp</button>
            </form>
        </div>
    </section>

    <section class="cta-section">
        <div class="container cta-inner">
            <div>
                <p class="eyebrow">Pengaduan</p>
                <h2>Ingin menyampaikan keluhan atau laporan?</h2>
            </div>
            <div class="cta-actions">
                <a class="btn btn-light" href="pengaduan.php">Buka Pengaduan</a>
                <a class="btn btn-outline-light" href="cek-status.php">Cek Status</a>
            </div>
        </div>
    </section>
</main>
<?php include 'includes/footer.php'; ?>
