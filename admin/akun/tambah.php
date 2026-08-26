<?php
require_once '../../config/functions.php';
require_admin_relative('../login.php');
require_superadmin();

$adminPageTitle = 'Tambah Akun Admin';
$adminActive = 'akun';
$adminBase = '../../';
$error = null;
$recovery = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $nama = trim((string)($_POST['nama'] ?? ''));
    $username = trim((string)($_POST['username'] ?? ''));
    $email = normalize_email($_POST['email'] ?? null);
    $password = (string)($_POST['password'] ?? '');
    $requestedRole = (string)($_POST['role'] ?? 'admin');
    $role = in_array($requestedRole, ['superadmin','admin','pejabat'], true) ? $requestedRole : 'admin';

    if ($nama === '' || $username === '' || $password === '') {
        $error = 'Nama, username, dan password wajib diisi.';
    } elseif (!valid_username($username)) {
        $error = 'Username minimal 4 karakter dan hanya boleh huruf, angka, titik, garis bawah, atau strip.';
    } elseif (!strong_enough_password($password)) {
        $error = 'Password minimal 10 karakter.';
    } else {
        try {
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);
            $recovery = generate_recovery_code();
            $recoveryHash = password_hash($recovery, PASSWORD_DEFAULT);

            $stmt = $conn->prepare(
                "INSERT INTO admins(nama,username,email,password,role,recovery_hash)
                 VALUES(?,?,?,?,?,?)"
            );
            $stmt->bind_param(
                'ssssss',
                $nama,
                $username,
                $email,
                $passwordHash,
                $role,
                $recoveryHash
            );
            $stmt->execute();

            audit_log(
                $conn,
                'create',
                'admin',
                (int)$stmt->insert_id,
                'Membuat akun admin ' . $username
            );
        } catch (Throwable $e) {
            error_log('[Tambah Akun] ' . $e->getMessage());
            $recovery = null;
            $error = 'Username atau email sudah digunakan.';
        }
    }
}

include '../includes/header.php';
?>
<?php if ($error): ?>
    <div class="alert alert-error"><?= e($error) ?></div>
<?php endif; ?>

<?php if ($recovery && !$error): ?>
    <section class="panel">
        <div class="recovery-card">
            <strong>Akun berhasil dibuat.</strong>
            <p>Berikan kode pemulihan berikut kepada pemilik akun dan minta disimpan di tempat aman:</p>
            <div class="recovery-code"><?= e($recovery) ?></div>
            <a class="btn btn-primary" href="index.php">Kembali ke Akun Admin</a>
        </div>
    </section>
<?php else: ?>
    <section class="panel">
        <form class="form-grid" method="post">
            <?= csrf_field() ?>

            <label>Nama
                <input name="nama" maxlength="100" required>
            </label>

            <div class="form-grid two">
                <label>Username
                    <input name="username" maxlength="50" required>
                </label>

                <label>Email
                    <input type="email" name="email" maxlength="150">
                </label>

                <label>Password awal
                    <input type="password" name="password" required>
                </label>

                <label>Role
                    <select name="role">
                        <option value="admin">Admin / Operator Konten</option>
                        <option value="pejabat">Pejabat (lihat pelayanan & pengaduan)</option>
                        <option value="superadmin">Super Admin</option>
                    </select>
                </label>
            </div>

            <p class="muted">Password minimal 10 karakter.</p>

            <button class="btn btn-primary" type="submit">Buat Akun</button>
        </form>
    </section>
<?php endif; ?>

<?php include '../includes/footer.php'; ?>
