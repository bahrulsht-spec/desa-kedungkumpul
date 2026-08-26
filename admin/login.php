<?php
require_once '../config/functions.php';

no_cache_headers();

if (admin_logged_in()) {
    redirect('dashboard.php');
}

$error = flash('error');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $identity = trim((string)($_POST['username'] ?? ''));
    $password = (string)($_POST['password'] ?? '');
    $ip = client_ip();

    if ($identity === '' || $password === '') {
        $error = 'Username dan password wajib diisi.';
    } elseif (login_is_blocked($conn, $identity, $ip)) {
        $error = 'Terlalu banyak percobaan login. Tunggu sekitar ' . LOGIN_LOCK_MINUTES . ' menit lalu coba lagi.';
    } else {
        $stmt = $conn->prepare(
            "SELECT id,nama,username,email,password,role
             FROM admins
             WHERE username=?
             LIMIT 1"
        );
        $stmt->bind_param('s', $identity);
        $stmt->execute();
        $admin = $stmt->get_result()->fetch_assoc();

        $valid = $admin && password_verify($password, $admin['password']);
        record_login_attempt($conn, $identity, $ip, (bool)$valid);

        if ($valid) {
            if (password_needs_rehash($admin['password'], PASSWORD_DEFAULT)) {
                $newHash = password_hash($password, PASSWORD_DEFAULT);
                $rehash = $conn->prepare("UPDATE admins SET password=? WHERE id=?");
                $rehash->bind_param('si', $newHash, $admin['id']);
                $rehash->execute();
            }

            session_regenerate_id(true);

            $_SESSION['admin_id'] = (int)$admin['id'];
            $_SESSION['admin_nama'] = $admin['nama'];
            $_SESSION['admin_username'] = $admin['username'];
            $_SESSION['admin_role'] = $admin['role'];
            $_SESSION['admin_last_activity'] = time();

            audit_log($conn, 'login', 'admin', (int)$admin['id'], 'Login admin berhasil');

            redirect('dashboard.php');
        }

        $error = 'Username atau password salah.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <title>Login | Desa Kedungkumpul</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body class="login-page">
    <div class="login-card">
        <div class="login-brand">
            <img src="../assets/img/logo-kedungkumpul.png" alt="Logo Desa Kedungkumpul">
            <h1>Masuk Dashboard</h1>
            <p>Website Desa Kedungkumpul</p>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-error"><?= e($error) ?></div>
        <?php endif; ?>

        <form class="form-grid" method="post" autocomplete="on">
            <?= csrf_field() ?>

            <label>Username
                <input
                    name="username"
                    autocomplete="username"
                    maxlength="50"
                    required
                    autofocus
                >
            </label>

            <label>Password
                <input
                    type="password"
                    name="password"
                    autocomplete="current-password"
                    required
                >
            </label>

            <button class="btn btn-primary" type="submit">Masuk Dashboard</button>
        </form>

        <div class="login-links single-link">
            <a href="lupa-password.php">Lupa password?</a>
        </div>
    </div>
</body>
</html>
