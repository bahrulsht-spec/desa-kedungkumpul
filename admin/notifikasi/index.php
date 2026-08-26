<?php
require_once '../../config/functions.php';
require_admin_relative('../login.php');
require_superadmin();

$adminPageTitle = 'WhatsApp Sekdes';
$adminActive = 'notifikasi';
$adminBase = '../../';
$error = null;

try {
    $w = get_wame_settings($conn);
} catch (Throwable $e) {
    exit('Pengaturan WhatsApp belum tersedia. Import upgrade_wame_sekdes.sql terlebih dahulu.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    try {
        $sekdesName = trim((string)($_POST['sekdes_name'] ?? ''));
        $sekdesWa = trim((string)($_POST['sekdes_whatsapp'] ?? ''));
        $aktif = isset($_POST['aktif']) ? 1 : 0;
        $templateLayanan = trim((string)($_POST['template_layanan'] ?? ''));
        $templatePengaduan = trim((string)($_POST['template_pengaduan'] ?? ''));

        if ($sekdesWa !== '' && normalize_wame_recipient($sekdesWa) === '') {
            throw new RuntimeException('Nomor WhatsApp Sekdes tidak valid.');
        }

        if ($templateLayanan === '' || $templatePengaduan === '') {
            throw new RuntimeException('Template pelayanan dan pengaduan tidak boleh kosong.');
        }

        $waEncrypted = $sekdesWa !== ''
            ? encrypt_private_data($sekdesWa)
            : null;

        $stmt = $conn->prepare(
            "UPDATE whatsapp_link_settings SET
             sekdes_name=?,
             sekdes_whatsapp=?,
             aktif=?,
             template_layanan=?,
             template_pengaduan=?
             WHERE id=1"
        );
        $stmt->bind_param(
            'ssiss',
            $sekdesName,
            $waEncrypted,
            $aktif,
            $templateLayanan,
            $templatePengaduan
        );
        $stmt->execute();

        audit_log(
            $conn,
            'update',
            'whatsapp_link_settings',
            1,
            'Memperbarui nomor dan template wa.me Sekdes'
        );

        flash('success', 'Pengaturan WhatsApp Sekdes berhasil disimpan.');
        redirect('index.php');

    } catch (Throwable $e) {
        $error = $e->getMessage();
    }
}

$w = get_wame_settings($conn);

$sampleService = render_wame_template(
    $w['template_layanan'],
    [
        'nama' => 'Budi Santoso',
        'kode' => 'LYN-20260819-ABC123',
        'layanan' => 'Surat Keterangan Usaha',
        'keterangan' => 'Mengajukan surat keterangan usaha.',
        'nomor_wa' => '081234567890',
    ]
);

$sampleComplaint = render_wame_template(
    $w['template_pengaduan'],
    [
        'nama' => 'Budi Santoso',
        'kode' => 'ADU-20260819-DEF456',
        'kategori' => 'Infrastruktur',
        'isi' => 'Jalan lingkungan mengalami kerusakan.',
        'nomor_wa' => '081234567890',
    ]
);

$testUrl = null;
if (!empty($w['sekdes_whatsapp'])) {
    $testUrl = build_wame_url(
        $w['sekdes_whatsapp'],
        "Halo " . ($w['sekdes_name'] ?: 'Bapak/Ibu Sekdes') .
        ", ini tes tombol WhatsApp dari Website Desa Kedungkumpul."
    );
}

include '../includes/header.php';
?>

<?php if ($error): ?>
    <div class="alert alert-error"><?= e($error) ?></div>
<?php endif; ?>

<section class="panel">
    <div class="panel-head">
        <h2>Tujuan WhatsApp</h2>
        <span class="badge <?= !empty($w['aktif']) ? 'badge-selesai' : 'badge-draft' ?>">
            <?= !empty($w['aktif']) ? 'Aktif' : 'Nonaktif' ?>
        </span>
    </div>

    <p class="muted">
        Tidak memakai WhatsApp API. Setelah warga mengisi pelayanan atau pengaduan,
        data tetap disimpan ke database terlebih dahulu. Website lalu membuat tombol
        wa.me menuju nomor Sekdes dengan teks yang sudah disiapkan.
    </p>

    <form class="form-grid" method="post">
        <?= csrf_field() ?>

        <div class="form-grid two">
            <label>Nama Sekdes
                <input
                    name="sekdes_name"
                    value="<?= e($w['sekdes_name'] ?? '') ?>"
                    placeholder="Contoh: Bapak Ahmad"
                >
            </label>

            <label>Nomor WhatsApp Sekdes
                <input
                    name="sekdes_whatsapp"
                    value="<?= e($w['sekdes_whatsapp'] ?? '') ?>"
                    placeholder="Contoh: 081234567890"
                >
                <small>Boleh ditulis 08... atau 62... Sistem akan mengubahnya untuk wa.me.</small>
            </label>
        </div>

        <label class="checkbox-row">
            <input
                type="checkbox"
                name="aktif"
                value="1"
                <?= !empty($w['aktif']) ? 'checked' : '' ?>
            >
            Aktifkan tombol WhatsApp Sekdes setelah pengajuan berhasil
        </label>

        <div class="template-help">
            <strong>Kode template yang tersedia</strong>
            <p>
                Pelayanan:
                <code>{nama}</code>
                <code>{kode}</code>
                <code>{layanan}</code>
                <code>{keterangan}</code>
                <code>{nomor_wa}</code>
            </p>
            <p>
                Pengaduan:
                <code>{nama}</code>
                <code>{kode}</code>
                <code>{kategori}</code>
                <code>{isi}</code>
                <code>{nomor_wa}</code>
            </p>
            <p class="muted">
                Untuk menjaga privasi, template bawaan tidak memasukkan isi/keterangan lengkap.
                Jika memang diperlukan, Anda dapat menambahkan <code>{isi}</code> atau
                <code>{keterangan}</code> sendiri.
            </p>
        </div>

        <label>Template Pelayanan
            <textarea name="template_layanan" rows="9" required><?= e($w['template_layanan']) ?></textarea>
        </label>

        <label>Template Pengaduan
            <textarea name="template_pengaduan" rows="9" required><?= e($w['template_pengaduan']) ?></textarea>
        </label>

        <button class="btn btn-primary" type="submit">
            Simpan WhatsApp & Template
        </button>
    </form>
</section>

<section class="panel">
    <div class="panel-head">
        <h2>Preview Template</h2>
    </div>

    <div class="wa-preview-grid">
        <div class="wa-preview-card">
            <strong>Contoh Pelayanan</strong>
            <pre><?= e($sampleService) ?></pre>
        </div>

        <div class="wa-preview-card">
            <strong>Contoh Pengaduan</strong>
            <pre><?= e($sampleComplaint) ?></pre>
        </div>
    </div>

    <?php if ($testUrl): ?>
        <a
            class="btn btn-whatsapp-admin"
            href="<?= e($testUrl) ?>"
            target="_blank"
            rel="noopener noreferrer"
        >
            Tes Buka WhatsApp Sekdes
        </a>
    <?php endif; ?>
</section>

<?php include '../includes/footer.php'; ?>
