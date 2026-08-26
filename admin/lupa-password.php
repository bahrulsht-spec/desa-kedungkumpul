<?php
require_once '../config/functions.php';

no_cache_headers();

$error = null;
$newRecovery = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $identity = trim((string)($_POST['identity'] ?? ''));
    $code = trim((string)($_POST['recovery'] ?? ''));
    $password = (string)($_POST['password'] ?? '');
    $confirm = (string)($_POST['confirm'] ?? '');

    $attempts = (int)($_SESSION['forgot_attempts'] ?? 0);
    $lastAttempt = (int)($_SESSION['forgot_last_attempt'] ?? 0);

    if ($lastAttempt > 0 && (time() - $lastAttempt) > 900) {
        $attempts = 0;
        $_SESSION['forgot_attempts'] = 0;
    }

    if ($attempts >= 5) {
        $error = 'Terlalu banyak percobaan reset password. Tunggu 15 menit lalu coba kembali.';
    } elseif ($identity === '' || $code === '' || $password === '') {
        $error = 'Semua kolom wajib diisi.';
    } elseif (!strong_enough_password($password)) {
        $error = 'Password baru minimal 10 karakter.';
    } elseif ($password !== $confirm) {
        $error = 'Konfirmasi password tidak sama.';
    } else {
        $_SESSION['forgot_attempts'] = $attempts + 1;
        $_SESSION['forgot_last_attempt'] = time();

        $stmt = $conn->prepare(
            "SELECT id,recovery_hash
             FROM admins
             WHERE username=? OR email=?
             LIMIT 1"
        );
        $stmt->bind_param('ss', $identity, $identity);
        $stmt->execute();
        $admin = $stmt->get_result()->fetch_assoc();

        if (!$admin || !$admin['recovery_hash'] || !password_verify($code, $admin['recovery_hash'])) {
            $error = 'Data pemulihan tidak cocok.';
        } else {
            $newHash = password_hash($password, PASSWORD_DEFAULT);
            $newRecovery = generate_recovery_code();
            $newRecoveryHash = password_hash($newRecovery, PASSWORD_DEFAULT);

            $update = $conn->prepare(
                "UPDATE admins
                 SET password=?,recovery_hash=?
                 WHERE id=?"
            );
            $update->bind_param('ssi', $newHash, $newRecoveryHash, $admin['id']);
            $update->execute();

            $_SESSION['forgot_attempts'] = 0;
            unset($_SESSION['forgot_last_attempt']);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <title>Lupa Password | Desa Kedungkumpul</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body class="login-page">
    <div class="login-card wide-login">
        <div class="login-brand">
            <h1>Lupa Password</h1>
            <p>Gunakan kode pemulihan yang diterima saat akun dibuat atau saat kode direset oleh Super Admin.</p>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-error"><?= e($error) ?></div>
        <?php endif; ?>

        <?php if ($newRecovery && !$error): ?>
            <div class="recovery-card">
                <strong>Password berhasil diganti.</strong>
                <p>Kode pemulihan lama tidak berlaku lagi. Simpan kode baru ini:</p>
                <div class="recovery-code"><?= e($newRecovery) ?></div>
                <a class="btn btn-primary" href="login.php">Kembali ke Login</a>
            </div>
        <?php else: ?>
            <form class="form-grid" method="post">
                <?= csrf_field() ?>

                <label>Username atau Email
                    <input name="identity" required>
                </label>

                <label>Kode Pemulihan
                    <input name="recovery" placeholder="KDK-XXXXXXXX-XXXXXXXX" required>
                </label>

                <label>Password Baru
                    <input type="password" name="password" required>
                </label>

                <label>Ulangi Password
                    <input type="password" name="confirm" required>
                </label>

                <button class="btn btn-primary" type="submit">Ganti Password</button>
            </form>

            <p class="muted login-help">
                Jika kode pemulihan hilang, minta Super Admin lain mereset kode melalui menu Akun Admin.
            </p>
        <?php endif; ?>
    </div>
</body>
</html>
