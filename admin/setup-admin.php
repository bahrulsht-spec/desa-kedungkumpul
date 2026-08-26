<?php
require_once '../config/functions.php';

no_cache_headers();

if (admin_count($conn) > 0) {
    http_response_code(403);
    exit(
        '<!doctype html><html lang="id"><head><meta charset="utf-8"><title>Setup selesai</title></head><body>' .
        '<h2>Setup admin sudah selesai.</h2>' .
        '<p>Akun admin pertama sudah tersedia. Halaman setup tidak dapat digunakan lagi.</p>' .
        '</body></html>'
    );
}

$error = null;
$recovery = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $nama = trim((string)($_POST['nama'] ?? ''));
    $username = trim((string)($_POST['username'] ?? ''));
    $email = normalize_email($_POST['email'] ?? null);
    $password = (string)($_POST['password'] ?? '');
    $confirm = (string)($_POST['confirm'] ?? '');

    if ($nama === '' || $username === '' || $password === '') {
        $error = 'Nama, username, dan password wajib diisi.';
    } elseif (!valid_username($username)) {
        $error = 'Username minimal 4 karakter dan hanya boleh huruf, angka, titik, garis bawah, atau strip.';
    } elseif (!strong_enough_password($password)) {
        $error = 'Password minimal 10 karakter.';
    } elseif ($password !== $confirm) {
        $error = 'Konfirmasi password tidak sama.';
    } else {
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);
        $recovery = generate_recovery_code();
        $recoveryHash = password_hash($recovery, PASSWORD_DEFAULT);
        $role = 'superadmin';

        try {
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
        } catch (Throwable $e) {
            error_log('[Setup Admin] ' . $e->getMessage());
            $recovery = null;
            $error = 'Akun tidak dapat dibuat. Username atau email mungkin sudah digunakan.';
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
    <title>Setup Admin Pertama</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body class="login-page">
    <div class="login-card wide-login">
        <div class="login-brand">
            <img src="../assets/img/logo-kedungkumpul.png" alt="Logo Desa">
            <h1>Buat Super Admin Pertama</h1>
            <p>Halaman ini hanya dapat dipakai satu kali.</p>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-error"><?= e($error) ?></div>
        <?php endif; ?>

        <?php if ($recovery && !$error): ?>
            <div class="recovery-card">
                <strong>Akun berhasil dibuat.</strong>
                <p>Simpan kode pemulihan berikut di tempat aman. Kode ini dibutuhkan jika lupa password.</p>
                <div class="recovery-code"><?= e($recovery) ?></div>
                <p>Kode disimpan di database dalam bentuk hash sehingga tidak dapat dilihat kembali.</p>
                <a class="btn btn-primary" href="login.php">Lanjut Login</a>
            </div>
        <?php else: ?>
            <form class="form-grid" method="post">
                <?= csrf_field() ?>

                <label>Nama Admin
                    <input name="nama" maxlength="100" required>
                </label>

                <label>Username
                    <input name="username" maxlength="50" required>
                </label>

                <label>Email
                    <input type="email" name="email" maxlength="150">
                </label>

                <label>Password minimal 10 karakter
                    <input type="password" name="password" required>
                </label>

                <label>Ulangi Password
                    <input type="password" name="confirm" required>
                </label>

                <button class="btn btn-primary" type="submit">Buat Super Admin</button>
            </form>
        <?php endif; ?>
    </div>
</body>
</html>
