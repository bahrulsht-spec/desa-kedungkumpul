<?php
require_once '../../config/functions.php';
require_admin_relative('../login.php');
require_editor();

$id=(int)($_GET['id']??0);$q=$conn->prepare("SELECT * FROM aparatur WHERE id=?");$q->bind_param('i',$id);$q->execute();$r=$q->get_result()->fetch_assoc();if(!$r)exit('Aparatur tidak ditemukan.');
$adminPageTitle='Edit Aparatur';$adminActive='aparatur';$adminBase='../../';$error=null;

if($_SERVER['REQUEST_METHOD']==='POST'){
    verify_csrf();$nama=trim((string)($_POST['nama']??''));$jab=trim((string)($_POST['jabatan']??''));
    if($nama===''||$jab==='')$error='Nama dan jabatan wajib diisi.';
    else try{
        $currentFoto=$r['foto']??null;if(!empty($_POST['hapus_foto'])&&$currentFoto){delete_uploaded_file($currentFoto);$currentFoto=null;}
        $foto=upload_image($_FILES['foto']??[],'aparatur',$currentFoto);
        $did=($_POST['dusun_id']??'')!==''?(int)$_POST['dusun_id']:null;$tel=trim((string)($_POST['telepon']??''));$email=trim((string)($_POST['email']??''));$alamat=trim((string)($_POST['alamat']??''));$ur=(int)($_POST['urutan']??0);$aktif=isset($_POST['aktif'])?1:0;
        $st=$conn->prepare("UPDATE aparatur SET dusun_id=?,nama=?,jabatan=?,foto=?,telepon=?,email=?,alamat=?,urutan=?,aktif=? WHERE id=?");
        $st->bind_param('issssssiii',$did,$nama,$jab,$foto,$tel,$email,$alamat,$ur,$aktif,$id);$st->execute();audit_log($conn,'update','aparatur',$id,'Mengubah aparatur: '.$nama);flash('success','Aparatur diperbarui.');redirect('index.php');
    }catch(Throwable $e){error_log('[Admin Aparatur] '.$e->getMessage());$error='Data tidak dapat disimpan.';}
}
$dusunOptions=$conn->query("SELECT id,nama FROM dusun ORDER BY urutan,nama");
include '../includes/header.php';
?>
<?php if($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
<section class="panel"><form class="form-grid" method="post" enctype="multipart/form-data"><?= csrf_field() ?>
<div class="form-grid two"><label>Nama Lengkap<input name="nama" value="<?= e($r['nama']??'') ?>" required></label><label>Jabatan<input name="jabatan" value="<?= e($r['jabatan']??'') ?>" required></label><label>Lingkup<select name="dusun_id"><option value="">Pemerintah Desa</option><?php while($d=$dusunOptions->fetch_assoc()): ?><option value="<?= (int)$d['id'] ?>" <?= (int)($r['dusun_id']??0)===(int)$d['id']?'selected':'' ?>><?= e($d['nama']) ?></option><?php endwhile; ?></select></label><label>Urutan<input type="number" name="urutan" value="<?= e($r['urutan']??0) ?>"></label><label>Telepon / WhatsApp<input name="telepon" value="<?= e($r['telepon']??'') ?>"></label><label>Email<input type="email" name="email" value="<?= e($r['email']??'') ?>"></label></div>
<label>Alamat / Keterangan<textarea name="alamat" rows="3"><?= e($r['alamat']??'') ?></textarea></label>
<label>Foto Aparatur<input type="file" name="foto" accept="image/*"><?php if(!empty($r['foto'])): ?><img class="preview-image" src="../../<?= e($r['foto']) ?>"><label class="delete-file-option"><input type="checkbox" name="hapus_foto" value="1"> Hapus foto saat ini</label><?php endif; ?></label>
<label class="checkbox-row"><input type="checkbox" name="aktif" value="1" <?= !isset($r['aktif'])||$r['aktif']?'checked':'' ?>> Tampilkan di website</label>
<div class="actions"><button class="btn btn-primary">Simpan</button><a class="btn btn-light" href="index.php">Kembali</a></div>
</form></section><?php include '../includes/footer.php'; ?>
