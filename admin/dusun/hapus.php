<?php
require_once '../../config/functions.php';require_admin_relative('../login.php');
require_editor();if($_SERVER['REQUEST_METHOD']!=='POST')redirect('index.php');verify_csrf();$id=(int)($_POST['id']??0);$st=$conn->prepare("DELETE FROM dusun WHERE id=?");$st->bind_param('i',$id);$st->execute();audit_log($conn,'delete','dusun',$id,'Menghapus dusun');flash('success','Dusun dihapus.');redirect('index.php');
