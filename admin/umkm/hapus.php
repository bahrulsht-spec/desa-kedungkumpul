<?php
require_once '../../config/functions.php';require_admin_relative('../login.php');
require_editor();if($_SERVER['REQUEST_METHOD']!=='POST')redirect('index.php');verify_csrf();$id=(int)($_POST['id']??0);$st=$conn->prepare("DELETE FROM umkm WHERE id=?");$st->bind_param('i',$id);$st->execute();audit_log($conn,'delete','umkm',$id,'Menghapus UMKM');flash('success','UMKM dihapus.');redirect('index.php');
