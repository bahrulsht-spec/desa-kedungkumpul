<?php
$pageTitle = 'Dusun';
$activePage = 'dusun';
$basePath = '';

require_once 'config/functions.php';

$slug = trim((string)($_GET['slug'] ?? ''));
$stmt = $conn->prepare("SELECT * FROM dusun WHERE slug=? AND aktif=1 LIMIT 1");
$stmt->bind_param('s', $slug);
$stmt->execute();
$d = $stmt->get_result()->fetch_assoc();

if (!$d) {
    http_response_code(404);
    exit('Dusun tidak ditemukan.');
}

$pageTitle = $d['nama'];

$ap = $conn->prepare("SELECT * FROM aparatur WHERE dusun_id=? AND aktif=1 ORDER BY urutan,nama");
$ap->bind_param('i', $d['id']);
$ap->execute();
$perangkat = $ap->get_result();
$map = map_embed_url($d['latitude'], $d['longitude']);

function dusun_stat_value($value): ?int {
    if ($value === null || $value === '') return null;
    $n = (int)$value;
    return $n > 0 ? $n : null;
}

function dusun_counter(?int $value): string {
    if ($value === null) {
        return '<strong class="stat-empty">Belum diisi</strong>';
    }
    return '<strong class="count-up" data-count="' . $value . '">0</strong>';
}

$total = dusun_stat_value($d['jumlah_penduduk'] ?? null);
$laki = dusun_stat_value($d['jumlah_laki_laki'] ?? null);
$perempuan = dusun_stat_value($d['jumlah_perempuan'] ?? null);
$kk = dusun_stat_value($d['jumlah_kk'] ?? null);
$rt = dusun_stat_value($d['jumlah_rt'] ?? null);
$rw = dusun_stat_value($d['jumlah_rw'] ?? null);

