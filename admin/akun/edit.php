<?php
require_once '../../config/functions.php';
require_admin_relative('../login.php');
require_superadmin();

$id = (int)($_GET['id'] ?? 0);

$stmt = $conn->prepare("SELECT * FROM admins WHERE id=? LIMIT 1");
$stmt->bind_param('i', $id);
$stmt->execute();
$account = $stmt->get_result()->fetch_assoc();

if (!$account) {
    exit('Akun tidak ditemukan.');
}

$adminPageTitle = 'Edit Akun Admin';
$adminActive = 'akun';
$adminBase = '../../';
$error = null;
$newRecovery = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $action = (string)($_POST['action'] ?? 'save');

    if ($action === 'recovery') {
        $newRecovery = generate_recovery_code();
        $recoveryHash = password_hash($newRecovery, PASSWORD_DEFAULT);

        $up = $conn->prepare("UPDATE admins SET recovery_hash=? WHERE id=?");
        $up->bind_param('si', $recoveryHash, $id);
        $up->execute();

        audit_log($conn, 'reset_recovery', 'admin', $id, 'Mereset kode pemulihan akun ' . $account['username']);
    } else {
        $nama = trim((string)($_POST['nama'] ?? ''));
        $email = normalize_email($_POST['email'] ?? null);
        $requestedRole = (string)($_POST['role'] ?? 'admin');
        $role = in_array($requestedRole, ['superadmin','admin','pejabat'], true) ? $requestedRole : 'admin';
        $newPassword = (string)($_POST['new_password'] ?? '');

        if ($nama === '') {
            $error = 'Nama tidak boleh kosong.';
        } elseif ($account['role'] === 'superadmin' && $role !== 'superadmin' && superadmin_count($conn) <= 1) {
            $error = 'Tidak dapat menurunkan role Super Admin terakhir.';
        } elseif ($newPassword !== '' && !strong_enough_password($newPassword)) {
            $error = 'Password baru minimal 10 karakter.';
        } else {
            try {
                if ($newPassword !== '') {
                    $passwordHash = password_hash($newPassword, PASSWORD_DEFAULT);

                    $up = $conn->prepare(
                        "UPDATE admins SET nama=?,email=?,role=?,password=? WHERE id=?"
                    );
                    $up->bind_param('ssssi', $nama, $email, $role, $passwordHash, $id);
                    $up->execute();

                    audit_log($conn, 'update_password', 'admin', $id, 'Mengubah akun dan password ' . $account['username']);
                } else {
                    $up = $conn->prepare(
                        "UPDATE admins SET nama=?,email=?,role=? WHERE id=?"
                    );
                    $up->bind_param('sssi', $nama, $email, $role, $id);
                    $up->execute();

                    audit_log($conn, 'update', 'admin', $id, 'Mengubah akun ' . $account['username']);
                }

                if ($id === (int)$_SESSION['admin_id']) {
                    $_SESSION['admin_nama'] = $nama;
                    $_SESSION['admin_role'] = $role;
                }

                flash('success', 'Akun berhasil diperbarui.');
                redirect('index.php');
            } catch (Throwable $e) {
                error_log('[Edit Akun] ' . $e->getMessage());
                $error = 'Email mungkin sudah digunakan oleh akun lain.';
            }
        }
    }
}

include '../includes/header.php';
?>
<?php if ($error): ?>
    <div class="alert alert-error"><?= e($error) ?></div>
<?php endif; ?>

<?php if ($newRecovery): ?>
    <div class="recovery-card">
        <strong>Kode pemulihan baru</strong>
        <div class="recovery-code"><?= e($newRecovery) ?></div>
        <p>Kode lama otomatis tidak berlaku.</p>
    </div>
<?php endif; ?>

<section class="panel">
    <form class="form-grid" method="post">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="save">

        <label>Username
            <input value="<?= e($account['username']) ?>" disabled>
        </label>

        <div class="form-grid two">
            <label>Nama
                <input name="nama" value="<?= e($account['nama']) ?>" required>
            </label>

            <label>Email
                <input type="email" name="email" value="<?= e($account['email'] ?? '') ?>">
            </label>

            <label>Role
                <select name="role">
                    <option value="admin" <?= $account['role']==='admin'?'selected':'' ?>>Admin / Operator Konten</option>
                    <option value="pejabat" <?= $account['role']==='pejabat'?'selected':'' ?>>Pejabat (lihat pelayanan & pengaduan)</option>
                    <option value="superadmin" <?= $account['role']==='superadmin'?'selected':'' ?>>Super Admin</option>
                </select>
            </label>

            <label>Password Baru
                <input type="password" name="new_password" placeholder="Kosongkan jika tidak diganti">
            </label>
        </div>

        <button class="btn btn-primary" type="submit">Simpan Akun</button>
    </form>
</section>

<section class="panel">
    <h2>Reset Kode Pemulihan</h2>
    <p class="muted">Gunakan jika pemilik akun kehilangan kode pemulihan.</p>

    <form method="post" onsubmit="return confirm('Buat kode pemulihan baru untuk akun ini?');">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="recovery">
        <button class="btn btn-dark" type="submit">Buat Kode Pemulihan Baru</button>
    </form>
</section>

<?php include '../includes/footer.php'; ?>
