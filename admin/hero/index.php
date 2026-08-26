<?php
require_once '../../config/functions.php';
require_admin_relative('../login.php');
require_editor();

ensure_page_hero_settings_table($conn);

$adminPageTitle = 'Hero Halaman';
$adminActive = 'hero';
$adminBase = '../../';
$error = null;

$home = get_home_settings($conn);

$pageNames = [
    'berita' => 'Berita',
    'dusun' => 'Dusun',
    'umkm' => 'UMKM',
    'pelayanan_pengaduan' => 'Pelayanan & Pengaduan',
    'kontak' => 'Kontak',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $target = trim((string)($_POST['target'] ?? ''));

    try {
        if ($target === 'home') {
            $currentVideo = $home['hero_video'] ?? null;
            $currentImage = $home['hero_image'] ?? null;

            if (!empty($_POST['hapus_video']) && $currentVideo) {
                delete_uploaded_file($currentVideo);
                $currentVideo = null;
            }

            if (!empty($_POST['hapus_image']) && $currentImage) {
                delete_uploaded_file($currentImage);
                $currentImage = null;
            }

            $video = upload_video(
                $_FILES['hero_video'] ?? [],
                'home',
                $currentVideo
            );

            $image = upload_image(
                $_FILES['hero_image'] ?? [],
                'home',
                $currentImage
            );

            $stmt = $conn->prepare(
                "UPDATE home_settings
                 SET hero_video=?,hero_image=?
                 WHERE id=1"
            );
            $stmt->bind_param('ss', $video, $image);
            $stmt->execute();

            audit_log(
                $conn,
                'update',
                'hero',
                1,
                'Mengubah media hero Home'
            );

            flash('success', 'Hero Home berhasil diperbarui.');
            redirect('index.php');
        }

        if (!isset($pageNames[$target])) {
            throw new RuntimeException('Halaman hero tidak valid.');
        }

        $current = get_page_hero_setting($conn, $target);
        $currentImage = $current['image'] ?? null;

        if (!empty($_POST['hapus_image']) && $currentImage) {
            delete_uploaded_file($currentImage);
            $currentImage = null;
        }

        $image = upload_image(
            $_FILES['hero_image'] ?? [],
            'hero',
            $currentImage
        );

        $stmt = $conn->prepare(
            "UPDATE page_hero_settings
             SET image=?
             WHERE page_key=?"
        );
        $stmt->bind_param('ss', $image, $target);
        $stmt->execute();

        audit_log(
            $conn,
            'update',
            'hero',
            null,
            'Mengubah hero ' . $pageNames[$target]
        );

        flash(
            'success',
            'Hero ' . $pageNames[$target] . ' berhasil diperbarui.'
        );

        redirect('index.php');

    } catch (Throwable $e) {
        error_log('[Admin Hero] ' . $e->getMessage());
        $error = $e->getMessage();
    }
}

$home = get_home_settings($conn);
$pageHeroes = [];

foreach ($pageNames as $key => $name) {
    $pageHeroes[$key] = get_page_hero_setting($conn, $key);
}

include '../includes/header.php';
?>

<?php if ($error): ?>
    <div class="alert alert-error"><?= e($error) ?></div>
<?php endif; ?>

<section class="panel">
    <div class="panel-head">
        <div>
            <h2>Upload Hero Website</h2>
            <p class="muted">
                Ganti foto/video hero tanpa membuka VS Code.
                Foto disarankan horizontal minimal 1600 × 700 px.
            </p>
        </div>
        <a class="btn btn-light" href="../../index.php" target="_blank" rel="noopener">
            Preview Website ↗
        </a>
    </div>
</section>

