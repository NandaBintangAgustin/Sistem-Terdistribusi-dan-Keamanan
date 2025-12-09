<?php
// proses_servis.php
session_start();
require_once "Client_servis.php";

// ====== PASTIKAN IP / BASE URL INI SAMA DENGAN FILE LAIN (index_servis.php, dll) ======
$API_BASE = "http://172.20.10.2/bengkelServisApp/api.php";

$client = new ClientServis($API_BASE);

// ambil aksi dari POST atau GET
$aksi = $_POST['aksi'] ?? $_GET['aksi'] ?? '';

/**
 * helper kecil buat simpan pesan ke session
 */
function flash_error($msg) {
    $_SESSION['servis_error'] = $msg;
}
function flash_success($msg) {
    $_SESSION['servis_success'] = $msg;
}

try {

    switch ($aksi) {

        // ==========================
        // TAMBAH SERVIS BARU
        // ==========================
        case "tambah":
            $kendaraan_id  = $_POST['kendaraan_id']  ?? '';
            $keluhan       = $_POST['keluhan']       ?? '';
            $tanggal_ajuan = $_POST['tanggal_ajuan'] ?? '';

            if ($kendaraan_id === '' || $keluhan === '' || $tanggal_ajuan === '') {
                flash_error("Field kendaraan, keluhan, dan tanggal wajib diisi.");
                break;
            }

            $payload = [
                "kendaraan_id"  => $kendaraan_id,
                "keluhan"       => $keluhan,
                "tanggal_ajuan" => $tanggal_ajuan
            ];

            $res = $client->create($payload);

            // kalau Client_servis mengembalikan array status, kita cek
            if (is_array($res) && isset($res['status']) && $res['status'] !== 'success') {
                flash_error("Gagal menambah servis: " . json_encode($res));
            } else {
                flash_success("Servis baru berhasil ditambahkan.");
            }
            break;


        // ==========================
        // UPDATE SERVIS
        // ==========================
        case "update":
            $servis_id = $_POST['servis_id'] ?? '';
            $keluhan   = $_POST['keluhan']   ?? '';
            $status    = $_POST['status']    ?? '';

            if ($servis_id === '' || $keluhan === '' || $status === '') {
                flash_error("ID servis, keluhan, dan status wajib diisi.");
                break;
            }

            $payload = [
                "keluhan" => $keluhan,
                "status"  => $status
            ];

            $res = $client->update($servis_id, $payload);

            if (is_array($res) && isset($res['status']) && $res['status'] !== 'success') {
                flash_error("Gagal mengupdate servis: " . json_encode($res));
            } else {
                flash_success("Data servis berhasil diperbarui.");
            }
            break;


        // ==========================
        // HAPUS SERVIS
        // ==========================
        case "hapus":
            $servis_id = $_GET['servis_id'] ?? '';

            if ($servis_id === '') {
                flash_error("ID servis tidak ditemukan untuk dihapus.");
                break;
            }

            $res = $client->delete($servis_id);

            if (is_array($res) && isset($res['status']) && $res['status'] !== 'success') {
                flash_error("Gagal menghapus servis: " . json_encode($res));
            } else {
                flash_success("Servis berhasil dihapus.");
            }
            break;


        default:
            // kalau tidak ada aksi, tidak usah apa-apa
            // boleh kasih pesan tapi optional
            break;
    }

} catch (Throwable $e) {
    // kalau ada exception dari cURL / PHP
    flash_error("Terjadi error di proses_servis: " . $e->getMessage());
}

// selalu balik ke halaman daftar
header("Location: index_servis.php");
exit;
