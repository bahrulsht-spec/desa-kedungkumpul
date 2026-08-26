<?php
$pageTitle = 'Beranda';
$activePage = 'home';
$basePath = '';

include 'includes/header.php';

$home = get_home_settings($conn);
$latestNews = $conn->query(
    "SELECT * FROM berita
     WHERE status='publish'
     ORDER BY COALESCE(published_at,created_at) DESC
     LIMIT 3"
);
$dusunList = $conn->query(
    "SELECT * FROM dusun
     WHERE aktif=1
     ORDER BY urutan,nama
     LIMIT 6"
);
$umkmList = $conn->query(
    "SELECT u.*,d.nama AS nama_dusun
     FROM umkm u
     LEFT JOIN dusun d ON d.id=u.dusun_id
     WHERE u.aktif=1
     ORDER BY u.unggulan DESC,u.id DESC
     LIMIT 3"
);
$aparatur = $conn->query(
    "SELECT * FROM aparatur
     WHERE aktif=1 AND dusun_id IS NULL
     ORDER BY urutan,nama
     LIMIT 8"
);

$heroVideo = $home['hero_video'] ?: 'assets/video/desa-kedungkumpul.mp4';
$heroPoster = $home['hero_image'] ?: 'assets/img/hero-poster.jpg';
$primaryLink = safe_internal_link((string)($home['button_primary_link'] ?? ''), 'pelayanan.php');
$secondaryLink = safe_internal_link((string)($home['button_secondary_link'] ?? ''), 'pengaduan.php');

