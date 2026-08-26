<?php
$logo = $siteSettings['logo'] ?? null;
$logoSrc = $logo ? $basePath . $logo : $basePath . 'assets/img/logo-kedungkumpul.png';
?>
<header class="site-header" id="siteHeader">
    <div class="container nav-wrap">
        <a class="brand" href="<?= $basePath ?>index.php">
            <img src="<?= e($logoSrc) ?>" alt="Logo <?= e($siteSettings['nama_desa'] ?? 'Desa Kedungkumpul') ?>" class="brand-logo">
            <span class="brand-text">
                <strong><?= e($siteSettings['nama_desa'] ?? 'Desa Kedungkumpul') ?></strong>
                <small>Kecamatan <?= e($siteSettings['kecamatan'] ?? 'Sarirejo') ?> • Kabupaten <?= e($siteSettings['kabupaten'] ?? 'Lamongan') ?></small>
            </span>
        </a>
        <button class="menu-toggle" id="menuToggle" aria-label="Buka menu" aria-expanded="false"><span></span><span></span><span></span></button>
        <nav class="main-nav" id="mainNav">
            <a class="<?= $activePage==='home'?'active':'' ?>" href="<?= $basePath ?>index.php">Home</a>
            <a class="<?= $activePage==='berita'?'active':'' ?>" href="<?= $basePath ?>berita.php">Berita</a>
            <a class="<?= $activePage==='dusun'?'active':'' ?>" href="<?= $basePath ?>dusun.php">Dusun</a>
            <a class="<?= $activePage==='umkm'?'active':'' ?>" href="<?= $basePath ?>umkm.php">UMKM</a>
            <a class="<?= in_array($activePage,['pelayanan','pengaduan'])?'active':'' ?>" href="<?= $basePath ?>pelayanan.php">Pelayanan & Pengaduan</a>
            <a class="<?= $activePage==='kontak'?'active':'' ?>" href="<?= $basePath ?>kontak.php">Kontak</a>
        </nav>
    </div>
</header>
