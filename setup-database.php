<?php
declare(strict_types=1);

/*
 * SETUP / PERBAIKAN DATABASE KHUSUS XAMPP LOKAL
 * --------------------------------------------------------------
 * Tujuan file ini: menghindari import berulang di phpMyAdmin yang
 * sering gagal karena kolom/tabel sudah pernah dibuat.
 *
 * Akses: http://localhost/kedungkumpul/setup-database.php
 * File ini sengaja hanya boleh dijalankan dari localhost.
 */

session_start();

$remote = $_SERVER['REMOTE_ADDR'] ?? '';
$isLocal = in_array($remote, ['127.0.0.1', '::1'], true);

if (!$isLocal) {
    http_response_code(403);
    exit('Halaman perbaikan database hanya dapat dijalankan dari localhost/XAMPP.');
}

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$config = [
    'host' => 'localhost',
    'name' => 'kedungkumpul_db',
    'user' => 'root',
    'pass' => '',
    'port' => 3306,
];

$privateFile = __DIR__ . '/config/database.private.php';
if (is_file($privateFile)) {
    $private = require $privateFile;
    if (is_array($private)) {
        $config = array_merge($config, $private);
    }
}

function h(string $text): string {
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

function dbColumnExists(mysqli $db, string $database, string $table, string $column): bool {
    $stmt = $db->prepare(
        'SELECT 1 FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=? AND TABLE_NAME=? AND COLUMN_NAME=? LIMIT 1'
    );
    $stmt->bind_param('sss', $database, $table, $column);
    $stmt->execute();
    return (bool)$stmt->get_result()->fetch_row();
}

function dbIndexExists(mysqli $db, string $database, string $table, string $index): bool {
    $stmt = $db->prepare(
        'SELECT 1 FROM information_schema.STATISTICS WHERE TABLE_SCHEMA=? AND TABLE_NAME=? AND INDEX_NAME=? LIMIT 1'
    );
    $stmt->bind_param('sss', $database, $table, $index);
    $stmt->execute();
    return (bool)$stmt->get_result()->fetch_row();
}

function dbConstraintExists(mysqli $db, string $database, string $table, string $constraint): bool {
    $stmt = $db->prepare(
        'SELECT 1 FROM information_schema.TABLE_CONSTRAINTS WHERE CONSTRAINT_SCHEMA=? AND TABLE_NAME=? AND CONSTRAINT_NAME=? LIMIT 1'
    );
    $stmt->bind_param('sss', $database, $table, $constraint);
    $stmt->execute();
    return (bool)$stmt->get_result()->fetch_row();
}

function ensureColumn(mysqli $db, string $database, string $table, string $column, string $definition, array &$log): void {
    if (!dbColumnExists($db, $database, $table, $column)) {
        $db->query("ALTER TABLE `{$table}` ADD COLUMN `{$column}` {$definition}");
        $log[] = "Menambahkan kolom {$table}.{$column}";
    }
}

function ensureIndex(mysqli $db, string $database, string $table, string $index, string $definition, array &$log): void {
    if (!dbIndexExists($db, $database, $table, $index)) {
        $db->query("ALTER TABLE `{$table}` ADD {$definition}");
        $log[] = "Menambahkan index {$table}.{$index}";
    }
}

function ensureConstraint(mysqli $db, string $database, string $table, string $constraint, string $definition, array &$log): void {
    if (!dbConstraintExists($db, $database, $table, $constraint)) {
        try {
            $db->query("ALTER TABLE `{$table}` ADD CONSTRAINT `{$constraint}` {$definition}");
            $log[] = "Menambahkan relasi {$constraint}";
        } catch (Throwable $e) {
            // Relasi bukan syarat utama agar website dapat berjalan. Catat tanpa menghentikan installer.
            $log[] = "Relasi {$constraint} dilewati: " . $e->getMessage();
        }
    }
}

$logs = [];
$error = null;
$done = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // 1. Hubungkan ke server MySQL tanpa memilih DB agar DB bisa dibuat jika belum ada.
        $server = new mysqli(
            (string)$config['host'],
            (string)$config['user'],
            (string)$config['pass'],
            '',
            (int)$config['port']
        );
        $server->set_charset('utf8mb4');

        $dbName = preg_replace('/[^a-zA-Z0-9_]/', '', (string)$config['name']);
        if ($dbName === '') {
            throw new RuntimeException('Nama database tidak valid.');
        }

        $server->query(
            "CREATE DATABASE IF NOT EXISTS `{$dbName}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
        );
        $logs[] = "Database {$dbName} tersedia.";
        $server->close();

        // 2. Hubungkan ke database.
        $db = new mysqli(
            (string)$config['host'],
            (string)$config['user'],
            (string)$config['pass'],
            $dbName,
            (int)$config['port']
        );
        $db->set_charset('utf8mb4');
        $db->query('SET FOREIGN_KEY_CHECKS=0');

        // ------------------------------------------------------
        // TABEL UTAMA
        // ------------------------------------------------------
        $db->query("CREATE TABLE IF NOT EXISTS admins (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            nama VARCHAR(100) NOT NULL,
            username VARCHAR(50) NOT NULL UNIQUE,
            email VARCHAR(150) NULL UNIQUE,
            password VARCHAR(255) NOT NULL,
            role ENUM('superadmin','admin','pejabat') NOT NULL DEFAULT 'admin',
            recovery_hash VARCHAR(255) NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
        $logs[] = 'Tabel admins siap.';

        ensureColumn($db, $dbName, 'admins', 'email', "VARCHAR(150) NULL", $logs);
        ensureColumn($db, $dbName, 'admins', 'role', "ENUM('superadmin','admin','pejabat') NOT NULL DEFAULT 'admin'", $logs);
        ensureColumn($db, $dbName, 'admins', 'recovery_hash', "VARCHAR(255) NULL", $logs);
        ensureColumn($db, $dbName, 'admins', 'updated_at', "TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP", $logs);
        // Pastikan role lama mendukung pejabat.
        $db->query("ALTER TABLE admins MODIFY role ENUM('superadmin','admin','pejabat') NOT NULL DEFAULT 'admin'");

        $db->query("CREATE TABLE IF NOT EXISTS site_settings (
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
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
        $logs[] = 'Tabel site_settings siap.';

        $siteColumns = [
            'nama_desa' => "VARCHAR(120) NOT NULL DEFAULT 'Desa Kedungkumpul'",
            'kecamatan' => "VARCHAR(120) NOT NULL DEFAULT 'Sarirejo'",
            'kabupaten' => "VARCHAR(120) NOT NULL DEFAULT 'Lamongan'",
            'provinsi' => "VARCHAR(120) NOT NULL DEFAULT 'Jawa Timur'",
            'logo' => 'VARCHAR(255) NULL',
            'alamat' => 'TEXT NULL',
            'telepon' => 'VARCHAR(50) NULL',
            'whatsapp' => 'VARCHAR(50) NULL',
            'email' => 'VARCHAR(150) NULL',
            'instagram' => 'VARCHAR(255) NULL',
            'facebook' => 'VARCHAR(255) NULL',
            'youtube' => 'VARCHAR(255) NULL',
            'jam_pelayanan' => 'TEXT NULL',
            'footer_text' => 'TEXT NULL',
            'footer_tagline' => 'VARCHAR(180) NULL',
            'website_url' => 'VARCHAR(255) NULL',
            'seo_description' => 'VARCHAR(255) NULL',
            'latitude' => 'DECIMAL(10,7) NULL',
            'longitude' => 'DECIMAL(10,7) NULL',
        ];
        foreach ($siteColumns as $col => $def) ensureColumn($db, $dbName, 'site_settings', $col, $def, $logs);

        $db->query("INSERT INTO site_settings
            (id,nama_desa,kecamatan,kabupaten,provinsi,alamat,jam_pelayanan,footer_text,footer_tagline,seo_description)
            VALUES
            (1,'Desa Kedungkumpul','Sarirejo','Lamongan','Jawa Timur',
             'Desa Kedungkumpul, Kecamatan Sarirejo, Kabupaten Lamongan',
             'Senin - Jumat',
             'Portal informasi dan pelayanan Pemerintah Desa Kedungkumpul.',
             'Digital • Informatif • Transparan',
             'Website resmi Desa Kedungkumpul, Kecamatan Sarirejo, Kabupaten Lamongan.')
            ON DUPLICATE KEY UPDATE id=id");

        $db->query("CREATE TABLE IF NOT EXISTS home_settings (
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
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
        $logs[] = 'Tabel home_settings siap.';

        $homeColumns = [
            'hero_label'=>'VARCHAR(150) NULL','hero_title'=>'VARCHAR(200) NULL','hero_subtitle'=>'TEXT NULL',
            'hero_video'=>'VARCHAR(255) NULL','hero_image'=>'VARCHAR(255) NULL',
            'button_primary_label'=>'VARCHAR(80) NULL','button_primary_link'=>'VARCHAR(255) NULL',
            'button_secondary_label'=>'VARCHAR(80) NULL','button_secondary_link'=>'VARCHAR(255) NULL',
            'intro_label'=>'VARCHAR(120) NULL','intro_title'=>'VARCHAR(255) NULL','intro_text'=>'TEXT NULL',
            'feature_label'=>'VARCHAR(120) NULL','feature_title'=>'VARCHAR(255) NULL','feature_text'=>'TEXT NULL',
            'banner_label'=>'VARCHAR(120) NULL','banner_title'=>'VARCHAR(255) NULL',
            'news_label'=>'VARCHAR(120) NULL','news_title'=>'VARCHAR(255) NULL',
            'dusun_label'=>'VARCHAR(120) NULL','dusun_title'=>'VARCHAR(255) NULL',
            'aparatur_label'=>'VARCHAR(120) NULL','aparatur_title'=>'VARCHAR(255) NULL',
            'umkm_label'=>'VARCHAR(120) NULL','umkm_title'=>'VARCHAR(255) NULL',
            'service_label'=>'VARCHAR(120) NULL','service_title'=>'VARCHAR(255) NULL'
        ];
        foreach ($homeColumns as $col=>$def) ensureColumn($db,$dbName,'home_settings',$col,$def,$logs);

        $db->query("INSERT INTO home_settings
            (id,hero_label,hero_title,hero_subtitle,button_primary_label,button_primary_link,
             button_secondary_label,button_secondary_link,intro_label,intro_title,intro_text,
             feature_label,feature_title,feature_text,banner_label,banner_title,
             news_label,news_title,dusun_label,dusun_title,aparatur_label,aparatur_title,
             umkm_label,umkm_title,service_label,service_title)
            VALUES
            (1,'Website Resmi Pemerintah Desa','Kedungkumpul',
             'Mengenal desa, membaca kabar, menemukan UMKM, mengakses layanan, dan menyampaikan pengaduan dari satu portal digital.',
             'Layanan Desa','pelayanan.php','Kirim Pengaduan','pengaduan.php',
             'Tentang Kedungkumpul','Desa yang terhubung dengan warganya.',
             'Website ini menjadi pusat informasi, pelayanan, profil wilayah, UMKM, dan komunikasi masyarakat Desa Kedungkumpul.',
             'Portal Desa','Semua informasi dalam satu website.','Data di halaman ini dapat dikelola dari dashboard admin.',
             'Wilayah Desa','Enam dusun dengan cerita dan potensi masing-masing.',
             'Kabar Desa','Berita terbaru','Wilayah','Profil dusun','Pemerintahan','Aparatur desa',
             'Ekonomi Lokal','UMKM Desa','Pelayanan Masyarakat','Pelayanan dan pengaduan dalam satu portal.')
            ON DUPLICATE KEY UPDATE id=id");


// ------------------------------------------------------
// HERO HALAMAN
// ------------------------------------------------------
$db->query("CREATE TABLE IF NOT EXISTS page_hero_settings (
    page_key VARCHAR(40) PRIMARY KEY,
    image VARCHAR(255) NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

foreach (['berita','dusun','umkm','pelayanan_pengaduan','kontak'] as $heroKey) {
    $stmtHero = $db->prepare(
        "INSERT INTO page_hero_settings (page_key,image)
         VALUES (?,NULL)
         ON DUPLICATE KEY UPDATE page_key=VALUES(page_key)"
    );
    $stmtHero->bind_param('s', $heroKey);
    $stmtHero->execute();
}
$logs[] = 'Tabel hero halaman siap.';

        // ------------------------------------------------------
        // DUSUN
        // ------------------------------------------------------
        $db->query("CREATE TABLE IF NOT EXISTS dusun (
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
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
        $logs[] = 'Tabel dusun siap.';

        $dusunColumns = [
            'ringkasan'=>'TEXT NULL','profil'=>'LONGTEXT NULL','sejarah'=>'LONGTEXT NULL','kepala_dusun'=>'VARCHAR(120) NULL',
            'jumlah_penduduk'=>'INT UNSIGNED NULL','jumlah_laki_laki'=>'INT UNSIGNED NULL','jumlah_perempuan'=>'INT UNSIGNED NULL',
            'jumlah_kk'=>'INT UNSIGNED NULL','jumlah_rw'=>'INT UNSIGNED NULL','jumlah_rt'=>'INT UNSIGNED NULL',
            'potensi'=>'TEXT NULL','fasilitas'=>'TEXT NULL','alamat'=>'TEXT NULL','latitude'=>'DECIMAL(10,7) NULL',
            'longitude'=>'DECIMAL(10,7) NULL','gambar'=>'VARCHAR(255) NULL','urutan'=>'INT NOT NULL DEFAULT 0',
            'aktif'=>'TINYINT(1) NOT NULL DEFAULT 1','created_at'=>'TIMESTAMP DEFAULT CURRENT_TIMESTAMP',
            'updated_at'=>'TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'
        ];
        foreach ($dusunColumns as $col=>$def) ensureColumn($db,$dbName,'dusun',$col,$def,$logs);
        ensureIndex($db,$dbName,'dusun','idx_dusun_aktif_urutan','INDEX `idx_dusun_aktif_urutan` (`aktif`,`urutan`)',$logs);

        $seedDusun = [
            ['Dusun Kedung','kedung',1],['Dusun Kemlaten','kemlaten',2],['Dusun Keduwul','keduwul',3],
            ['Dusun Prembukan','prembukan',4],['Dusun Kepuh','kepuh',5],['Dusun Walangkopo','walangkopo',6],
        ];
        $seed = $db->prepare("INSERT INTO dusun (nama,slug,ringkasan,urutan) VALUES (?,?,?,?) ON DUPLICATE KEY UPDATE nama=VALUES(nama), urutan=VALUES(urutan)");
        foreach ($seedDusun as [$nama,$slug,$urutan]) {
            $ringkasan = 'Profil ' . $nama;
            $seed->bind_param('sssi',$nama,$slug,$ringkasan,$urutan);
            $seed->execute();
        }
        $db->query("UPDATE dusun SET
            jumlah_penduduk=432,
            jumlah_laki_laki=221,
            jumlah_perempuan=211,
            jumlah_kk=102,
            jumlah_rt=4,
            jumlah_rw=1,
            aktif=1
            WHERE slug='kedung'");
        $db->query("UPDATE dusun SET
            jumlah_penduduk=258,
            jumlah_laki_laki=126,
            jumlah_perempuan=132,
            jumlah_kk=77,
            jumlah_rt=2,
            jumlah_rw=1,
            aktif=1
            WHERE slug='kemlaten'");
        $db->query("UPDATE dusun SET
            jumlah_penduduk=213,
            jumlah_laki_laki=109,
            jumlah_perempuan=104,
            jumlah_kk=54,
            jumlah_rt=2,
            jumlah_rw=1,
            aktif=1
            WHERE slug='keduwul'");
        $db->query("UPDATE dusun SET
            jumlah_penduduk=284,
            jumlah_laki_laki=146,
            jumlah_perempuan=138,
            jumlah_kk=71,
            jumlah_rt=2,
            jumlah_rw=1,
            aktif=1
            WHERE slug='prembukan'");
        $db->query("UPDATE dusun SET
            jumlah_penduduk=421,
            jumlah_laki_laki=207,
            jumlah_perempuan=214,
            jumlah_kk=128,
            jumlah_rt=5,
            jumlah_rw=1,
            aktif=1
            WHERE slug='kepuh'");
        $db->query("UPDATE dusun SET
            jumlah_penduduk=594,
            jumlah_laki_laki=286,
            jumlah_perempuan=308,
            jumlah_kk=162,
            jumlah_rt=5,
            jumlah_rw=1,
            aktif=1
            WHERE slug='walangkopo'");
        $db->query("UPDATE dusun SET aktif=0
            WHERE slug NOT IN ('kedung','kemlaten','keduwul','prembukan','kepuh','walangkopo')");
        $logs[] = 'Enam dusun resmi tersedia dan seluruh data kependudukan dusun disesuaikan.';


        // ------------------------------------------------------
        // APARATUR
        // ------------------------------------------------------
        $db->query("CREATE TABLE IF NOT EXISTS aparatur (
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
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
        foreach ([
            'dusun_id'=>'INT UNSIGNED NULL','foto'=>'VARCHAR(255) NULL','telepon'=>'VARCHAR(50) NULL','email'=>'VARCHAR(150) NULL',
            'alamat'=>'TEXT NULL','urutan'=>'INT NOT NULL DEFAULT 0','aktif'=>'TINYINT(1) NOT NULL DEFAULT 1',
            'created_at'=>'TIMESTAMP DEFAULT CURRENT_TIMESTAMP','updated_at'=>'TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'
        ] as $col=>$def) ensureColumn($db,$dbName,'aparatur',$col,$def,$logs);
        ensureIndex($db,$dbName,'aparatur','idx_aparatur_scope','INDEX `idx_aparatur_scope` (`aktif`,`dusun_id`,`urutan`)',$logs);

        // ------------------------------------------------------
        // BERITA
        // ------------------------------------------------------
        $db->query("CREATE TABLE IF NOT EXISTS berita (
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
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
        foreach ([
            'ringkasan'=>'TEXT NULL','gambar'=>'VARCHAR(255) NULL','lokasi_nama'=>'VARCHAR(180) NULL','alamat'=>'TEXT NULL',
            'latitude'=>'DECIMAL(10,7) NULL','longitude'=>'DECIMAL(10,7) NULL','status'=>"ENUM('draft','publish') NOT NULL DEFAULT 'draft'",
            'published_at'=>'DATETIME NULL','created_at'=>'TIMESTAMP DEFAULT CURRENT_TIMESTAMP','updated_at'=>'TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'
        ] as $col=>$def) ensureColumn($db,$dbName,'berita',$col,$def,$logs);
        ensureIndex($db,$dbName,'berita','idx_berita_status_tanggal','INDEX `idx_berita_status_tanggal` (`status`,`published_at`)',$logs);

        // ------------------------------------------------------
        // UMKM
        // ------------------------------------------------------
        $db->query("CREATE TABLE IF NOT EXISTS umkm (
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
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
        foreach ([
            'dusun_id'=>'INT UNSIGNED NULL','pemilik'=>'VARCHAR(150) NULL','kategori'=>'VARCHAR(120) NULL','deskripsi'=>'LONGTEXT NULL',
            'gambar'=>'VARCHAR(255) NULL','whatsapp'=>'VARCHAR(50) NULL','instagram'=>'VARCHAR(255) NULL','marketplace'=>'VARCHAR(255) NULL',
            'alamat'=>'TEXT NULL','latitude'=>'DECIMAL(10,7) NULL','longitude'=>'DECIMAL(10,7) NULL','unggulan'=>'TINYINT(1) NOT NULL DEFAULT 0',
            'aktif'=>'TINYINT(1) NOT NULL DEFAULT 1','created_at'=>'TIMESTAMP DEFAULT CURRENT_TIMESTAMP','updated_at'=>'TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'
        ] as $col=>$def) ensureColumn($db,$dbName,'umkm',$col,$def,$logs);
        ensureIndex($db,$dbName,'umkm','idx_umkm_aktif_unggulan','INDEX `idx_umkm_aktif_unggulan` (`aktif`,`unggulan`)',$logs);

        // ------------------------------------------------------
        // JENIS PELAYANAN
        // ------------------------------------------------------
        $db->query("CREATE TABLE IF NOT EXISTS pelayanan_jenis (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            nama VARCHAR(180) NOT NULL,
            deskripsi TEXT NULL,
            persyaratan TEXT NULL,
            urutan INT NOT NULL DEFAULT 0,
            aktif TINYINT(1) NOT NULL DEFAULT 1,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
        foreach ([
            'deskripsi'=>'TEXT NULL','persyaratan'=>'TEXT NULL','urutan'=>'INT NOT NULL DEFAULT 0','aktif'=>'TINYINT(1) NOT NULL DEFAULT 1',
            'created_at'=>'TIMESTAMP DEFAULT CURRENT_TIMESTAMP','updated_at'=>'TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'
        ] as $col=>$def) ensureColumn($db,$dbName,'pelayanan_jenis',$col,$def,$logs);
        ensureIndex($db,$dbName,'pelayanan_jenis','idx_pelayanan_aktif','INDEX `idx_pelayanan_aktif` (`aktif`,`urutan`)',$logs);
        $db->query("INSERT IGNORE INTO pelayanan_jenis (id,nama,deskripsi,urutan) VALUES
            (1,'Surat Keterangan','Pengajuan surat keterangan sesuai kebutuhan warga.',1),
            (2,'Administrasi Kependudukan','Layanan administrasi kependudukan.',2),
            (3,'Surat Pengantar','Pengajuan surat pengantar administrasi.',3)");

        // ------------------------------------------------------
        // PENGAJUAN LAYANAN
        // ------------------------------------------------------
        $db->query("CREATE TABLE IF NOT EXISTS pengajuan_layanan (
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
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
        foreach ([
            'pelayanan_id'=>'INT UNSIGNED NULL','whatsapp_hash'=>'CHAR(64) NULL','catatan_admin'=>'LONGTEXT NULL','consent_at'=>'DATETIME NULL',
            'created_at'=>'TIMESTAMP DEFAULT CURRENT_TIMESTAMP','updated_at'=>'TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'
        ] as $col=>$def) ensureColumn($db,$dbName,'pengajuan_layanan',$col,$def,$logs);
        // Tipe data lama mungkin terlalu pendek untuk ciphertext.
        $db->query('ALTER TABLE pengajuan_layanan MODIFY nama LONGTEXT NOT NULL, MODIFY whatsapp LONGTEXT NOT NULL, MODIFY keterangan LONGTEXT NOT NULL, MODIFY catatan_admin LONGTEXT NULL');
        ensureIndex($db,$dbName,'pengajuan_layanan','idx_layanan_status_tanggal','INDEX `idx_layanan_status_tanggal` (`status`,`created_at`)',$logs);
        ensureIndex($db,$dbName,'pengajuan_layanan','idx_layanan_phone_hash','INDEX `idx_layanan_phone_hash` (`whatsapp_hash`)',$logs);

        // ------------------------------------------------------
        // PENGADUAN
        // ------------------------------------------------------
        $db->query("CREATE TABLE IF NOT EXISTS pengaduan (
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
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
        foreach ([
            'whatsapp_hash'=>'CHAR(64) NULL','catatan_admin'=>'LONGTEXT NULL','consent_at'=>'DATETIME NULL',
            'created_at'=>'TIMESTAMP DEFAULT CURRENT_TIMESTAMP','updated_at'=>'TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'
        ] as $col=>$def) ensureColumn($db,$dbName,'pengaduan',$col,$def,$logs);
        $db->query('ALTER TABLE pengaduan MODIFY nama LONGTEXT NOT NULL, MODIFY whatsapp LONGTEXT NOT NULL, MODIFY isi LONGTEXT NOT NULL, MODIFY catatan_admin LONGTEXT NULL');
        ensureIndex($db,$dbName,'pengaduan','idx_pengaduan_status_tanggal','INDEX `idx_pengaduan_status_tanggal` (`status`,`created_at`)',$logs);
        ensureIndex($db,$dbName,'pengaduan','idx_pengaduan_phone_hash','INDEX `idx_pengaduan_phone_hash` (`whatsapp_hash`)',$logs);

        // ------------------------------------------------------
        // WA.ME SEKDES
        // ------------------------------------------------------
        $db->query("CREATE TABLE IF NOT EXISTS whatsapp_link_settings (
            id TINYINT UNSIGNED PRIMARY KEY,
            sekdes_name VARCHAR(120) NULL,
            sekdes_whatsapp LONGTEXT NULL,
            aktif TINYINT(1) NOT NULL DEFAULT 0,
            template_layanan TEXT NOT NULL,
            template_pengaduan TEXT NOT NULL,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
        foreach ([
            'sekdes_name'=>'VARCHAR(120) NULL','sekdes_whatsapp'=>'LONGTEXT NULL','aktif'=>'TINYINT(1) NOT NULL DEFAULT 0',
            'template_layanan'=>'TEXT NULL','template_pengaduan'=>'TEXT NULL','updated_at'=>'TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'
        ] as $col=>$def) ensureColumn($db,$dbName,'whatsapp_link_settings',$col,$def,$logs);

        $templateLayanan = "Halo Bapak/Ibu Sekdes Desa Kedungkumpul.\n\nSaya {nama} telah mengajukan pelayanan melalui website desa.\nKode pengajuan: {kode}\nJenis layanan: {layanan}\n\nMohon dapat ditindaklanjuti. Terima kasih.";
        $templatePengaduan = "Halo Bapak/Ibu Sekdes Desa Kedungkumpul.\n\nSaya {nama} telah mengirim pengaduan melalui website desa.\nKode pengaduan: {kode}\nKategori: {kategori}\n\nMohon dapat ditindaklanjuti. Terima kasih.";
        $waStmt = $db->prepare("INSERT INTO whatsapp_link_settings (id,sekdes_name,aktif,template_layanan,template_pengaduan) VALUES (1,'Sekretaris Desa',0,?,?) ON DUPLICATE KEY UPDATE id=id");
        $waStmt->bind_param('ss',$templateLayanan,$templatePengaduan);
        $waStmt->execute();
        $logs[] = 'Pengaturan WhatsApp Sekdes siap.';

        // Tabel notifikasi lama tetap dipertahankan agar data versi sebelumnya tidak hilang.
        $db->query("CREATE TABLE IF NOT EXISTS notification_logs (
            id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            submission_type VARCHAR(30) NOT NULL,
            submission_code VARCHAR(50) NOT NULL,
            recipient_role VARCHAR(30) NOT NULL,
            success TINYINT(1) NOT NULL DEFAULT 0,
            error_summary VARCHAR(255) NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

        // ------------------------------------------------------
        // LOGIN & AUDIT
        // ------------------------------------------------------
        $db->query("CREATE TABLE IF NOT EXISTS login_attempts (
            id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            identity VARCHAR(150) NOT NULL,
            ip_address VARCHAR(45) NOT NULL,
            success TINYINT(1) NOT NULL DEFAULT 0,
            attempted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
        ensureIndex($db,$dbName,'login_attempts','idx_login_lookup','INDEX `idx_login_lookup` (`identity`,`ip_address`,`success`,`attempted_at`)',$logs);
        ensureIndex($db,$dbName,'login_attempts','idx_login_time','INDEX `idx_login_time` (`attempted_at`)',$logs);

        $db->query("CREATE TABLE IF NOT EXISTS audit_logs (
            id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            admin_id INT UNSIGNED NULL,
            action VARCHAR(80) NOT NULL,
            entity VARCHAR(80) NULL,
            entity_id INT NULL,
            details VARCHAR(500) NULL,
            ip_address VARCHAR(45) NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
        ensureColumn($db,$dbName,'audit_logs','ip_address','VARCHAR(45) NULL',$logs);
        ensureIndex($db,$dbName,'audit_logs','idx_audit_admin_time','INDEX `idx_audit_admin_time` (`admin_id`,`created_at`)',$logs);
        ensureIndex($db,$dbName,'audit_logs','idx_audit_time','INDEX `idx_audit_time` (`created_at`)',$logs);

        // Relasi ditambahkan terakhir supaya tabel/kolom sudah pasti tersedia.
        ensureConstraint($db,$dbName,'aparatur','fk_aparatur_dusun','FOREIGN KEY (`dusun_id`) REFERENCES `dusun`(`id`) ON DELETE SET NULL',$logs);
        ensureConstraint($db,$dbName,'umkm','fk_umkm_dusun','FOREIGN KEY (`dusun_id`) REFERENCES `dusun`(`id`) ON DELETE SET NULL',$logs);
        ensureConstraint($db,$dbName,'pengajuan_layanan','fk_pengajuan_jenis','FOREIGN KEY (`pelayanan_id`) REFERENCES `pelayanan_jenis`(`id`) ON DELETE SET NULL',$logs);
        ensureConstraint($db,$dbName,'audit_logs','fk_audit_admin','FOREIGN KEY (`admin_id`) REFERENCES `admins`(`id`) ON DELETE SET NULL',$logs);

        $db->query('SET FOREIGN_KEY_CHECKS=1');
        $db->close();

        $done = true;
    } catch (Throwable $e) {
        $error = $e->getMessage();
    }
}
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Perbaiki Database Kedungkumpul</title>
<style>
*{box-sizing:border-box}body{margin:0;background:#f3f7f5;color:#17231f;font-family:Arial,sans-serif;padding:24px}.wrap{max-width:850px;margin:30px auto}.card{background:#fff;border:1px solid #dce5e1;border-radius:20px;padding:30px;box-shadow:0 20px 60px rgba(8,55,41,.08)}h1{margin-top:0}p{line-height:1.65}.btn{display:inline-block;border:0;border-radius:12px;background:#0d6047;color:#fff;padding:14px 20px;font-weight:800;cursor:pointer}.ok{background:#e7f6ee;color:#0a6242;padding:15px;border-radius:12px;margin:15px 0}.err{background:#fff0ef;color:#9b2c25;padding:15px;border-radius:12px;margin:15px 0}.logs{background:#f7faf8;border:1px solid #e0e8e4;padding:15px;border-radius:12px;max-height:360px;overflow:auto}.logs div{padding:7px 0;border-bottom:1px solid #e6ece9;font-size:13px}.next{margin-top:25px;padding-top:20px;border-top:1px solid #e0e8e4}code{background:#edf3f0;padding:3px 7px;border-radius:6px}.warn{background:#fff8e5;border:1px solid #ead99f;color:#695500;padding:14px;border-radius:12px}
</style>
</head>
<body>
<div class="wrap"><div class="card">
<h1>Perbaikan Database Desa Kedungkumpul</h1>
<p>Halaman ini memperbaiki tabel dan kolom database tanpa menghapus data yang sudah ada. Anda tidak perlu import file upgrade satu per satu di phpMyAdmin.</p>
<div class="warn"><strong>Sebelum menjalankan:</strong> pastikan MySQL pada XAMPP sudah berwarna hijau/Running.</div>
<?php if ($error): ?><div class="err"><strong>Gagal:</strong> <?= h($error) ?></div><?php endif; ?>
<?php if ($done): ?>
<div class="ok"><strong>Berhasil.</strong> Struktur database sudah diperiksa dan diperbaiki.</div>
<div class="logs"><?php foreach ($logs as $item): ?><div>✓ <?= h($item) ?></div><?php endforeach; ?></div>
<div class="next">
<p>Selanjutnya buka:</p>
<p><a class="btn" href="admin/login.php">Buka Login Admin</a></p>
<p>Jika belum pernah membuat akun admin, buka <code>admin/setup-admin.php</code>.</p>
</div>
<?php else: ?>
<form method="post" onsubmit="return confirm('Periksa dan perbaiki database sekarang? Data lama tidak akan sengaja dihapus.');">
<button class="btn" type="submit">Periksa & Perbaiki Database</button>
</form>
<?php endif; ?>
</div></div>
</body>
</html>