$dusunCount = (int)($conn->query("SELECT COUNT(*) c FROM dusun WHERE aktif=1")->fetch_assoc()['c'] ?? 0);
$umkmCount = (int)($conn->query("SELECT COUNT(*) c FROM umkm WHERE aktif=1")->fetch_assoc()['c'] ?? 0);
?>
<main>
    <section class="hero parallax-stage">
        <video
            class="hero-video parallax-media"
            data-parallax-speed="0.18"
            autoplay
            muted
            loop
            playsinline
            poster="<?= e($heroPoster) ?>"
        >
            <source src="<?= e($heroVideo) ?>">
        </video>

        <div class="hero-overlay"></div>

        <div class="container hero-content reveal">
            <p class="eyebrow"><?= e($home['hero_label'] ?? '') ?></p>
            <h1><?= e($home['hero_title'] ?? 'Kedungkumpul') ?></h1>
            <p class="hero-lead"><?= e($home['hero_subtitle'] ?? '') ?></p>

            <div class="hero-actions">
                <a class="btn btn-primary" href="<?= e($primaryLink) ?>">
                    <?= e($home['button_primary_label'] ?? 'Layanan Desa') ?>
                </a>
                <a class="btn btn-outline-light" href="<?= e($secondaryLink) ?>">
                    <?= e($home['button_secondary_label'] ?? 'Kirim Pengaduan') ?>
                </a>
            </div>
        </div>

        <a class="scroll-indicator" href="#jelajah" aria-label="Lihat isi website">
            <span></span>
        </a>
    </section>

    <section class="quick-links" id="jelajah">
        <div class="container quick-grid reveal">
            <a class="quick-card" href="berita.php">
                <span class="quick-number">01</span>
                <div><strong>Berita Desa</strong><small>Kabar terbaru</small></div>
            </a>
            <a class="quick-card" href="dusun.php">
                <span class="quick-number">02</span>
                <div><strong>Dusun</strong><small>Profil wilayah</small></div>
            </a>
            <a class="quick-card" href="umkm.php">
                <span class="quick-number">03</span>
                <div><strong>UMKM Desa</strong><small>Produk warga</small></div>
            </a>
            <a class="quick-card" href="pelayanan.php">
                <span class="quick-number">04</span>
                <div><strong>Pelayanan</strong><small>Layanan publik</small></div>
            </a>
        </div>
    </section>

    <section class="section parallax-section">
        <div class="container split">
            <div class="section-copy reveal">
                <p class="eyebrow dark"><?= e($home['intro_label'] ?? '') ?></p>
                <h2><?= e($home['intro_title'] ?? '') ?></h2>
                <p><?= nl2br(e($home['intro_text'] ?? '')) ?></p>
                <a class="text-link" href="dusun.php">Jelajahi dusun <span>→</span></a>
            </div>

            <div class="feature-panel parallax-card reveal" data-parallax-speed="-0.035">
                <span class="panel-label"><?= e($home['feature_label'] ?? 'Portal Desa') ?></span>
                <h3><?= e($home['feature_title'] ?? 'Semua informasi dalam satu website.') ?></h3>
                <p><?= e($home['feature_text'] ?? 'Data di halaman ini dapat dikelola dari dashboard admin.') ?></p>

                <div class="stats">
                    <div><strong><?= $dusunCount ?></strong><span>Dusun</span></div>
                    <div><strong><?= $umkmCount ?></strong><span>UMKM</span></div>
                    <div><strong>24/7</strong><span>Akses</span></div>
                </div>
            </div>
        </div>
    </section>

    <section class="parallax-banner banner-dusun">
        <div class="parallax-bg" data-parallax-speed="0.12"></div>
        <div class="banner-overlay"></div>
        <div class="container banner-content reveal">
            <p class="eyebrow"><?= e($home['banner_label'] ?? 'Wilayah Desa') ?></p>
            <h2><?= e($home['banner_title'] ?? 'Profil wilayah desa') ?></h2>
            <a class="btn btn-light" href="dusun.php">Buka Profil Dusun</a>
        </div>
    </section>

    <section class="section section-soft">
        <div class="container">
            <div class="section-heading reveal">
                <div>
                    <p class="eyebrow dark"><?= e($home['news_label'] ?? 'Kabar Desa') ?></p>
                    <h2><?= e($home['news_title'] ?? 'Berita terbaru') ?></h2>
                </div>
                <a class="text-link" href="berita.php">Semua berita →</a>
            </div>

            <div class="card-grid three">
                <?php if ($latestNews->num_rows === 0): ?>
                    <div class="empty-state">Belum ada berita yang dipublikasikan.</div>
                <?php else: ?>
                    <?php while ($n = $latestNews->fetch_assoc()): ?>
                        <article class="news-card reveal">
                            <div
                                class="news-thumb"
                                <?= $n['gambar'] ? 'style="background:url(\'' . e($n['gambar']) . '\') center/cover"' : '' ?>
                            >
                                <span><?= e($n['lokasi_nama'] ?: 'Berita Desa') ?></span>
                            </div>
                            <div class="news-body">
                                <small><?= date('d-m-Y', strtotime($n['published_at'] ?: $n['created_at'])) ?></small>
                                <h3><?= e($n['judul']) ?></h3>
                                <p><?= e($n['ringkasan'] ?: excerpt($n['isi'])) ?></p>
                                <a href="detail/berita.php?slug=<?= urlencode($n['slug']) ?>">
                                    Baca selengkapnya →
                                </a>
                            </div>
                        </article>
                    <?php endwhile; ?>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="section-heading reveal">
                <div>
                    <p class="eyebrow dark"><?= e($home['dusun_label'] ?? 'Wilayah') ?></p>
                    <h2><?= e($home['dusun_title'] ?? 'Profil dusun') ?></h2>
                </div>
            </div>

            <div class="village-card-grid">
                <?php while ($d = $dusunList->fetch_assoc()): ?>
                    <a class="village-card reveal" href="detail/dusun.php?slug=<?= urlencode($d['slug']) ?>">
                        <div
                            class="village-card-image"
                            <?= $d['gambar'] ? 'style="background-image:url(\'' . e($d['gambar']) . '\')"' : '' ?>
                        ></div>
                        <div class="village-card-overlay"></div>
                        <div class="village-card-content">
                            <span>
                                <?= e($d['kepala_dusun'] ? 'Kepala Dusun: ' . $d['kepala_dusun'] : 'Profil Wilayah') ?>
                            </span>
                            <h3><?= e($d['nama']) ?></h3>
                            <p><?= e($d['ringkasan'] ?: excerpt($d['profil'] ?? '')) ?></p>
                            <strong>Lihat profil →</strong>
                        </div>
                    </a>
                <?php endwhile; ?>
            </div>
        </div>
    </section>

    <section class="section section-soft">
        <div class="container">
            <div class="section-heading reveal">
                <div>
                    <p class="eyebrow dark"><?= e($home['aparatur_label'] ?? 'Pemerintahan') ?></p>
                    <h2><?= e($home['aparatur_title'] ?? 'Aparatur desa') ?></h2>
                </div>
            </div>

            <div class="apparatus-grid">
                <?php if ($aparatur->num_rows === 0): ?>
                    <div class="empty-state">Data aparatur belum tersedia.</div>
                <?php else: ?>
                    <?php while ($a = $aparatur->fetch_assoc()): ?>
                        <article class="apparatus-card reveal">
                            <?php if ($a['foto']): ?>
                                <img class="apparatus-photo" src="<?= e($a['foto']) ?>" alt="<?= e($a['nama']) ?>">
                            <?php else: ?>
                                <div class="avatar-placeholder">
                                    <?= e(strtoupper(mb_substr($a['nama'], 0, 1))) ?>
                                </div>
                            <?php endif; ?>
                            <small><?= e($a['jabatan']) ?></small>
                            <h3><?= e($a['nama']) ?></h3>
                            <p><?= e($a['telepon'] ?: 'Pemerintah Desa Kedungkumpul') ?></p>
                        </article>
                    <?php endwhile; ?>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="section-heading reveal">
                <div>
                    <p class="eyebrow dark"><?= e($home['umkm_label'] ?? 'Ekonomi Lokal') ?></p>
                    <h2><?= e($home['umkm_title'] ?? 'UMKM Desa') ?></h2>
                </div>
                <a class="text-link" href="umkm.php">Semua UMKM →</a>
            </div>

            <div class="card-grid three">
                <?php if ($umkmList->num_rows === 0): ?>
                    <div class="empty-state">Belum ada UMKM yang ditampilkan.</div>
                <?php else: ?>
                    <?php while ($u = $umkmList->fetch_assoc()): ?>
                        <article class="product-card reveal">
                            <div
                                class="product-image"
                                <?= $u['gambar'] ? 'style="background:url(\'' . e($u['gambar']) . '\') center/cover"' : '' ?>
                            >
                                <span><?= e($u['kategori'] ?: 'UMKM') ?></span>
                            </div>
                            <div class="product-body">
                                <small><?= e($u['nama_dusun'] ?: 'Desa Kedungkumpul') ?></small>
                                <h3><?= e($u['nama']) ?></h3>
                                <p><?= e(excerpt($u['deskripsi'] ?? '')) ?></p>
                                <a class="text-link" href="detail/umkm.php?slug=<?= urlencode($u['slug']) ?>">
                                    Lihat UMKM →
                                </a>
                            </div>
                        </article>
                    <?php endwhile; ?>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <section class="parallax-banner banner-service">
        <div class="parallax-bg" data-parallax-speed="0.10"></div>
        <div class="banner-overlay"></div>
        <div class="container banner-content reveal">
            <p class="eyebrow"><?= e($home['service_label'] ?? 'Pelayanan Masyarakat') ?></p>
            <h2><?= e($home['service_title'] ?? 'Pelayanan dan pengaduan dalam satu portal.') ?></h2>
            <div class="hero-actions">
                <a class="btn btn-light" href="pelayanan.php">Layanan Desa</a>
                <a class="btn btn-outline-light" href="pengaduan.php">Pengaduan</a>
                <a class="btn btn-outline-light" href="cek-status.php">Cek Status</a>
            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>
