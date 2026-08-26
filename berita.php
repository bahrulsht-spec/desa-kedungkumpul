<?php
$pageTitle='Berita'; $activePage='berita'; $basePath=''; include 'includes/header.php';
$list=$conn->query("SELECT * FROM berita WHERE status='publish' ORDER BY COALESCE(published_at,created_at) DESC");
?>
<main>
<?php
$heroKey = 'berita';
$heroLabel = 'Informasi Desa';
$heroTitle = 'Berita Kedungkumpul';
$heroDescription = 'Kabar kegiatan, pembangunan, pelayanan, dan masyarakat.';
include 'includes/page-hero.php';
?>
<section class="section"><div class="container card-grid three">
<?php if($list->num_rows===0): ?><div class="empty-state">Belum ada berita yang dipublikasikan.</div><?php else: while($n=$list->fetch_assoc()): ?><article class="news-card"><div class="news-thumb" <?= $n['gambar']?'style="background:url('.e($n['gambar']).') center/cover"':'' ?>><span><?= e($n['lokasi_nama'] ?: 'Berita') ?></span></div><div class="news-body"><small><?= date('d-m-Y',strtotime($n['published_at'] ?: $n['created_at'])) ?></small><h3><?= e($n['judul']) ?></h3><p><?= e($n['ringkasan'] ?: excerpt($n['isi'])) ?></p><a href="detail/berita.php?slug=<?= urlencode($n['slug']) ?>">Baca selengkapnya →</a></div></article><?php endwhile; endif; ?>
</div></section></main><?php include 'includes/footer.php'; ?>
