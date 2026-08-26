<?php
require_once '../config/functions.php';
require_admin_relative('login.php');

$adminId = (int)$_SESSION['admin_id'];

$stmt = $conn->prepare("SELECT id,nama,username,email,role,recovery_hash FROM admins WHERE id=? LIMIT 1");
$stmt->bind_param('i', $adminId);
$stmt->execute();
$admin = $stmt->get_result()->fetch_assoc();

if (!$admin) {
    destroy_admin_session();
    redirect('login.php');
}

$adminPageTitle = 'Profil Saya';
$adminActive = 'profil';
$adminBase = '../';
$error = null;
$newRecovery = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $action = (string)($_POST['action'] ?? 'profile');

    if ($action === 'recovery') {
        $newRecovery = generate_recovery_code();
        $recoveryHash = password_hash($newRecovery, PASSWORD_DEFAULT);

        $up = $conn->prepare("UPDATE admins SET recovery_hash=? WHERE id=?");
        $up->bind_param('si', $recoveryHash, $adminId);
        $up->execute();

        audit_log($conn, 'reset_recovery', 'admin', $adminId, 'Membuat kode pemulihan baru untuk akun sendiri');
    } else {
        $nama = trim((string)($_POST['nama'] ?? ''));
        $email = normalize_email($_POST['email'] ?? null);
        $currentPassword = (string)($_POST['current_password'] ?? '');
        $newPassword = (string)($_POST['new_password'] ?? '');
        $confirm = (string)($_POST['confirm_password'] ?? '');

        if ($nama === '') {
            $error = 'Nama tidak boleh kosong.';
        } elseif ($newPassword !== '') {
            $verifyStmt = $conn->prepare("SELECT password FROM admins WHERE id=? LIMIT 1");
            $verifyStmt->bind_param('i', $adminId);
            $verifyStmt->execute();
            $currentHash = $verifyStmt->get_result()->fetch_assoc()['password'] ?? '';

            if (!password_verify($currentPassword, $currentHash)) {
                $error = 'Password saat ini salah.';
            } elseif (!strong_enough_password($newPassword)) {
                $error = 'Password baru minimal 10 karakter.';
            } elseif ($newPassword !== $confirm) {
                $error = 'Konfirmasi password baru tidak sama.';
            } else {
                $newHash = password_hash($newPassword, PASSWORD_DEFAULT);
                $up = $conn->prepare("UPDATE admins SET nama=?,email=?,password=? WHERE id=?");
                $up->bind_param('sssi', $nama, $email, $newHash, $adminId);
                $up->execute();

                $_SESSION['admin_nama'] = $nama;
                audit_log($conn, 'update_password', 'admin', $adminId, 'Mengubah profil dan password sendiri');
                flash('success', 'Profil dan password berhasil diperbarui.');
                redirect('profil.php');
            }
        } else {
            try {
                $up = $conn->prepare("UPDATE admins SET nama=?,email=? WHERE id=?");
                $up->bind_param('ssi', $nama, $email, $adminId);
                $up->execute();

                $_SESSION['admin_nama'] = $nama;
                audit_log($conn, 'update', 'admin', $adminId, 'Mengubah profil sendiri');
                flash('success', 'Profil berhasil diperbarui.');
                redirect('profil.php');
            } catch (Throwable $e) {
                error_log('[Admin Profil] ' . $e->getMessage());
                $error = 'Email mungkin sudah digunakan oleh akun lain.';
            }
        }
    }
}

include 'includes/header.php';
?>
<?php if ($error): ?>
    <div class="alert alert-error"><?= e($error) ?></div>
<?php endif; ?>

<?php if ($newRecovery): ?>
    <div class="recovery-card">
        <strong>Kode pemulihan baru</strong>
        <p>Simpan kode ini di tempat aman. Kode lama otomatis tidak berlaku.</p>
        <div class="recovery-code"><?= e($newRecovery) ?></div>
    </div>
<?php endif; ?>

<section class="panel">
    <h2>Informasi Akun</h2>

    <form class="form-grid" method="post">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="profile">

        <label>Username
            <input value="<?= e($admin['username']) ?>" disabled>
        </label>

        <div class="form-grid two">
            <label>Nama
                <input name="nama" value="<?= e($admin['nama']) ?>" required>
            </label>

            <label>Email
                <input type="email" name="email" value="<?= e($admin['email'] ?? '') ?>">
            </label>
        </div>

        <h3>Ganti Password (opsional)</h3>
        <p class="muted">Kosongkan bagian ini jika Anda tidak ingin mengganti password.</p>

        <div class="form-grid two">
            <label>Password Saat Ini
                <input type="password" name="current_password" autocomplete="current-password">
            </label>

            <label>Password Baru
                <input type="password" name="new_password" autocomplete="new-password">
            </label>

            <label>Ulangi Password Baru
                <input type="password" name="confirm_password" autocomplete="new-password">
            </label>
        </div>

        <button class="btn btn-primary" type="submit">Simpan Profil</button>
    </form>
</section>

<section class="panel">
    <h2>Kode Pemulihan</h2>
    <p class="muted">
        Buat kode baru jika kode pemulihan sebelumnya hilang atau Anda ingin menggantinya.
        Setelah kode baru dibuat, kode lama langsung tidak berlaku.
    </p>

    <form method="post" onsubmit="return confirm('Buat kode pemulihan baru? Kode lama akan tidak berlaku.');">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="recovery">
        <button class="btn btn-dark" type="submit">Buat Kode Pemulihan Baru</button>
    </form>
</section>

<?php include 'includes/footer.php'; ?>
