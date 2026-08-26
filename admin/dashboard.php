<?php
require_once '../config/functions.php';require_admin_relative('login.php');$adminPageTitle='Dashboard';$adminActive='dashboard';$adminBase='../';
$counts=[
'berita'=>(int)$conn->query("SELECT COUNT(*) c FROM berita")->fetch_assoc()['c'],
'dusun'=>(int)$conn->query("SELECT COUNT(*) c FROM dusun WHERE aktif=1")->fetch_assoc()['c'],
'umkm'=>(int)$conn->query("SELECT COUNT(*) c FROM umkm WHERE aktif=1")->fetch_assoc()['c'],
'aparatur'=>(int)$conn->query("SELECT COUNT(*) c FROM aparatur WHERE aktif=1")->fetch_assoc()['c'],
'layanan'=>(int)$conn->query("SELECT COUNT(*) c FROM pengajuan_layanan WHERE status='baru'")->fetch_assoc()['c'],
'pengaduan'=>(int)$conn->query("SELECT COUNT(*) c FROM pengaduan WHERE status='baru'")->fetch_assoc()['c']];
include 'includes/header.php'; ?>
<div class="stats-grid six"><div class="stat-card"><span>Berita</span><strong><?= $counts['berita'] ?></strong></div><div class="stat-card"><span>Dusun</span><strong><?= $counts['dusun'] ?></strong></div><div class="stat-card"><span>UMKM</span><strong><?= $counts['umkm'] ?></strong></div><div class="stat-card"><span>Aparatur</span><strong><?= $counts['aparatur'] ?></strong></div><div class="stat-card"><span>Layanan Baru</span><strong><?= $counts['layanan'] ?></strong></div><div class="stat-card"><span>Pengaduan Baru</span><strong><?= $counts['pengaduan'] ?></strong></div></div>
<section class="panel"><div class="panel-head"><h2>Mulai mengelola website</h2></div><div class="admin-shortcuts"><a href="home/index.php"><strong>Edit Home</strong><span>Hero video, judul, tombol, pengantar.</span></a><a href="dusun/index.php"><strong>Profil Dusun</strong><span>Data, potensi, fasilitas, lokasi.</span></a><a href="aparatur/index.php"><strong>Aparatur</strong><span>Perangkat desa dan perangkat tiap dusun.</span></a><a href="umkm/index.php"><strong>UMKM</strong><span>Produk, kontak, dusun, titik Maps.</span></a><a href="kontak/index.php"><strong>Kontak</strong><span>Logo, alamat, WA, media sosial, Maps.</span></a></div></section>
<?php include 'includes/footer.php'; ?>