<section class="hero-admin-grid">

    <!-- HOME -->
    <article class="panel hero-admin-card">
        <div class="hero-admin-card-head">
            <div>
                <span class="hero-page-number">01</span>
                <h2>Home</h2>
                <p>Video hero dan poster/foto fallback.</p>
            </div>
            <a class="btn btn-light" href="../../index.php" target="_blank">Lihat</a>
        </div>

        <?php if (!empty($home['hero_image'])): ?>
            <img
                class="hero-admin-preview"
                src="../../<?= e($home['hero_image']) ?>"
                alt="Hero Home"
            >
        <?php else: ?>
            <div class="hero-admin-empty">Poster Home belum di-upload</div>
        <?php endif; ?>

        <form class="form-grid" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <input type="hidden" name="target" value="home">

            <label>Video Hero Home
                <input type="file" name="hero_video" accept="video/mp4,video/webm">
                <small>MP4/WEBM, maksimal 50 MB.</small>
            </label>

            <?php if (!empty($home['hero_video'])): ?>
                <label class="delete-file-option">
                    <input type="checkbox" name="hapus_video" value="1">
                    Hapus video Home saat ini
                </label>
            <?php endif; ?>

            <label>Poster / Foto Hero Home
                <input type="file" name="hero_image" accept="image/jpeg,image/png,image/webp">
                <small>JPG/PNG/WEBP, maksimal 5 MB.</small>
            </label>

            <?php if (!empty($home['hero_image'])): ?>
                <label class="delete-file-option">
                    <input type="checkbox" name="hapus_image" value="1">
                    Hapus poster Home saat ini
                </label>
            <?php endif; ?>

            <button class="btn btn-primary" type="submit">
                Simpan Hero Home
            </button>
        </form>
    </article>

    <?php
    $number = 2;
    $previewUrls = [
        'berita' => '../../berita.php',
        'dusun' => '../../dusun.php',
        'umkm' => '../../umkm.php',
        'pelayanan_pengaduan' => '../../pelayanan.php',
        'kontak' => '../../kontak.php',
    ];
    ?>

    <?php foreach ($pageNames as $key => $name): ?>
        <?php $setting = $pageHeroes[$key]; ?>

        <article class="panel hero-admin-card">
            <div class="hero-admin-card-head">
                <div>
                    <span class="hero-page-number"><?= str_pad((string)$number++, 2, '0', STR_PAD_LEFT) ?></span>
                    <h2><?= e($name) ?></h2>

                    <?php if ($key === 'pelayanan_pengaduan'): ?>
                        <p>Satu foto digunakan pada halaman Pelayanan dan Pengaduan.</p>
                    <?php else: ?>
                        <p>Background hero halaman <?= e($name) ?>.</p>
                    <?php endif; ?>
                </div>

                <a
                    class="btn btn-light"
                    href="<?= e($previewUrls[$key]) ?>"
                    target="_blank"
                    rel="noopener"
                >
                    Lihat
                </a>
            </div>

            <?php if (!empty($setting['image'])): ?>
                <img
                    class="hero-admin-preview"
                    src="../../<?= e($setting['image']) ?>"
                    alt="Hero <?= e($name) ?>"
                >
            <?php else: ?>
                <div class="hero-admin-empty">
                    Belum ada foto hero. Website memakai background hijau.
                </div>
            <?php endif; ?>

            <form class="form-grid" method="post" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <input type="hidden" name="target" value="<?= e($key) ?>">

                <label>Upload Foto Hero
                    <input
                        type="file"
                        name="hero_image"
                        accept="image/jpeg,image/png,image/webp"
                    >
                    <small>JPG/PNG/WEBP, maksimal 5 MB.</small>
                </label>

                <?php if (!empty($setting['image'])): ?>
                    <label class="delete-file-option">
                        <input type="checkbox" name="hapus_image" value="1">
                        Hapus foto hero saat ini
                    </label>
                <?php endif; ?>

                <button class="btn btn-primary" type="submit">
                    Simpan Hero <?= e($name) ?>
                </button>
            </form>
        </article>
    <?php endforeach; ?>

</section>

<?php include '../includes/footer.php'; ?>
