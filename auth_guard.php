<?php
// auth_guard.php
require_once 'config_client.php';

/**
 * Pastikan user sudah login dan token valid.
 * Return payload dari /auth/me kalau sukses.
 */
function require_login()
{
    if (!isset($_SESSION['token'])) {
        header("Location: login.php");
        exit;
    }

    $token = $_SESSION['token'];

    // verify ke server
    $data = api_request("GET", "/auth/me", null, $token);

    if (isset($data['error'])) {
        // token invalid/expired
        session_destroy();
        header("Location: login.php");
        exit;
    }

    return $data; // payload jwt (user_id, name, email, role, iat)
}

/**
 * Pastikan user role tertentu (admin/pelanggan)
 */
function require_role(string $role)
{
    $payload = require_login();
    if (!isset($payload['role']) || $payload['role'] !== $role) {
        echo "Akses ditolak. Halaman ini hanya untuk {$role}.";
        exit;
    }
    return $payload;
}
