<?php
$pageTitle = 'Kontak';
$activePage = 'kontak';
$basePath = '';

include 'includes/header.php';

$map = map_embed_url(
    $siteSettings['latitude'] ?? null,
    $siteSettings['longitude'] ?? null
);
?>
<main>
    <?php
    $heroKey = 'kontak';
    $heroLabel = 'Hubungi Kami';
    $heroTitle = 'Kontak Pemerintah Desa';
    $heroDescription = 'Alamat, nomor layanan, media sosial, jam pelayanan, dan lokasi kantor desa.';
    include 'includes/page-hero.php';
    ?>

    <section class="section">
        <div class="container contact-grid">
            <div class="contact-card">
                <span>Alamat</span>
                <h3>Kantor <?= e($siteSettings['nama_desa'] ?? 'Desa Kedungkumpul') ?></h3>
                <p><?= nl2br(e($siteSettings['alamat'] ?? '-')) ?></p>
            </div>

            <div class="contact-card">
                <span>Telepon / WhatsApp</span>
                <h3><?= e($siteSettings['telepon'] ?: ($siteSettings['whatsapp'] ?: '-')) ?></h3>
                <p><?= e($siteSettings['email'] ?? '') ?></p>
            </div>

            <div class="contact-card">
                <span>Jam Pelayanan</span>
                <h3>Kantor Desa</h3>
                <p><?= nl2br(e($siteSettings['jam_pelayanan'] ?? '-')) ?></p>
            </div>
        </div>
    </section>

    <section class="section section-soft">
        <div class="container">
            <div class="social-links">
                <?php if ($siteSettings['instagram']): ?>
                    <a href="<?= e($siteSettings['instagram']) ?>" target="_blank" rel="noopener">Instagram</a>
                <?php endif; ?>
                <?php if ($siteSettings['facebook']): ?>
                    <a href="<?= e($siteSettings['facebook']) ?>" target="_blank" rel="noopener">Facebook</a>
                <?php endif; ?>
                <?php if ($siteSettings['youtube']): ?>
                    <a href="<?= e($siteSettings['youtube']) ?>" target="_blank" rel="noopener">YouTube</a>
                <?php endif; ?>
            </div>

            <?php if ($map): ?>
                <iframe class="map-frame" src="<?= e($map) ?>" loading="lazy"></iframe>
            <?php else: ?>
                <div class="map-placeholder">
                    <p class="eyebrow dark">Lokasi Kantor</p>
                    <h2>Koordinat belum diisi.</h2>
                    <p>Isi latitude dan longitude melalui Admin → Kontak & Identitas.</p>
                </div>
            <?php endif; ?>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>
