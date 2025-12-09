<?php
require_once 'Client_user.php';

$client = new ClientUser("http://172.20.10.2/bengkelServisApp/api.php");

$aksi = $_REQUEST['aksi'] ?? '';

/**
 * TAMBAH USER  (POST dari modal "Tambah Pelanggan")
 */
if ($aksi === 'tambah' && $_SERVER['REQUEST_METHOD'] === 'POST') {

    $name     = trim($_POST['name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $role     = $_POST['role'] ?? 'pelanggan';

    if ($name === '' || $email === '' || $password === '') {
        // boleh tambahkan flash error pakai session kalau mau
        header('Location: index_user.php');
        exit;
    }

    $payload = [
        'name'     => $name,
        'email'    => $email,
        'password' => $password,
        'role'     => $role,
    ];

    $client->create($payload);

    header('Location: index_user.php');
    exit;
}

/**
 * UPDATE USER  (POST dari modal "Edit Pelanggan")
 */
if ($aksi === 'update' && $_SERVER['REQUEST_METHOD'] === 'POST') {

    $id    = $_POST['user_id'] ?? '';
    $name  = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $role  = $_POST['role'] ?? 'pelanggan';

    if ($id === '' || $name === '' || $email === '') {
        header('Location: index_user.php');
        exit;
    }

    // perhatikan: password TIDAK diubah di sini
    $payload = [
        'name'  => $name,
        'email' => $email,
        'role'  => $role,
    ];

    $client->update($id, $payload);

    header('Location: index_user.php');
    exit;
}

/**
 * HAPUS USER (link ?aksi=hapus&user_id=ID)
 */
if ($aksi === 'hapus') {
    $id = $_GET['user_id'] ?? '';
    if ($id !== '') {
        $client->delete($id);
    }

    header('Location: index_user.php');
    exit;
}

// fallback
header('Location: index_user.php');
exit;
