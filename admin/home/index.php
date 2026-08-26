<?php
require_once '../../config/functions.php';
require_admin_relative('../login.php');
require_editor();

$adminPageTitle = 'Edit Home';
$adminActive = 'home';
$adminBase = '../../';
$h = get_home_settings($conn);
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    try {
        $currentVideo = $h['hero_video'] ?? null;
        $currentImage = $h['hero_image'] ?? null;

        if (!empty($_POST['hapus_hero_video']) && $currentVideo) {
            delete_uploaded_file($currentVideo);
            $currentVideo = null;
        }
        if (!empty($_POST['hapus_hero_image']) && $currentImage) {
            delete_uploaded_file($currentImage);
            $currentImage = null;
        }

        $video = upload_video($_FILES['hero_video'] ?? [], 'home', $currentVideo);
        $image = upload_image($_FILES['hero_image'] ?? [], 'home', $currentImage);

        $fields = [
            'hero_label','hero_title','hero_subtitle',
            'button_primary_label','button_primary_link',
            'button_secondary_label','button_secondary_link',
            'intro_label','intro_title','intro_text',
            'feature_label','feature_title','feature_text',
            'banner_label','banner_title',
            'news_label','news_title',
            'dusun_label','dusun_title',
            'aparatur_label','aparatur_title',
            'umkm_label','umkm_title',
            'service_label','service_title'
        ];

        $v = [];
        foreach ($fields as $field) {
            $v[$field] = trim((string)($_POST[$field] ?? ''));
        }

        $v['button_primary_link'] = safe_internal_link($v['button_primary_link'], 'pelayanan.php');
        $v['button_secondary_link'] = safe_internal_link($v['button_secondary_link'], 'pengaduan.php');

        $stmt = $conn->prepare(
            "UPDATE home_settings SET
                hero_label=?,hero_title=?,hero_subtitle=?,hero_video=?,hero_image=?,
                button_primary_label=?,button_primary_link=?,
                button_secondary_label=?,button_secondary_link=?,
                intro_label=?,intro_title=?,intro_text=?,
                feature_label=?,feature_title=?,feature_text=?,
                banner_label=?,banner_title=?,
                news_label=?,news_title=?,
                dusun_label=?,dusun_title=?,
                aparatur_label=?,aparatur_title=?,
                umkm_label=?,umkm_title=?,
                service_label=?,service_title=?
             WHERE id=1"
        );

        $stmt->bind_param(
            str_repeat('s', 27),
            $v['hero_label'],$v['hero_title'],$v['hero_subtitle'],$video,$image,
            $v['button_primary_label'],$v['button_primary_link'],
            $v['button_secondary_label'],$v['button_secondary_link'],
            $v['intro_label'],$v['intro_title'],$v['intro_text'],
            $v['feature_label'],$v['feature_title'],$v['feature_text'],
            $v['banner_label'],$v['banner_title'],
            $v['news_label'],$v['news_title'],
            $v['dusun_label'],$v['dusun_title'],
            $v['aparatur_label'],$v['aparatur_title'],
            $v['umkm_label'],$v['umkm_title'],
            $v['service_label'],$v['service_title']
        );

        $stmt->execute();
        audit_log($conn, 'update', 'home', 1, 'Memperbarui halaman Home');
        flash('success', 'Halaman Home berhasil diperbarui.');
        redirect('index.php');
    } catch (Throwable $e) {
        error_log('[Admin Home] ' . $e->getMessage());
        $error = 'Perubahan tidak dapat disimpan. Periksa data atau ukuran file yang diunggah.';
    }
}

include '../includes/header.php';
?>
<?php if ($error): ?>
    <div class="alert alert-error"><?= e($error) ?></div>
<?php endif; ?>

