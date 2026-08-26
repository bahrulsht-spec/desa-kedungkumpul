<?php
require_once '../../config/functions.php';
require_admin_relative('../login.php');
require_editor();

$adminPageTitle='Tambah Dusun';$adminActive='dusun';$adminBase='../../';$error=null;$r=$_POST;

if($_SERVER['REQUEST_METHOD']==='POST'){
    verify_csrf();
    $nama=trim((string)($_POST['nama']??''));
    if($nama===''){$error='Nama dusun wajib diisi.';}
    else try{
        $img=upload_image($_FILES['gambar']??[],'dusun');
        $slug=unique_slug($conn,'dusun',$nama);
        $ring=trim((string)($_POST['ringkasan']??''));$profil=trim((string)($_POST['profil']??''));$sejarah=trim((string)($_POST['sejarah']??''));$kep=trim((string)($_POST['kepala_dusun']??''));
        $laki=($_POST['jumlah_laki_laki']??'')!==''?(int)$_POST['jumlah_laki_laki']:null;
        $perempuan=($_POST['jumlah_perempuan']??'')!==''?(int)$_POST['jumlah_perempuan']:null;
        $pend=($laki!==null&&$perempuan!==null)?$laki+$perempuan:((($_POST['jumlah_penduduk']??'')!=='')?(int)$_POST['jumlah_penduduk']:null);
        $kk=($_POST['jumlah_kk']??'')!==''?(int)$_POST['jumlah_kk']:null;$rw=($_POST['jumlah_rw']??'')!==''?(int)$_POST['jumlah_rw']:null;$rt=($_POST['jumlah_rt']??'')!==''?(int)$_POST['jumlah_rt']:null;
        $pot=trim((string)($_POST['potensi']??''));$fas=trim((string)($_POST['fasilitas']??''));$alamat=trim((string)($_POST['alamat']??''));$lat=trim((string)($_POST['latitude']??''))?:null;$lng=trim((string)($_POST['longitude']??''))?:null;$ur=(int)($_POST['urutan']??0);$aktif=isset($_POST['aktif'])?1:0;
        $st=$conn->prepare("INSERT INTO dusun(nama,slug,ringkasan,profil,sejarah,kepala_dusun,jumlah_penduduk,jumlah_laki_laki,jumlah_perempuan,jumlah_kk,jumlah_rw,jumlah_rt,potensi,fasilitas,alamat,latitude,longitude,gambar,urutan,aktif) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
        $st->bind_param('ssssssiiiiiissssssii',$nama,$slug,$ring,$profil,$sejarah,$kep,$pend,$laki,$perempuan,$kk,$rw,$rt,$pot,$fas,$alamat,$lat,$lng,$img,$ur,$aktif);
        $st->execute();audit_log($conn,'create','dusun',(int)$st->insert_id,'Menambah dusun: '.$nama);flash('success','Dusun ditambahkan.');redirect('index.php');
    }catch(Throwable $e){error_log('[Admin Dusun] '.$e->getMessage());$error='Data tidak dapat disimpan. Buka setup-database.php untuk memeriksa struktur database.';}
}
include '../includes/header.php';?>
<?php if($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
<section class="panel"><div class="panel-head"><div><h2>Data Profil Dusun</h2><p class="muted">Format pendataan untuk Kepala Dusun/Kasun.</p></div></div>
<form class="form-grid" method="post" enctype="multipart/form-data"><?= csrf_field() ?>
<div class="form-grid two">
<label>Nama Dusun<input name="nama" value="<?= e($r['nama']??'') ?>" placeholder="Contoh: Dusun Kedung" required></label><label>Urutan<input type="number" name="urutan" value="<?= e($r['urutan']??0) ?>"></label>
<label>Kepala Dusun / Kasun<input name="kepala_dusun" value="<?= e($r['kepala_dusun']??'') ?>"></label>
<label>Total Penduduk<input type="number" id="jumlahPenduduk" name="jumlah_penduduk" value="<?= e($r['jumlah_penduduk']??'') ?>" readonly><small>Otomatis: laki-laki + perempuan.</small></label>
<label>Jumlah Penduduk Laki-laki<input type="number" min="0" id="jumlahLaki" name="jumlah_laki_laki" value="<?= e($r['jumlah_laki_laki']??'') ?>"></label>
<label>Jumlah Penduduk Perempuan<input type="number" min="0" id="jumlahPerempuan" name="jumlah_perempuan" value="<?= e($r['jumlah_perempuan']??'') ?>"></label>
<label>Jumlah KK<input type="number" min="0" name="jumlah_kk" value="<?= e($r['jumlah_kk']??'') ?>"></label>
<label>Jumlah RT<input type="number" min="0" name="jumlah_rt" value="<?= e($r['jumlah_rt']??'') ?>"></label>
<label>Jumlah RW<input type="number" min="0" name="jumlah_rw" value="<?= e($r['jumlah_rw']??'') ?>"></label>
<label>Foto Dusun<input type="file" name="gambar" accept="image/*"></label>
</div>
<label>Ringkasan<textarea name="ringkasan" rows="3"><?= e($r['ringkasan']??'') ?></textarea></label><label>Profil Lengkap<textarea name="profil" rows="8"><?= e($r['profil']??'') ?></textarea></label><label>Sejarah<textarea name="sejarah" rows="6"><?= e($r['sejarah']??'') ?></textarea></label>
<label>Potensi (1 baris = 1 item)<textarea name="potensi" rows="6"><?= e($r['potensi']??'') ?></textarea></label><label>Fasilitas (1 baris = 1 item)<textarea name="fasilitas" rows="6"><?= e($r['fasilitas']??'') ?></textarea></label>
<h3>Lokasi Dusun</h3><label>Alamat / Keterangan Lokasi<textarea name="alamat" rows="3"><?= e($r['alamat']??'') ?></textarea></label><div class="form-grid two"><label>Latitude<input name="latitude" value="<?= e($r['latitude']??'') ?>"></label><label>Longitude<input name="longitude" value="<?= e($r['longitude']??'') ?>"></label></div>
<label class="checkbox-row"><input type="checkbox" name="aktif" value="1" <?= !isset($r['aktif'])||$r['aktif']?'checked':'' ?>> Tampilkan dusun di website</label><div class="actions"><button class="btn btn-primary">Simpan</button><a class="btn btn-light" href="index.php">Kembali</a></div>
</form></section>
<script>function hitung(){const l=document.getElementById('jumlahLaki'),p=document.getElementById('jumlahPerempuan'),t=document.getElementById('jumlahPenduduk');if((l.value!==''||p.value!=='')&&t)t.value=(parseInt(l.value||0,10)+parseInt(p.value||0,10));}document.getElementById('jumlahLaki')?.addEventListener('input',hitung);document.getElementById('jumlahPerempuan')?.addEventListener('input',hitung);hitung();</script>
<?php include '../includes/footer.php'; ?>