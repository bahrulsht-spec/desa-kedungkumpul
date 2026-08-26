<?php
require_once '../../config/functions.php';
require_admin_relative('../login.php');
require_editor();

$id=(int)($_GET['id']??0);$q=$conn->prepare("SELECT * FROM umkm WHERE id=?");$q->bind_param('i',$id);$q->execute();$r=$q->get_result()->fetch_assoc();if(!$r)exit('UMKM tidak ditemukan.');
$adminPageTitle='Edit UMKM';$adminActive='umkm';$adminBase='../../';$error=null;

if($_SERVER['REQUEST_METHOD']==='POST'){
    verify_csrf();$nama=trim((string)($_POST['nama']??''));
    if($nama==='')$error='Nama UMKM wajib diisi.';
    else try{
        $currentImage=$r['gambar']??null;if(!empty($_POST['hapus_gambar'])&&$currentImage){delete_uploaded_file($currentImage);$currentImage=null;}
        $img=upload_image($_FILES['gambar']??[],'umkm',$currentImage);$slug=unique_slug($conn,'umkm',$nama,$id);
        $did=($_POST['dusun_id']??'')!==''?(int)$_POST['dusun_id']:null;$pem=trim((string)($_POST['pemilik']??''));$kat=trim((string)($_POST['kategori']??''));$des=trim((string)($_POST['deskripsi']??''));$wa=trim((string)($_POST['whatsapp']??''));$ig=trim((string)($_POST['instagram']??''));$market=trim((string)($_POST['marketplace']??''));$alamat=trim((string)($_POST['alamat']??''));$lat=trim((string)($_POST['latitude']??''))?:null;$lng=trim((string)($_POST['longitude']??''))?:null;$ungg=isset($_POST['unggulan'])?1:0;$aktif=isset($_POST['aktif'])?1:0;
        $st=$conn->prepare("UPDATE umkm SET dusun_id=?,nama=?,slug=?,pemilik=?,kategori=?,deskripsi=?,gambar=?,whatsapp=?,instagram=?,marketplace=?,alamat=?,latitude=?,longitude=?,unggulan=?,aktif=? WHERE id=?");
        $st->bind_param('issssssssssssiii',$did,$nama,$slug,$pem,$kat,$des,$img,$wa,$ig,$market,$alamat,$lat,$lng,$ungg,$aktif,$id);$st->execute();audit_log($conn,'update','umkm',$id,'Mengubah UMKM: '.$nama);flash('success','UMKM diperbarui.');redirect('index.php');
    }catch(Throwable $e){error_log('[Admin UMKM] '.$e->getMessage());$error='Data tidak dapat disimpan.';}
}
$dusunOptions=$conn->query("SELECT id,nama FROM dusun WHERE aktif=1 ORDER BY urutan,nama");
include '../includes/header.php';
?>
<?php if($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
<section class="panel"><form class="form-grid" method="post" enctype="multipart/form-data"><?= csrf_field() ?>
<div class="form-grid two"><label>Nama UMKM<input name="nama" value="<?= e($r['nama']??'') ?>" required></label><label>Pemilik<input name="pemilik" value="<?= e($r['pemilik']??'') ?>"></label><label>Kategori<input name="kategori" value="<?= e($r['kategori']??'') ?>"></label><label>Dusun<select name="dusun_id"><option value="">-- Pilih dusun --</option><?php while($d=$dusunOptions->fetch_assoc()): ?><option value="<?= (int)$d['id'] ?>" <?= (int)($r['dusun_id']??0)===(int)$d['id']?'selected':'' ?>><?= e($d['nama']) ?></option><?php endwhile; ?></select></label></div>
<label>Deskripsi<textarea name="deskripsi" rows="8"><?= e($r['deskripsi']??'') ?></textarea></label>
<div class="form-grid two"><label>WhatsApp<input name="whatsapp" value="<?= e($r['whatsapp']??'') ?>"></label><label>Instagram URL<input name="instagram" value="<?= e($r['instagram']??'') ?>"></label><label>Marketplace / Link Pembelian<input name="marketplace" value="<?= e($r['marketplace']??'') ?>"></label><label>Foto Produk / UMKM<input type="file" name="gambar" accept="image/*"><?php if(!empty($r['gambar'])): ?><img class="preview-image" src="../../<?= e($r['gambar']) ?>"><label class="delete-file-option"><input type="checkbox" name="hapus_gambar" value="1"> Hapus foto saat ini</label><?php endif; ?></label></div>
<h3>Lokasi UMKM</h3><label>Alamat Lengkap<textarea name="alamat" rows="3"><?= e($r['alamat']??'') ?></textarea></label><div class="form-grid two"><label>Latitude<input name="latitude" value="<?= e($r['latitude']??'') ?>"></label><label>Longitude<input name="longitude" value="<?= e($r['longitude']??'') ?>"></label></div>
<div class="form-grid two"><label class="checkbox-row"><input type="checkbox" name="unggulan" value="1" <?= !empty($r['unggulan'])?'checked':'' ?>> UMKM unggulan</label><label class="checkbox-row"><input type="checkbox" name="aktif" value="1" <?= !isset($r['aktif'])||$r['aktif']?'checked':'' ?>> Tampilkan di website</label></div>
<div class="actions"><button class="btn btn-primary">Simpan</button><a class="btn btn-light" href="index.php">Kembali</a></div>
</form></section><?php include '../includes/footer.php'; ?>