<section class="panel">
    <div class="panel-head">
        <h2>Hero / Tampilan Awal</h2>
        <a class="btn btn-light" href="../../index.php" target="_blank" rel="noopener">Preview Website ↗</a>
    </div>

    <form class="form-grid" method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>

        <div class="form-grid two">
            <label>Label kecil
                <input name="hero_label" value="<?= e($h['hero_label'] ?? '') ?>">
            </label>
            <label>Judul besar
                <input name="hero_title" value="<?= e($h['hero_title'] ?? '') ?>">
            </label>
        </div>

        <label>Deskripsi Hero
            <textarea name="hero_subtitle" rows="4"><?= e($h['hero_subtitle'] ?? '') ?></textarea>
        </label>

        <div class="form-grid two">
            <label>Upload Video Hero (MP4/WEBM maks 50 MB)
                <input type="file" name="hero_video" accept="video/mp4,video/webm">
                <small><?= e($h['hero_video'] ?? 'Belum upload') ?></small>
                <?php if (!empty($h['hero_video'])): ?>
                    <label class="delete-file-option"><input type="checkbox" name="hapus_hero_video" value="1"> Hapus video saat ini</label>
                <?php endif; ?>
            </label>

            <label>Poster / Foto Hero
                <input type="file" name="hero_image" accept="image/jpeg,image/png,image/webp">
                <small><?= e($h['hero_image'] ?? 'Belum upload') ?></small>
                <?php if (!empty($h['hero_image'])): ?>
                    <img class="preview-image" src="../../<?= e($h['hero_image']) ?>" alt="Poster saat ini">
                    <label class="delete-file-option"><input type="checkbox" name="hapus_hero_image" value="1"> Hapus foto saat ini</label>
                <?php endif; ?>
            </label>
        </div>

        <div class="form-grid two">
            <label>Tombol Utama
                <input name="button_primary_label" value="<?= e($h['button_primary_label'] ?? '') ?>">
            </label>
            <label>Link Tombol Utama
                <input name="button_primary_link" value="<?= e($h['button_primary_link'] ?? '') ?>">
            </label>
            <label>Tombol Kedua
                <input name="button_secondary_label" value="<?= e($h['button_secondary_label'] ?? '') ?>">
            </label>
            <label>Link Tombol Kedua
                <input name="button_secondary_link" value="<?= e($h['button_secondary_link'] ?? '') ?>">
            </label>
        </div>

        <hr>

        <h2>Pengantar</h2>
        <div class="form-grid two">
            <label>Label Pengantar
                <input name="intro_label" value="<?= e($h['intro_label'] ?? '') ?>">
            </label>
            <label>Judul Pengantar
                <input name="intro_title" value="<?= e($h['intro_title'] ?? '') ?>">
            </label>
        </div>
        <label>Isi Pengantar
            <textarea name="intro_text" rows="6"><?= e($h['intro_text'] ?? '') ?></textarea>
        </label>

        <hr>

        <h2>Panel Statistik</h2>
        <div class="form-grid two">
            <label>Label Panel
                <input name="feature_label" value="<?= e($h['feature_label'] ?? '') ?>">
            </label>
            <label>Judul Panel
                <input name="feature_title" value="<?= e($h['feature_title'] ?? '') ?>">
            </label>
        </div>
        <label>Deskripsi Panel
            <textarea name="feature_text" rows="3"><?= e($h['feature_text'] ?? '') ?></textarea>
        </label>

        <hr>

        <h2>Judul Section Home</h2>
        <div class="form-grid two">
            <label>Label Banner Dusun
                <input name="banner_label" value="<?= e($h['banner_label'] ?? '') ?>">
            </label>
            <label>Judul Banner Dusun
                <input name="banner_title" value="<?= e($h['banner_title'] ?? '') ?>">
            </label>

            <label>Label Berita
                <input name="news_label" value="<?= e($h['news_label'] ?? '') ?>">
            </label>
            <label>Judul Berita
                <input name="news_title" value="<?= e($h['news_title'] ?? '') ?>">
            </label>

            <label>Label Dusun
                <input name="dusun_label" value="<?= e($h['dusun_label'] ?? '') ?>">
            </label>
            <label>Judul Dusun
                <input name="dusun_title" value="<?= e($h['dusun_title'] ?? '') ?>">
            </label>

            <label>Label Aparatur
                <input name="aparatur_label" value="<?= e($h['aparatur_label'] ?? '') ?>">
            </label>
            <label>Judul Aparatur
                <input name="aparatur_title" value="<?= e($h['aparatur_title'] ?? '') ?>">
            </label>

            <label>Label UMKM
                <input name="umkm_label" value="<?= e($h['umkm_label'] ?? '') ?>">
            </label>
            <label>Judul UMKM
                <input name="umkm_title" value="<?= e($h['umkm_title'] ?? '') ?>">
            </label>

            <label>Label Pelayanan
                <input name="service_label" value="<?= e($h['service_label'] ?? '') ?>">
            </label>
            <label>Judul Pelayanan
                <input name="service_title" value="<?= e($h['service_title'] ?? '') ?>">
            </label>
        </div>

        <button class="btn btn-primary" type="submit">Simpan Semua Perubahan Home</button>
    </form>
</section>

<?php include '../includes/footer.php'; ?>
