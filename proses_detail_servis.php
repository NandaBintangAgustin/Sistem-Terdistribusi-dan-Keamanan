<?php
include "Client_detail_servis.php";

$client = new ClientDetailServis("http://172.20.10.2/bengkelServisApp/api.php");

$aksi = $_POST['aksi'] ?? $_GET['aksi'] ?? '';
$servis_id = $_POST['servis_id'] ?? $_GET['servis_id'];

switch ($aksi) {

    case "tambah":
        $client->create([
            "servis_id"          => $servis_id,
            "deskripsi_tindakan" => $_POST['deskripsi_tindakan'],
            "biaya"              => $_POST['biaya'],
            "tanggal_update"     => $_POST['tanggal_update'],
            "admin_id"           => $_POST['admin_id']
        ]);
        break;

    case "update":
        $client->update($_POST['detail_id'], [
            "deskripsi_tindakan" => $_POST['deskripsi_tindakan'],
            "biaya"              => $_POST['biaya']
        ]);
        break;

    case "hapus":
        $client->delete($_GET['detail_id']);
        break;
}

header("Location: index_detail_servis.php?servis_id=$servis_id");
exit;
?>
