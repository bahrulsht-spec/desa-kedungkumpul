<footer class="footer">
    <div class="container footer-grid">
        <div>
            <div class="footer-brand"><?= e($siteSettings['nama_desa'] ?? 'Desa Kedungkumpul') ?></div>
            <p><?= e($siteSettings['footer_text'] ?? 'Portal informasi dan pelayanan desa.') ?></p>
        </div>

        <div>
            <h4>Navigasi</h4>
            <a href="<?= $basePath ?>berita.php">Berita</a>
            <a href="<?= $basePath ?>dusun.php">Dusun</a>
            <a href="<?= $basePath ?>umkm.php">UMKM</a>
        </div>

        <div>
            <h4>Layanan</h4>
            <a href="<?= $basePath ?>pelayanan.php">Pelayanan</a>
            <a href="<?= $basePath ?>pengaduan.php">Pengaduan</a>
            <a href="<?= $basePath ?>cek-status.php">Cek Status</a>
            <a href="<?= $basePath ?>privasi.php">Kebijakan Privasi</a>
        </div>

        <div>
            <h4>Kontak</h4>
            <p>
                <?= nl2br(e($siteSettings['alamat'] ?? '')) ?>
                <?php if (!empty($siteSettings['telepon'])): ?>
                    <br><?= e($siteSettings['telepon']) ?>
                <?php endif; ?>
            </p>
        </div>
    </div>

    <div class="container footer-bottom">
        <span>&copy; <?= date('Y') ?> <?= e($siteSettings['nama_desa'] ?? 'Desa Kedungkumpul') ?>.</span>
        <span><?= e($siteSettings['footer_tagline'] ?? 'Digital • Informatif • Transparan') ?></span>
    </div>
</footer>

<?php $scriptVersion = @filemtime(__DIR__ . '/../assets/js/script.js') ?: time(); ?>
<script src="<?= $basePath ?>assets/js/script.js?v=<?= (int)$scriptVersion ?>"></script>
</body>
</html>
