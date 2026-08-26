<?php
$slug = trim((string)($_GET['slug'] ?? ''));
header('Location: ../dusun-detail.php?slug=' . urlencode($slug), true, 302);
exit;
