<?php
require_once '../../config/functions.php';
require_admin_relative('../login.php');
require_editor();

$adminPageTitle = 'Media Upload';
$adminActive = 'media';
$adminBase = '../../';
$uploadsDir = dirname(__DIR__, 2) . '/uploads';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $path = trim((string)($_POST['path'] ?? ''));
    $referenced = referenced_upload_paths($conn);

    if (in_array($path, $referenced, true)) {
        flash('error', 'File masih dipakai oleh website. Hapus melalui halaman Edit konten terkait agar database tetap konsisten.');
    } elseif (delete_uploaded_file($path)) {
        audit_log($conn, 'delete_file', 'media', null, 'Menghapus file tidak terpakai: ' . $path);
        flash('success', 'File tidak terpakai berhasil dihapus.');
    } else {
        flash('error', 'File tidak dapat dihapus.');
    }
    redirect('index.php');
}

$referenced = array_flip(referenced_upload_paths($conn));
$files = [];

if (is_dir($uploadsDir)) {
    $it = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($uploadsDir, FilesystemIterator::SKIP_DOTS)
    );
    foreach ($it as $file) {
        if (!$file->isFile()) continue;
        $name = $file->getFilename();
        if ($name === '.htaccess') continue;

        $relative = 'uploads/' . str_replace('\\', '/', substr($file->getPathname(), strlen($uploadsDir) + 1));
        $files[] = [
            'path' => $relative,
            'size' => $file->getSize(),
            'used' => isset($referenced[$relative]),
            'mtime' => $file->getMTime(),
        ];
    }
}

usort($files, fn($a,$b) => $b['mtime'] <=> $a['mtime']);

include '../includes/header.php';
?>
<section class="panel">
    <div class="panel-head"><h2>File Upload</h2></div>
    <p class="muted">File yang masih dipakai tidak dapat dihapus dari sini. Untuk foto/video aktif, buka halaman Edit konten lalu centang “Hapus file saat ini”.</p>
    <table>
        <thead><tr><th>File</th><th>Ukuran</th><th>Status</th><th>Aksi</th></tr></thead>
        <tbody>
        <?php if (!$files): ?>
            <tr><td colspan="4">Belum ada file upload.</td></tr>
        <?php else: foreach ($files as $f): ?>
            <tr>
                <td><?= e($f['path']) ?></td>
                <td><?= e(number_format($f['size']/1024, 1)) ?> KB</td>
                <td><span class="badge <?= $f['used'] ? 'badge-selesai' : 'badge-draft' ?>"><?= $f['used'] ? 'Dipakai' : 'Tidak terpakai' ?></span></td>
                <td>
                    <?php if (!$f['used']): ?>
                        <form method="post" onsubmit="return confirm('Hapus file ini permanen?')">
                            <?= csrf_field() ?>
                            <input type="hidden" name="path" value="<?= e($f['path']) ?>">
                            <button class="btn btn-danger" type="submit">Hapus File</button>
                        </form>
                    <?php else: ?>
                        <span class="muted">Hapus dari menu Edit konten</span>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; endif; ?>
        </tbody>
    </table>
</section>
<?php include '../includes/footer.php'; ?>
