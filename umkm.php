<?php
$pageTitle='UMKM'; $activePage='umkm'; $basePath=''; include 'includes/header.php';
$list=$conn->query("SELECT u.*,d.nama nama_dusun FROM umkm u LEFT JOIN dusun d ON d.id=u.dusun_id WHERE u.aktif=1 ORDER BY u.unggulan DESC,u.nama");
?>
<main>
<?php
$heroKey = 'umkm';
$heroLabel = 'Ekonomi Lokal';
$heroTitle = 'UMKM Kedungkumpul';
$heroDescription = 'Produk, usaha warga, kontak, dan lokasi UMKM.';
include 'includes/page-hero.php';
?>
<section class="section"><div class="container card-grid three"><?php if($list->num_rows===0): ?><div class="empty-state">Belum ada UMKM.</div><?php else: while($u=$list->fetch_assoc()): ?><article class="product-card"><div class="product-image" <?= $u['gambar']?'style="background:url('.e($u['gambar']).') center/cover"':'' ?>><span><?= e($u['kategori'] ?: 'UMKM') ?></span></div><div class="product-body"><small><?= e($u['nama_dusun'] ?: 'Desa Kedungkumpul') ?></small><h3><?= e($u['nama']) ?></h3><p><?= e(excerpt($u['deskripsi'] ?? '')) ?></p><?php if($u['alamat']): ?><p class="location-small">📍 <?= e(excerpt($u['alamat'],70)) ?></p><?php endif; ?><a class="text-link" href="detail/umkm.php?slug=<?= urlencode($u['slug']) ?>">Lihat detail →</a></div></article><?php endwhile; endif; ?></div></section></main><?php include 'includes/footer.php'; ?>