include 'includes/header.php';
?>
<main>
    <section class="dusun-detail-hero" <?= !empty($d['gambar']) ? 'style="background:url(\'' . e($d['gambar']) . '\') center/cover"' : '' ?>>
        <div class="page-hero-overlay"></div>
        <div class="container detail-hero-content reveal">
            <a class="back-link" href="dusun.php">← Semua dusun</a>
            <p class="eyebrow">Profil Wilayah</p>
            <h1><?= e($d['nama']) ?></h1>
            <p><?= e($d['ringkasan'] ?? '') ?></p>
        </div>
    </section>

    <section class="section section-soft dusun-population-section">
        <div class="container dusun-population-layout">
            <div class="dusun-population-copy reveal">
                <p class="eyebrow dark">Data Kependudukan</p>
                <h2><?= e($d['nama']) ?></h2>
                <p>Ringkasan data wilayah berdasarkan isian profil dari Kepala Dusun/Kasun. Statistik utama dibuat lebih sederhana agar mudah dibaca masyarakat.</p>

                <div class="dusun-secondary-stats">
                    <div>
                        <span>Laki-laki</span>
                        <?= dusun_counter($laki) ?>
                        <small><?= $laki !== null ? 'Orang' : 'Belum diisi' ?></small>
                    </div>
                    <div>
                        <span>Perempuan</span>
                        <?= dusun_counter($perempuan) ?>
                        <small><?= $perempuan !== null ? 'Orang' : 'Belum diisi' ?></small>
                    </div>
                    <div>
                        <span>Jumlah KK</span>
                        <?= dusun_counter($kk) ?>
                        <small><?= $kk !== null ? 'KK' : 'Belum diisi' ?></small>
                    </div>
                </div>
            </div>

            <aside class="dusun-stat-panel reveal">
                <div class="dusun-stat-panel-head">
                    <p class="panel-kicker">DATA DUSUN</p>
                    <h3>Statistik wilayah<br><?= e($d['nama']) ?>.</h3>
                    <p>Data utama kependudukan dan pembagian wilayah dusun.</p>
                </div>

                <div class="dusun-stat-panel-line"></div>

                <div class="dusun-stat-panel-values">
                    <div class="main-stat">
                        <?= dusun_counter($total) ?>
                        <span>Penduduk</span>
                    </div>
                    <div class="main-stat">
                        <?= dusun_counter($rt) ?>
                        <span>RT</span>
                    </div>
                    <div class="main-stat">
                        <?= dusun_counter($rw) ?>
                        <span>RW</span>
                    </div>
                </div>
            </aside>
        </div>
    </section>

    <section class="section">
        <div class="container detail-grid">
            <div class="detail-main reveal">
                <p class="eyebrow dark">Tentang Dusun</p>
                <h2><?= e($d['nama']) ?></h2>
                <div class="kasun-info">
                    <span>Kepala Dusun / Kasun</span>
                    <strong><?= e($d['kepala_dusun'] ?: 'Belum diisi') ?></strong>
                </div>
                <div class="article-content"><?= nl2br(e($d['profil'] ?: 'Profil dusun belum diisi.')) ?></div>
                <?php if (!empty($d['sejarah'])): ?>
                    <h3 class="subheading">Sejarah</h3>
                    <div class="article-content"><?= nl2br(e($d['sejarah'])) ?></div>
                <?php endif; ?>
            </div>

            <aside class="detail-fact-card reveal">
                <span>Desa</span>
                <strong>Kedungkumpul</strong>
                <small>Kecamatan Sarirejo</small>
                <hr>
                <span>Wilayah</span>
                <strong><?= $rt !== null ? $rt . ' RT' : 'RT belum diisi' ?></strong>
                <small><?= $rw !== null ? $rw . ' RW' : 'RW belum diisi' ?></small>
            </aside>
        </div>
    </section>

    <section class="section section-soft">
        <div class="container">
            <div class="section-heading reveal">
                <div>
                    <p class="eyebrow dark">Perangkat Dusun</p>
                    <h2>Perangkat <?= e($d['nama']) ?></h2>
                </div>
            </div>
            <div class="apparatus-grid">
                <?php if ($perangkat->num_rows === 0): ?>
                    <div class="empty-state">Belum ada perangkat dusun yang ditambahkan.</div>
                <?php else: while ($a = $perangkat->fetch_assoc()): ?>
                    <article class="apparatus-card reveal">
                        <?php if (!empty($a['foto'])): ?>
                            <img class="apparatus-photo" src="<?= e($a['foto']) ?>" alt="<?= e($a['nama']) ?>">
                        <?php else: ?>
                            <div class="avatar-placeholder"><?= e(strtoupper(substr($a['nama'], 0, 1))) ?></div>
                        <?php endif; ?>
                        <small><?= e($a['jabatan']) ?></small>
                        <h3><?= e($a['nama']) ?></h3>
                    </article>
                <?php endwhile; endif; ?>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container info-columns">
            <div class="info-panel reveal">
                <p class="eyebrow dark">Potensi</p>
                <h2>Potensi Dusun</h2>
                <?php $potensi = lines_to_array($d['potensi']); ?>
                <?php if ($potensi): ?><ul class="clean-list"><?php foreach ($potensi as $x): ?><li><?= e($x) ?></li><?php endforeach; ?></ul><?php else: ?><p class="muted">Belum diisi.</p><?php endif; ?>
            </div>
            <div class="info-panel reveal">
                <p class="eyebrow dark">Fasilitas</p>
                <h2>Fasilitas</h2>
                <?php $fasilitas = lines_to_array($d['fasilitas']); ?>
                <?php if ($fasilitas): ?><ul class="clean-list"><?php foreach ($fasilitas as $x): ?><li><?= e($x) ?></li><?php endforeach; ?></ul><?php else: ?><p class="muted">Belum diisi.</p><?php endif; ?>
            </div>
        </div>

        <?php if (!empty($d['alamat'])): ?>
            <div class="container location-box"><strong>Lokasi / alamat dusun</strong><p><?= nl2br(e($d['alamat'])) ?></p></div>
        <?php endif; ?>
        <?php if ($map): ?>
            <div class="container"><iframe class="map-frame" src="<?= e($map) ?>" loading="lazy"></iframe></div>
        <?php endif; ?>
    </section>
</main>
<?php include 'includes/footer.php'; ?>
