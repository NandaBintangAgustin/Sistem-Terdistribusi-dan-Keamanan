<?php
// proses_login.php
require_once 'config_client.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: login.php");
    exit;
}

$email    = trim($_POST['email'] ?? '');
$password = trim($_POST['password'] ?? '');

if ($email === '' || $password === '') {
    $_SESSION['login_error'] = "Email & password wajib diisi.";
    header("Location: login.php");
    exit;
}

// Panggil API /auth/login
$data = api_request("POST", "/auth/login", [
    "email"    => $email,
    "password" => $password
]);

if (isset($data['error'])) {
    $_SESSION['login_error'] = $data['error'];
    header("Location: login.php");
    exit;
}

if (!isset($data['status']) || $data['status'] !== 'success' || !isset($data['token'])) {
    $_SESSION['login_error'] = "Login gagal (respons tidak valid).";
    header("Location: login.php");
    exit;
}

// Simpan token & info user ke session
$_SESSION['token']   = $data['token'];
$_SESSION['user_id'] = $data['user']['user_id'] ?? null;
$_SESSION['name']    = $data['user']['name'] ?? '';
$_SESSION['email']   = $data['user']['email'] ?? '';
$_SESSION['role']    = $data['user']['role'] ?? '';

// Redirect berdasarkan role
if ($_SESSION['role'] === 'admin') {
    header("Location: home_admin.php");
    exit;
} elseif ($_SESSION['role'] === 'pelanggan') {
    header("Location: home_pelanggan.php");
    exit;
} else {
    $_SESSION['login_error'] = "Role tidak dikenali.";
    header("Location: login.php");
    exit;
}
