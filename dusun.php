<?php
$pageTitle = 'Dusun';
$activePage = 'dusun';
$basePath = '';
require_once 'config/functions.php';
$list = $conn->query("SELECT * FROM dusun WHERE aktif=1 ORDER BY urutan,nama");
include 'includes/header.php';

function public_stat($value): ?int {
    if ($value === null || $value === '') return null;
    $n = (int)$value;
    return $n > 0 ? $n : null;
}
?>
<main>
<?php
$heroKey = 'dusun';
$heroLabel = 'Wilayah Desa';
$heroTitle = 'Dusun';
$heroDescription = 'Profil dan data kependudukan enam dusun di Desa Kedungkumpul.';
include 'includes/page-hero.php';
?>
<section class="section section-soft"><div class="container"><div class="section-heading reveal"><div><p class="eyebrow dark">Profil Wilayah</p><h2>Enam Dusun Kedungkumpul</h2><p class="section-subtitle">Data penduduk ditampilkan berdasarkan isian masing-masing Kepala Dusun/Kasun.</p></div></div>
<div class="village-card-grid">
<?php while($d=$list->fetch_assoc()):
    $total=public_stat($d['jumlah_penduduk']??null);$l=public_stat($d['jumlah_laki_laki']??null);$p=public_stat($d['jumlah_perempuan']??null);$kk=public_stat($d['jumlah_kk']??null);
?>
<a class="village-card reveal" href="dusun-detail.php?slug=<?= urlencode($d['slug']) ?>">
<div class="village-card-image" <?= !empty($d['gambar'])?'style="background-image:url(\''.e($d['gambar']).'\')"':'' ?>></div><div class="village-card-overlay"></div>
<div class="village-card-content"><span>Profil Dusun</span><h3><?= e($d['nama']) ?></h3><p><?= e($d['ringkasan']??'') ?></p>
<div class="dusun-list-stats">
<span><strong <?= $total!==null?'class="count-up" data-count="'.$total.'"':'' ?>><?= $total!==null?'0':'—' ?></strong>Total Penduduk</span>
<span><strong <?= $l!==null?'class="count-up" data-count="'.$l.'"':'' ?>><?= $l!==null?'0':'—' ?></strong>Laki-laki</span>
<span><strong <?= $p!==null?'class="count-up" data-count="'.$p.'"':'' ?>><?= $p!==null?'0':'—' ?></strong>Perempuan</span>
<span><strong <?= $kk!==null?'class="count-up" data-count="'.$kk.'"':'' ?>><?= $kk!==null?'0':'—' ?></strong>KK</span>
</div><strong>Lihat profil lengkap →</strong></div></a>
<?php endwhile; ?>
</div></div></section></main>
<?php include 'includes/footer.php'; ?>
