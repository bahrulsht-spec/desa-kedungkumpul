<?php
$pageTitle = 'Pengaduan';
$activePage = 'pengaduan';
$basePath = '';

include 'includes/header.php';

$error = null;
$success = null;
$kode = null;
$whatsappSekdes = null;
$allowedCategories = ['Pelayanan','Infrastruktur','Kebersihan','Keamanan','Sosial','Lainnya'];
$wameSettings = get_wame_settings($conn);
$wamePreview = render_wame_template(
    $wameSettings['template_pengaduan'],
    [
        'nama' => 'Nama Anda',
        'kode' => 'KODE OTOMATIS',
        'kategori' => 'Kategori yang dipilih',
        'isi' => 'Isi pengaduan Anda',
        'nomor_wa' => 'Nomor WhatsApp Anda',
    ]
);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $honeypot = trim((string)($_POST['website'] ?? ''));
    $nama = trim((string)($_POST['nama'] ?? ''));
    $wa = trim((string)($_POST['whatsapp'] ?? ''));
    $kategori = trim((string)($_POST['kategori'] ?? ''));
    $isi = trim((string)($_POST['isi'] ?? ''));
    $consent = ($_POST['persetujuan_privasi'] ?? '') === '1';

    if ($honeypot !== '') {
        $error = 'Form tidak dapat diproses.';
    } elseif (form_rate_limited('pengaduan', 30)) {
        $error = 'Mohon tunggu sebentar sebelum mengirim pengaduan berikutnya.';
    } elseif (!$consent) {
        $error = 'Persetujuan pemrosesan data diperlukan untuk mengirim pengaduan.';
    } elseif ($nama === '' || $wa === '' || $kategori === '' || $isi === '') {
        $error = 'Semua kolom wajib diisi.';
    } elseif (!in_array($kategori, $allowedCategories, true)) {
        $error = 'Kategori tidak valid.';
    } elseif (mb_strlen($nama) > 120 || mb_strlen($isi) > 5000) {
        $error = 'Data yang dimasukkan terlalu panjang.';
    } elseif (!preg_match('/^[0-9+\-\s]{8,20}$/', $wa)) {
        $error = 'Nomor WhatsApp tidak valid.';
    } else {
        try {
            $kode = generate_code('ADU');
            $namaEnc = encrypt_private_data($nama);
            $waEnc = encrypt_private_data($wa);
            $isiEnc = encrypt_private_data($isi);
            $waHash = private_phone_hash($wa);

            $stmt = $conn->prepare(
                "INSERT INTO pengaduan
                 (kode_pengaduan,nama,whatsapp,whatsapp_hash,kategori,isi,consent_at)
                 VALUES(?,?,?,?,?,?,NOW())"
            );
            $stmt->bind_param('ssssss', $kode, $namaEnc, $waEnc, $waHash, $kategori, $isiEnc);
            $stmt->execute();

            mark_form_submission('pengaduan');

            $whatsappSekdes = build_submission_wame(
                $conn,
                'pengaduan',
                [
                    'nama' => $nama,
                    'kode' => $kode,
                    'kategori' => $kategori,
                    'isi' => $isi,
                    'nomor_wa' => $wa,
                ]
            );

            $success = 'Pengaduan berhasil disimpan. Simpan kode berikut untuk mengecek status.';
        } catch (Throwable $e) {
            error_log('[Pengaduan] ' . $e->getMessage());
            $error = 'Pengaduan belum dapat disimpan. Silakan coba kembali beberapa saat lagi.';
        }
    }
}
?>
<main>
    <?php
    $heroKey = 'pelayanan_pengaduan';
    $heroLabel = 'Aspirasi Warga';
    $heroTitle = 'Pengaduan Masyarakat';
    $heroDescription = 'Sampaikan keluhan atau laporan. Setelah tersimpan, website dapat menyiapkan pesan WhatsApp langsung ke Sekdes.';
    include 'includes/page-hero.php';
    ?>

    <section class="section">
        <div class="container form-layout">
            <div>
                <p class="eyebrow dark">Form Pengaduan</p>
                <h2>Sampaikan laporan Anda</h2>
                <p class="muted">
                    Nama, nomor WhatsApp, dan isi pengaduan disimpan dalam bentuk terenkripsi.
                    Setelah laporan tersimpan, Anda dapat membuka WhatsApp Sekdes dengan pesan yang sudah disiapkan.
                </p>
                <a class="text-link" href="cek-status.php?jenis=pengaduan">Cek status pengaduan →</a>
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
                            <p class="wa-disabled-note">Nomor WhatsApp Sekdes belum diaktifkan oleh admin. Pengaduan Anda tetap sudah tersimpan.</p>
                        <?php endif; ?>

                        <a class="text-link" href="cek-status.php?jenis=pengaduan">Cek status pengaduan →</a>
                    </div>
                <?php endif; ?>

                <label>Nama
                    <input name="nama" maxlength="120" required value="<?= e($_POST['nama'] ?? '') ?>">
                </label>

                <label>WhatsApp
                    <input name="whatsapp" maxlength="20" placeholder="08xxxxxxxxxx" required value="<?= e($_POST['whatsapp'] ?? '') ?>">
                </label>

                <label>Kategori
                    <select name="kategori" required>
                        <option value="">-- Pilih --</option>
                        <?php foreach ($allowedCategories as $category): ?>
                            <option value="<?= e($category) ?>" <?= ($_POST['kategori'] ?? '') === $category ? 'selected' : '' ?>><?= e($category) ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>

                <label>Isi Pengaduan
                    <textarea name="isi" rows="7" maxlength="5000" required><?= e($_POST['isi'] ?? '') ?></textarea>
                </label>

                <label class="checkbox-row privacy-consent">
                    <input type="checkbox" name="persetujuan_privasi" value="1" required <?= !empty($_POST['persetujuan_privasi']) ? 'checked' : '' ?>>
                    <span>Saya menyetujui data di atas diproses untuk penanganan pengaduan sesuai <a href="privasi.php" target="_blank">Kebijakan Privasi</a>.</span>
                </label>

                <?php if (!empty($wameSettings['aktif'])): ?>
                    <details class="wa-template-preview">
                        <summary>Lihat contoh pesan WhatsApp ke Sekdes</summary>
                        <pre><?= e($wamePreview) ?></pre>
                    </details>
                <?php endif; ?>

                <div class="wa-form-note">
                    Setelah pengaduan tersimpan, website akan menyiapkan pesan WhatsApp ke Sekdes.
                </div>
                <button class="btn btn-primary" type="submit">Simpan & Siapkan WhatsApp</button>
            </form>
        </div>
    </section>
</main>
<?php include 'includes/footer.php'; ?>
