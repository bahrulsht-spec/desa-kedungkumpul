-- =========================================================
-- WEBSITE DESA KEDUNGKUMPUL - DATABASE FINAL (HOSTING)
-- =========================================================
-- PENTING:
-- 1. Buat database terlebih dahulu dari cPanel/Plesk/hosting.
-- 2. Pilih database tersebut di phpMyAdmin.
-- 3. Import file ini.
-- File ini TIDAK membuat database agar kompatibel dengan shared hosting.
-- =========================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS=0;

CREATE TABLE IF NOT EXISTS admins (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(150) NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('superadmin','admin','pejabat') NOT NULL DEFAULT 'admin',
    recovery_hash VARCHAR(255) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS site_settings (
    id TINYINT UNSIGNED PRIMARY KEY,
    nama_desa VARCHAR(120) NOT NULL DEFAULT 'Desa Kedungkumpul',
    kecamatan VARCHAR(120) NOT NULL DEFAULT 'Sarirejo',
    kabupaten VARCHAR(120) NOT NULL DEFAULT 'Lamongan',
    provinsi VARCHAR(120) NOT NULL DEFAULT 'Jawa Timur',
    logo VARCHAR(255) NULL,
    alamat TEXT NULL,
    telepon VARCHAR(50) NULL,
    whatsapp VARCHAR(50) NULL,
    email VARCHAR(150) NULL,
    instagram VARCHAR(255) NULL,
    facebook VARCHAR(255) NULL,
    youtube VARCHAR(255) NULL,
    jam_pelayanan TEXT NULL,
    footer_text TEXT NULL,
    footer_tagline VARCHAR(180) NULL,
    website_url VARCHAR(255) NULL,
    seo_description VARCHAR(255) NULL,
    latitude DECIMAL(10,7) NULL,
    longitude DECIMAL(10,7) NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO site_settings
(id,nama_desa,kecamatan,kabupaten,provinsi,alamat,jam_pelayanan,footer_text,footer_tagline,seo_description)
VALUES
(1,'Desa Kedungkumpul','Sarirejo','Lamongan','Jawa Timur',
'Desa Kedungkumpul, Kecamatan Sarirejo, Kabupaten Lamongan',
'Senin - Jumat',
'Portal informasi dan pelayanan Pemerintah Desa Kedungkumpul.',
'Digital • Informatif • Transparan',
'Website resmi Desa Kedungkumpul, Kecamatan Sarirejo, Kabupaten Lamongan.')
ON DUPLICATE KEY UPDATE id=id;

CREATE TABLE IF NOT EXISTS home_settings (
    id TINYINT UNSIGNED PRIMARY KEY,
    hero_label VARCHAR(150) NULL,
    hero_title VARCHAR(200) NULL,
    hero_subtitle TEXT NULL,
    hero_video VARCHAR(255) NULL,
    hero_image VARCHAR(255) NULL,
    button_primary_label VARCHAR(80) NULL,
    button_primary_link VARCHAR(255) NULL,
    button_secondary_label VARCHAR(80) NULL,
    button_secondary_link VARCHAR(255) NULL,
    intro_label VARCHAR(120) NULL,
    intro_title VARCHAR(255) NULL,
    intro_text TEXT NULL,
    feature_label VARCHAR(120) NULL,
    feature_title VARCHAR(255) NULL,
    feature_text TEXT NULL,
    banner_label VARCHAR(120) NULL,
    banner_title VARCHAR(255) NULL,
    news_label VARCHAR(120) NULL,
    news_title VARCHAR(255) NULL,
    dusun_label VARCHAR(120) NULL,
    dusun_title VARCHAR(255) NULL,
    aparatur_label VARCHAR(120) NULL,
    aparatur_title VARCHAR(255) NULL,
    umkm_label VARCHAR(120) NULL,
    umkm_title VARCHAR(255) NULL,
    service_label VARCHAR(120) NULL,
    service_title VARCHAR(255) NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO home_settings
(id,hero_label,hero_title,hero_subtitle,button_primary_label,button_primary_link,
button_secondary_label,button_secondary_link,intro_label,intro_title,intro_text,
feature_label,feature_title,feature_text,banner_label,banner_title,
news_label,news_title,dusun_label,dusun_title,aparatur_label,aparatur_title,
umkm_label,umkm_title,service_label,service_title)
VALUES
(1,
'Website Resmi Pemerintah Desa',
'Kedungkumpul',
'Mengenal desa, membaca kabar, menemukan UMKM, mengakses layanan, dan menyampaikan pengaduan dari satu portal digital.',
'Layanan Desa','pelayanan.php',
'Kirim Pengaduan','pengaduan.php',
'Tentang Kedungkumpul',
'Desa yang terhubung dengan warganya.',
'Website ini menjadi pusat informasi, pelayanan, profil wilayah, UMKM, dan komunikasi masyarakat Desa Kedungkumpul.',
'Portal Desa',
'Semua informasi dalam satu website.',
'Data di halaman ini dapat dikelola dari dashboard admin.',
'Wilayah Desa',
'Enam dusun dengan cerita dan potensi masing-masing.',
'Kabar Desa','Berita terbaru',
'Wilayah','Profil dusun',
'Pemerintahan','Aparatur desa',
'Ekonomi Lokal','UMKM Desa',
'Pelayanan Masyarakat','Pelayanan dan pengaduan dalam satu portal.')
ON DUPLICATE KEY UPDATE id=id;

CREATE TABLE IF NOT EXISTS dusun (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(150) NOT NULL,
    slug VARCHAR(180) NOT NULL UNIQUE,
    ringkasan TEXT NULL,
    profil LONGTEXT NULL,
    sejarah LONGTEXT NULL,
    kepala_dusun VARCHAR(120) NULL,
    jumlah_penduduk INT UNSIGNED NULL,
    jumlah_laki_laki INT UNSIGNED NULL,
    jumlah_perempuan INT UNSIGNED NULL,
    jumlah_kk INT UNSIGNED NULL,
    jumlah_rw INT UNSIGNED NULL,
    jumlah_rt INT UNSIGNED NULL,
    potensi TEXT NULL,
    fasilitas TEXT NULL,
    alamat TEXT NULL,
    latitude DECIMAL(10,7) NULL,
    longitude DECIMAL(10,7) NULL,
    gambar VARCHAR(255) NULL,
    urutan INT NOT NULL DEFAULT 0,
    aktif TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_dusun_aktif_urutan (aktif,urutan)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO dusun (nama,slug,ringkasan,urutan) VALUES
('Dusun Kedung','kedung','Profil Dusun Kedung',1),
('Dusun Kemlaten','kemlaten','Profil Dusun Kemlaten',2),
('Dusun Keduwul','keduwul','Profil Dusun Keduwul',3),
('Dusun Prembukan','prembukan','Profil Dusun Prembukan',4),
('Dusun Kepuh','kepuh','Profil Dusun Kepuh',5),
('Dusun Walangkopo','walangkopo','Profil Dusun Walangkopo',6);

CREATE TABLE IF NOT EXISTS aparatur (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    dusun_id INT UNSIGNED NULL,
    nama VARCHAR(120) NOT NULL,
    jabatan VARCHAR(150) NOT NULL,
    foto VARCHAR(255) NULL,
    telepon VARCHAR(50) NULL,
    email VARCHAR(150) NULL,
    alamat TEXT NULL,
    urutan INT NOT NULL DEFAULT 0,
    aktif TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_aparatur_scope (aktif,dusun_id,urutan),
    CONSTRAINT fk_aparatur_dusun FOREIGN KEY (dusun_id) REFERENCES dusun(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS berita (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL UNIQUE,
    ringkasan TEXT NULL,
    isi LONGTEXT NOT NULL,
    gambar VARCHAR(255) NULL,
    lokasi_nama VARCHAR(180) NULL,
    alamat TEXT NULL,
    latitude DECIMAL(10,7) NULL,
    longitude DECIMAL(10,7) NULL,
    status ENUM('draft','publish') NOT NULL DEFAULT 'draft',
    published_at DATETIME NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_berita_status_tanggal (status,published_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS umkm (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    dusun_id INT UNSIGNED NULL,
    nama VARCHAR(180) NOT NULL,
    slug VARCHAR(200) NOT NULL UNIQUE,
    pemilik VARCHAR(150) NULL,
    kategori VARCHAR(120) NULL,
    deskripsi LONGTEXT NULL,
    gambar VARCHAR(255) NULL,
    whatsapp VARCHAR(50) NULL,
    instagram VARCHAR(255) NULL,
    marketplace VARCHAR(255) NULL,
    alamat TEXT NULL,
    latitude DECIMAL(10,7) NULL,
    longitude DECIMAL(10,7) NULL,
    unggulan TINYINT(1) NOT NULL DEFAULT 0,
    aktif TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_umkm_aktif_unggulan (aktif,unggulan),
    CONSTRAINT fk_umkm_dusun FOREIGN KEY (dusun_id) REFERENCES dusun(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS pelayanan_jenis (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(180) NOT NULL,
    deskripsi TEXT NULL,
    persyaratan TEXT NULL,
    urutan INT NOT NULL DEFAULT 0,
    aktif TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_pelayanan_aktif (aktif,urutan)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO pelayanan_jenis (id,nama,deskripsi,urutan) VALUES
(1,'Surat Keterangan','Pengajuan surat keterangan sesuai kebutuhan warga.',1),
(2,'Administrasi Kependudukan','Layanan administrasi kependudukan.',2),
(3,'Surat Pengantar','Pengajuan surat pengantar administrasi.',3);

CREATE TABLE IF NOT EXISTS pengajuan_layanan (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    kode_layanan VARCHAR(40) NOT NULL UNIQUE,
    pelayanan_id INT UNSIGNED NULL,
    nama LONGTEXT NOT NULL,
    whatsapp LONGTEXT NOT NULL,
    whatsapp_hash CHAR(64) NULL,
    jenis_layanan VARCHAR(180) NOT NULL,
    keterangan LONGTEXT NOT NULL,
    status ENUM('baru','diproses','selesai','ditolak') NOT NULL DEFAULT 'baru',
    catatan_admin LONGTEXT NULL,
    consent_at DATETIME NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_layanan_status_tanggal (status,created_at),
    INDEX idx_layanan_phone_hash (whatsapp_hash),
    CONSTRAINT fk_pengajuan_jenis FOREIGN KEY (pelayanan_id) REFERENCES pelayanan_jenis(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS pengaduan (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    kode_pengaduan VARCHAR(40) NOT NULL UNIQUE,
    nama LONGTEXT NOT NULL,
    whatsapp LONGTEXT NOT NULL,
    whatsapp_hash CHAR(64) NULL,
    kategori VARCHAR(100) NOT NULL,
    isi LONGTEXT NOT NULL,
    status ENUM('baru','diproses','selesai','ditolak') NOT NULL DEFAULT 'baru',
    catatan_admin LONGTEXT NULL,
    consent_at DATETIME NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_pengaduan_status_tanggal (status,created_at),
    INDEX idx_pengaduan_phone_hash (whatsapp_hash)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS notification_settings (
    id TINYINT UNSIGNED PRIMARY KEY,
    kades_name VARCHAR(120) NULL,
    kades_email LONGTEXT NULL,
    kades_active TINYINT(1) NOT NULL DEFAULT 0,
    sekdes_name VARCHAR(120) NULL,
    sekdes_email LONGTEXT NULL,
    sekdes_active TINYINT(1) NOT NULL DEFAULT 0,
    notify_pelayanan TINYINT(1) NOT NULL DEFAULT 1,
    notify_pengaduan TINYINT(1) NOT NULL DEFAULT 1,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO notification_settings (id) VALUES (1)
ON DUPLICATE KEY UPDATE id=id;

CREATE TABLE IF NOT EXISTS notification_logs (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    submission_type VARCHAR(30) NOT NULL,
    submission_code VARCHAR(50) NOT NULL,
    recipient_role VARCHAR(30) NOT NULL,
    success TINYINT(1) NOT NULL DEFAULT 0,
    error_summary VARCHAR(255) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_notification_time (created_at),
    INDEX idx_notification_submission (submission_type,submission_code)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS whatsapp_link_settings (
    id TINYINT UNSIGNED PRIMARY KEY,
    sekdes_name VARCHAR(120) NULL,
    sekdes_whatsapp LONGTEXT NULL,
    aktif TINYINT(1) NOT NULL DEFAULT 0,
    template_layanan TEXT NOT NULL,
    template_pengaduan TEXT NOT NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO whatsapp_link_settings
(id,sekdes_name,aktif,template_layanan,template_pengaduan)
VALUES
(
    1,
    'Sekretaris Desa',
    0,
    'Halo Bapak/Ibu Sekdes Desa Kedungkumpul.

Saya {nama} telah mengajukan pelayanan melalui website desa.
Kode pengajuan: {kode}
Jenis layanan: {layanan}

Mohon dapat ditindaklanjuti. Terima kasih.',
    'Halo Bapak/Ibu Sekdes Desa Kedungkumpul.

Saya {nama} telah mengirim pengaduan melalui website desa.
Kode pengaduan: {kode}
Kategori: {kategori}

Mohon dapat ditindaklanjuti. Terima kasih.'
)
ON DUPLICATE KEY UPDATE id=id;


CREATE TABLE IF NOT EXISTS login_attempts (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    identity VARCHAR(150) NOT NULL,
    ip_address VARCHAR(45) NOT NULL,
    success TINYINT(1) NOT NULL DEFAULT 0,
    attempted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_login_lookup (identity,ip_address,success,attempted_at),
    INDEX idx_login_time (attempted_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS audit_logs (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    admin_id INT UNSIGNED NULL,
    action VARCHAR(80) NOT NULL,
    entity VARCHAR(80) NULL,
    entity_id INT NULL,
    details VARCHAR(500) NULL,
    ip_address VARCHAR(45) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_audit_admin_time (admin_id,created_at),
    INDEX idx_audit_time (created_at),
    CONSTRAINT fk_audit_admin FOREIGN KEY (admin_id) REFERENCES admins(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS=1;

-- Data kependudukan resmi 6 dusun
UPDATE dusun SET
    jumlah_penduduk=432,
    jumlah_laki_laki=221,
    jumlah_perempuan=211,
    jumlah_kk=102,
    jumlah_rt=4,
    jumlah_rw=1,
    aktif=1
WHERE slug='kedung';

UPDATE dusun SET
    jumlah_penduduk=258,
    jumlah_laki_laki=126,
    jumlah_perempuan=132,
    jumlah_kk=77,
    jumlah_rt=2,
    jumlah_rw=1,
    aktif=1
WHERE slug='kemlaten';

UPDATE dusun SET
    jumlah_penduduk=213,
    jumlah_laki_laki=109,
    jumlah_perempuan=104,
    jumlah_kk=54,
    jumlah_rt=2,
    jumlah_rw=1,
    aktif=1
WHERE slug='keduwul';

UPDATE dusun SET
    jumlah_penduduk=284,
    jumlah_laki_laki=146,
    jumlah_perempuan=138,
    jumlah_kk=71,
    jumlah_rt=2,
    jumlah_rw=1,
    aktif=1
WHERE slug='prembukan';

UPDATE dusun SET
    jumlah_penduduk=421,
    jumlah_laki_laki=207,
    jumlah_perempuan=214,
    jumlah_kk=128,
    jumlah_rt=5,
    jumlah_rw=1,
    aktif=1
WHERE slug='kepuh';

UPDATE dusun SET
    jumlah_penduduk=594,
    jumlah_laki_laki=286,
    jumlah_perempuan=308,
    jumlah_kk=162,
    jumlah_rt=5,
    jumlah_rw=1,
    aktif=1
WHERE slug='walangkopo';

UPDATE dusun
SET aktif=0
WHERE slug NOT IN ('kedung','kemlaten','keduwul','prembukan','kepuh','walangkopo');

CREATE TABLE IF NOT EXISTS page_hero_settings (
    page_key VARCHAR(40) PRIMARY KEY,
    image VARCHAR(255) NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO page_hero_settings (page_key,image) VALUES
('berita',NULL),
('dusun',NULL),
('umkm',NULL),
('pelayanan_pengaduan',NULL),
('kontak',NULL)
ON DUPLICATE KEY UPDATE page_key=VALUES(page_key);

