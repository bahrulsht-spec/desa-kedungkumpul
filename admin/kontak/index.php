<?php
require_once '../../config/functions.php';
require_admin_relative('../login.php');
require_editor();

$adminPageTitle = 'Kontak & Identitas';
$adminActive = 'kontak';
$adminBase = '../../';
$s = get_site_settings($conn);
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    try {
        $currentLogo = $s['logo'] ?? null;
        if (!empty($_POST['hapus_logo']) && $currentLogo) {
            delete_uploaded_file($currentLogo);
            $currentLogo = null;
        }
        $logo = upload_image($_FILES['logo'] ?? [], 'site', $currentLogo);

        $fields = [
            'nama_desa','kecamatan','kabupaten','provinsi',
            'alamat','telepon','whatsapp','email',
            'instagram','facebook','youtube',
            'jam_pelayanan','footer_text','footer_tagline',
            'website_url','seo_description','latitude','longitude'
        ];

        $v = [];
        foreach ($fields as $field) {
            $v[$field] = trim((string)($_POST[$field] ?? ''));
        }

        if ($v['email'] !== '' && !filter_var($v['email'], FILTER_VALIDATE_EMAIL)) {
            throw new RuntimeException('Alamat email tidak valid.');
        }

        $lat = $v['latitude'] !== '' ? $v['latitude'] : null;
        $lng = $v['longitude'] !== '' ? $v['longitude'] : null;

        if (($lat !== null || $lng !== null) && map_embed_url($lat, $lng) === null) {
            throw new RuntimeException('Latitude atau longitude tidak valid.');
        }

        $stmt = $conn->prepare(
            "UPDATE site_settings SET
                nama_desa=?,kecamatan=?,kabupaten=?,provinsi=?,logo=?,
                alamat=?,telepon=?,whatsapp=?,email=?,
                instagram=?,facebook=?,youtube=?,
                jam_pelayanan=?,footer_text=?,footer_tagline=?,
                website_url=?,seo_description=?,latitude=?,longitude=?
             WHERE id=1"
        );

        $stmt->bind_param(
            str_repeat('s', 19),
            $v['nama_desa'],$v['kecamatan'],$v['kabupaten'],$v['provinsi'],$logo,
            $v['alamat'],$v['telepon'],$v['whatsapp'],$v['email'],
            $v['instagram'],$v['facebook'],$v['youtube'],
            $v['jam_pelayanan'],$v['footer_text'],$v['footer_tagline'],
            $v['website_url'],$v['seo_description'],$lat,$lng
        );

        $stmt->execute();
        audit_log($conn, 'update', 'site_settings', 1, 'Memperbarui kontak dan identitas website');
        flash('success', 'Kontak dan identitas website berhasil diperbarui.');
        redirect('index.php');
    } catch (Throwable $e) {
        error_log('[Admin Kontak] ' . $e->getMessage());
        $error = 'Data tidak dapat disimpan. Silakan periksa kembali isian dan file upload.';
    }
}

include '../includes/header.php';
?>
<?php if ($error): ?>
    <div class="alert alert-error"><?= e($error) ?></div>
<?php endif; ?>

<section class="panel">
    <form class="form-grid" method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>

        <h2>Identitas Desa & Navbar</h2>

        <div class="form-grid two">
            <label>Nama Desa
                <input name="nama_desa" value="<?= e($s['nama_desa'] ?? '') ?>" required>
            </label>

            <label>Logo Desa
                <input type="file" name="logo" accept="image/jpeg,image/png,image/webp">
                <?php if (!empty($s['logo'])): ?>
                    <img class="preview-logo" src="../../<?= e($s['logo']) ?>" alt="Logo saat ini">
                    <label class="delete-file-option"><input type="checkbox" name="hapus_logo" value="1"> Hapus logo upload saat ini (kembali ke logo bawaan)</label>
                <?php endif; ?>
            </label>

            <label>Kecamatan
                <input name="kecamatan" value="<?= e($s['kecamatan'] ?? '') ?>">
            </label>

            <label>Kabupaten
                <input name="kabupaten" value="<?= e($s['kabupaten'] ?? '') ?>">
            </label>

            <label>Provinsi
                <input name="provinsi" value="<?= e($s['provinsi'] ?? '') ?>">
            </label>

            <label>URL Website Resmi
                <input name="website_url" placeholder="https://desaanda.id" value="<?= e($s['website_url'] ?? '') ?>">
            </label>
        </div>

        <h2>Kontak</h2>

        <label>Alamat Kantor
            <textarea name="alamat" rows="4"><?= e($s['alamat'] ?? '') ?></textarea>
        </label>

        <div class="form-grid two">
            <label>Telepon
                <input name="telepon" value="<?= e($s['telepon'] ?? '') ?>">
            </label>

            <label>WhatsApp
                <input name="whatsapp" value="<?= e($s['whatsapp'] ?? '') ?>">
            </label>

            <label>Email
                <input type="email" name="email" value="<?= e($s['email'] ?? '') ?>">
            </label>

            <label>Instagram URL
                <input name="instagram" value="<?= e($s['instagram'] ?? '') ?>">
            </label>

            <label>Facebook URL
                <input name="facebook" value="<?= e($s['facebook'] ?? '') ?>">
            </label>

            <label>YouTube URL
                <input name="youtube" value="<?= e($s['youtube'] ?? '') ?>">
            </label>
        </div>

        <label>Jam Pelayanan
            <textarea name="jam_pelayanan" rows="3"><?= e($s['jam_pelayanan'] ?? '') ?></textarea>
        </label>

        <h2>Footer & SEO</h2>

        <label>Teks Footer
            <textarea name="footer_text" rows="3"><?= e($s['footer_text'] ?? '') ?></textarea>
        </label>

        <label>Tagline Footer
            <input name="footer_tagline" value="<?= e($s['footer_tagline'] ?? '') ?>">
        </label>

        <label>Deskripsi Google / SEO
            <textarea name="seo_description" rows="3" maxlength="255"><?= e($s['seo_description'] ?? '') ?></textarea>
        </label>

        <h2>Lokasi Kantor Desa</h2>

        <div class="form-grid two">
            <label>Latitude
                <input name="latitude" value="<?= e($s['latitude'] ?? '') ?>">
            </label>
            <label>Longitude
                <input name="longitude" value="<?= e($s['longitude'] ?? '') ?>">
            </label>
        </div>

        <p class="muted">Koordinat ini digunakan untuk menampilkan Google Maps di halaman Kontak.</p>

        <button class="btn btn-primary" type="submit">Simpan Kontak & Identitas</button>
    </form>
</section>

<?php include '../includes/footer.php'; ?>
