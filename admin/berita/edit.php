<?php
require_once '../../config/functions.php';
require_admin_relative('../login.php');
require_editor();

$id = (int)($_GET['id'] ?? 0);
$q = $conn->prepare("SELECT * FROM berita WHERE id=?");
$q->bind_param('i', $id);
$q->execute();
$r = $q->get_result()->fetch_assoc();
if (!$r) exit('Berita tidak ditemukan.');

$adminPageTitle = 'Edit Berita';
$adminActive = 'berita';
$adminBase = '../../';
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $judul = trim((string)($_POST['judul'] ?? ''));
    $ring = trim((string)($_POST['ringkasan'] ?? ''));
    $isi = trim((string)($_POST['isi'] ?? ''));
    $lok = trim((string)($_POST['lokasi_nama'] ?? ''));
    $alamat = trim((string)($_POST['alamat'] ?? ''));
    $lat = trim((string)($_POST['latitude'] ?? '')) ?: null;
    $lng = trim((string)($_POST['longitude'] ?? '')) ?: null;
    $status = ($_POST['status'] ?? 'draft') === 'publish' ? 'publish' : 'draft';

    if ($judul === '' || $isi === '') {
        $error = 'Judul dan isi wajib diisi.';
    } else {
        try {
            $currentImage = $r['gambar'] ?? null;
            if (!empty($_POST['hapus_gambar']) && $currentImage) {
                delete_uploaded_file($currentImage);
                $currentImage = null;
            }
            $img = upload_image($_FILES['gambar'] ?? [], 'berita', $currentImage);

            $slug = unique_slug($conn, 'berita', $judul, $id);
            $pub = $status === 'publish' ? ($r['published_at'] ?: date('Y-m-d H:i:s')) : null;

            $st = $conn->prepare(
                "UPDATE berita SET judul=?,slug=?,ringkasan=?,isi=?,gambar=?,lokasi_nama=?,alamat=?,latitude=?,longitude=?,status=?,published_at=? WHERE id=?"
            );
            $st->bind_param('sssssssssssi', $judul,$slug,$ring,$isi,$img,$lok,$alamat,$lat,$lng,$status,$pub,$id);
            $st->execute();

            audit_log($conn, 'update', 'berita', $id, 'Mengubah berita: ' . $judul);
            flash('success', 'Berita berhasil diperbarui.');
            redirect('index.php');
        } catch (Throwable $e) {
            error_log('[Admin Berita] ' . $e->getMessage());
            $error = 'Data tidak dapat disimpan. Periksa kembali isian dan file upload.';
        }
    }
}

include '../includes/header.php';
?>
<?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
<section class="panel">
<form class="form-grid" method="post" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <label>Judul<input name="judul" value="<?= e($r['judul']) ?>" required></label>
    <label>Ringkasan<textarea name="ringkasan" rows="3"><?= e($r['ringkasan']) ?></textarea></label>
    <label>Isi<textarea name="isi" rows="13" required><?= e($r['isi']) ?></textarea></label>

    <div class="form-grid two">
        <label>Gambar Berita
            <input type="file" name="gambar" accept="image/*">
            <?php if ($r['gambar']): ?>
                <img class="preview-image" src="../../<?= e($r['gambar']) ?>" alt="">
                <label class="delete-file-option"><input type="checkbox" name="hapus_gambar" value="1"> Hapus gambar saat ini</label>
            <?php endif; ?>
        </label>
        <label>Status
            <select name="status">
                <option value="draft" <?= $r['status']==='draft'?'selected':'' ?>>Draft</option>
                <option value="publish" <?= $r['status']==='publish'?'selected':'' ?>>Publish</option>
            </select>
        </label>
    </div>

    <h3>Lokasi Berita / Kegiatan</h3>
    <div class="form-grid two">
        <label>Nama Lokasi<input name="lokasi_nama" value="<?= e($r['lokasi_nama']) ?>"></label>
        <label>Alamat<input name="alamat" value="<?= e($r['alamat']) ?>"></label>
        <label>Latitude<input name="latitude" value="<?= e($r['latitude']) ?>"></label>
        <label>Longitude<input name="longitude" value="<?= e($r['longitude']) ?>"></label>
    </div>

    <div class="actions"><button class="btn btn-primary">Simpan Perubahan</button><a class="btn btn-light" href="index.php">Kembali</a></div>
</form>
</section>
<?php include '../includes/footer.php'; ?>
