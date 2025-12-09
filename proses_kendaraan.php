<?php
include "Client_kendaraan.php";

$client = new ClientKendaraan("http://172.20.10.2/bengkelServisApp/api.php");

$aksi = $_POST['aksi'] ?? $_GET['aksi'] ?? '';

switch ($aksi) {

    case "tambah":
        $client->create([
            "user_id"    => $_POST['user_id'],
            "nomor_plat" => $_POST['nomor_plat'],
            "jenis"      => $_POST['jenis'],
            "merk"       => $_POST['merk']
        ]);
        break;

    case "update":
        $client->update($_POST['kendaraan_id'], [
            "nomor_plat" => $_POST['nomor_plat'],
            "jenis"      => $_POST['jenis'],
            "merk"       => $_POST['merk']
        ]);
        break;

    case "hapus":
        $client->delete($_GET['kendaraan_id']);
        break;
}

header("Location: index_kendaraan.php");
exit;
