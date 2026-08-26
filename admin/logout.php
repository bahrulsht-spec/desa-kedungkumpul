<?php
require_once '../config/functions.php';

if (admin_logged_in()) {
    try {
        audit_log(
            $conn,
            'logout',
            'admin',
            (int)($_SESSION['admin_id'] ?? 0),
            'Logout admin'
        );
    } catch (Throwable $e) {
        error_log('[Logout Audit] ' . $e->getMessage());
    }
}

destroy_admin_session();

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

flash('error', 'Anda telah logout.');
redirect('login.php');
