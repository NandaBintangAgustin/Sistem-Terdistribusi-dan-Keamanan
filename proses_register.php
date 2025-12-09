<?php
require_once 'config_client.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: register.php');
    exit;
}

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = trim($_POST['password'] ?? '');
$password_confirm = trim($_POST['password_confirm'] ?? '');
$role = $_POST['role'] ?? 'pelanggan';
// Validate role — only allow 'pelanggan' or 'admin'
if (!in_array($role, ['pelanggan', 'admin'], true)) {
    $_SESSION['register_error'] = 'Role tidak valid';
    header('Location: register.php');
    exit;
}

if ($name === '' || $email === '' || $password === '') {
    $_SESSION['register_error'] = 'Field tidak boleh kosong';
    header('Location: register.php');
    exit;
}

if ($password !== $password_confirm) {
    $_SESSION['register_error'] = 'Password dan konfirmasi tidak cocok';
    header('Location: register.php');
    exit;
}

$payload = [
    'name' => $name,
    'email' => $email,
    'password' => $password,
    'role' => $role
];

$res = api_request('POST', 'auth/register', $payload);

// api_request returns array decoded JSON or ['error' => '...']
if (isset($res['status']) && $res['status'] === 'success') {
    $_SESSION['register_success'] = 'Pendaftaran berhasil. Silakan login.';
    header('Location: login.php');
    exit;
} else {
    $err = $res['error'] ?? (is_array($res) ? json_encode($res) : (string)$res);
    $_SESSION['register_error'] = 'Gagal mendaftar: ' . $err;
    header('Location: register.php');
    exit;
}
