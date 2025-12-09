<?php
require 'auth_guard.php';
$payload = require_role('pelanggan');

require_once 'config_client.php';

$kendaraan_id = $_POST['kendaraan_id'] ?? '';
$keluhan      = $_POST['keluhan'] ?? '';

if ($kendaraan_id === '' || $keluhan === '') {
    die("Field tidak boleh kosong");
}

$tanggal = date('Y-m-d');

$response = api_request("POST", "/servis", [
    "kendaraan_id" => $kendaraan_id,
    "keluhan"      => $keluhan,
    "tanggal_ajuan"=> $tanggal
]);

if (isset($response['status']) && $response['status'] === 'success') {
    header("Location: servis_saya.php");
    exit;
} else {
    echo "Gagal mengajukan servis.";
    print_r($response);
}
