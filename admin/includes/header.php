<?php
if (!isset($adminPageTitle)) $adminPageTitle = 'Dashboard';
if (!isset($adminActive)) $adminActive = '';

$siteAdmin = get_site_settings($conn);
$adminLogo = !empty($siteAdmin['logo'])
    ? $adminBase . $siteAdmin['logo']
    : $adminBase . 'assets/img/logo-kedungkumpul.png';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <title><?= e($adminPageTitle) ?> | Admin Kedungkumpul</title>
    <link rel="stylesheet" href="<?= $adminBase ?>assets/css/admin.css">
</head>
<body>
<div class="admin-shell">
    <aside class="sidebar">
        <div class="admin-brand">
            <img src="<?= e($adminLogo) ?>" alt="Logo">
            <div>
                <strong>Dashboard Desa</strong>
                <small><?= e($siteAdmin['nama_desa'] ?? 'Kedungkumpul') ?></small>
            </div>
        </div>

        <nav class="admin-menu">
            <a class="<?= $adminActive==='dashboard'?'active':'' ?>" href="<?= $adminBase ?>admin/dashboard.php">Dashboard</a>
            <?php if (!is_pejabat()): ?>
            <a class="<?= $adminActive==='home'?'active':'' ?>" href="<?= $adminBase ?>admin/home/index.php">Edit Home</a>
            <a class="<?= $adminActive==='hero'?'active':'' ?>" href="<?= $adminBase ?>admin/hero/index.php">Hero Halaman</a>
            <a class="<?= $adminActive==='berita'?'active':'' ?>" href="<?= $adminBase ?>admin/berita/index.php">Berita</a>
            <a class="<?= $adminActive==='dusun'?'active':'' ?>" href="<?= $adminBase ?>admin/dusun/index.php">Dusun</a>
            <a class="<?= $adminActive==='aparatur'?'active':'' ?>" href="<?= $adminBase ?>admin/aparatur/index.php">Aparatur</a>
            <a class="<?= $adminActive==='umkm'?'active':'' ?>" href="<?= $adminBase ?>admin/umkm/index.php">UMKM</a>
            <a class="<?= $adminActive==='layanan'?'active':'' ?>" href="<?= $adminBase ?>admin/layanan/index.php">Pelayanan</a>
            <a class="<?= $adminActive==='pengaduan'?'active':'' ?>" href="<?= $adminBase ?>admin/pengaduan/index.php">Pengaduan</a>
            <a class="<?= $adminActive==='kontak'?'active':'' ?>" href="<?= $adminBase ?>admin/kontak/index.php">Kontak & Identitas</a>
            <a class="<?= $adminActive==='media'?'active':'' ?>" href="<?= $adminBase ?>admin/media/index.php">Media Upload</a>
            <?php endif; ?>

            <?php if (is_superadmin()): ?>
                <a class="<?= $adminActive==='akun'?'active':'' ?>" href="<?= $adminBase ?>admin/akun/index.php">Akun Admin</a>
                <a class="<?= $adminActive==='aktivitas'?'active':'' ?>" href="<?= $adminBase ?>admin/aktivitas/index.php">Aktivitas Admin</a>
                <a class="<?= $adminActive==='notifikasi'?'active':'' ?>" href="<?= $adminBase ?>admin/notifikasi/index.php">WhatsApp Sekdes</a>
                <a class="<?= $adminActive==='keamanan'?'active':'' ?>" href="<?= $adminBase ?>admin/keamanan/index.php">Keamanan Data</a>
            <?php endif; ?>

            <a class="<?= $adminActive==='profil'?'active':'' ?>" href="<?= $adminBase ?>admin/profil.php">Profil Saya</a>
            <a href="<?= $adminBase ?>index.php" target="_blank" rel="noopener">Lihat Website ↗</a>
            <a href="<?= $adminBase ?>admin/logout.php">Logout</a>
        </nav>
    </aside>

    <main class="admin-main">
        <header class="admin-topbar">
            <div>
                <h1><?= e($adminPageTitle) ?></h1>
                <p>Kelola konten website melalui dashboard.</p>
            </div>

            <div class="topbar-user-actions">
                <div class="user-box">
                    <strong><?= e($_SESSION['admin_nama'] ?? 'Admin') ?></strong><br>
                    <?= e($_SESSION['admin_role'] ?? 'admin') ?>
                </div>
                <a class="btn btn-logout" href="<?= $adminBase ?>admin/logout.php">Logout</a>
            </div>
        </header>

        <?php if ($m = flash('success')): ?>
            <div class="alert alert-success"><?= e($m) ?></div>
        <?php endif; ?>

        <?php if ($m = flash('error')): ?>
            <div class="alert alert-error"><?= e($m) ?></div>
        <?php endif; ?>
