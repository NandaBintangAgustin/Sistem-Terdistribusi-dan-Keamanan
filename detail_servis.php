<?php
require 'auth_guard.php';
$payload = require_role('pelanggan');

require_once 'config_client.php';

$servis_id = $_GET['id'] ?? null;
if (!$servis_id) {
    echo "Servis ID tidak valid.";
    exit;
}

$servis = api_request("GET", "/servis/$servis_id");
$detail = api_request("GET", "/servis/$servis_id/detail");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Servis</title>

    <!-- FONT & ICON -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.5.0/remixicon.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-50">

<!-- NAVBAR -->
<nav class="bg-blue-600 text-white shadow-lg">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex justify-between h-16 items-center">

            <div class="flex items-center">
                <i class="ri-tools-line text-2xl mr-2"></i>
                <span class="font-bold text-xl">Bengkel AutoCare</span>
            </div>

            <div class="hidden md:flex space-x-4">
                <a href="home_pelanggan.php" class="px-3 py-2 hover:bg-blue-500 rounded-md">Dasbor</a>
                <a href="servis_saya.php" class="px-3 py-2 bg-blue-700 rounded-md">Riwayat Servis</a>
                <a href="ajukan_servis.php" class="px-3 py-2 hover:bg-blue-500 rounded-md">Ajukan Servis</a>
            </div>

            <div class="hidden md:flex items-center space-x-3">

                <div class="flex items-center bg-blue-700 px-3 py-2 rounded-lg">
                    <i class="ri-user-line mr-2"></i>
                    <?= htmlspecialchars($payload['name']); ?>
                </div>

                <a href="logout.php"
                   class="bg-red-500 hover:bg-red-600 px-3 py-2 rounded-lg text-white flex items-center gap-2">
                    <i class="ri-logout-box-r-line"></i> Logout
                </a>

            </div>

        </div>
    </div>
</nav>


<!-- PAGE CONTENT -->
<div class="max-w-5xl mx-auto p-6">

    <!-- HEADER -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900 flex items-center gap-2">
            <i class="ri-file-list-3-line text-blue-600"></i>
            Detail Servis
        </h1>
        <p class="text-gray-600">Informasi lengkap servis kendaraan Anda.</p>
    </div>


    <!-- CARD DETAIL SERVIS -->
    <div class="bg-white shadow rounded-lg p-6 mb-10">

        <h2 class="text-xl font-semibold mb-4 text-gray-800">Informasi Servis</h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <div>
                <p class="text-gray-500 text-sm">Nomor Plat</p>
                <p class="text-lg font-medium text-gray-900"><?= htmlspecialchars($servis['nomor_plat']); ?></p>
            </div>

            <div>
                <p class="text-gray-500 text-sm">Status Servis</p>
                <?php
                    $status = $servis['status'];
                    $color = [
                        "selesai" => "bg-green-100 text-green-800",
                        "proses" => "bg-blue-100 text-blue-800",
                        "menunggu" => "bg-yellow-100 text-yellow-800"
                    ][$status];
                ?>
                <span class="px-3 py-1 rounded-full text-sm <?= $color ?>">
                    <?= ucfirst($status) ?>
                </span>
            </div>

            <div class="md:col-span-2">
                <p class="text-gray-500 text-sm">Keluhan</p>
                <p class="text-gray-800 font-medium"><?= nl2br(htmlspecialchars($servis['keluhan'])); ?></p>
            </div>

        </div>

    </div>


    <!-- DETAIL SERVIS (TABEL) -->
    <div class="bg-white shadow rounded-lg p-6">

        <h2 class="text-xl font-semibold mb-4 text-gray-800 flex items-center gap-2">
            <i class="ri-history-line text-purple-600"></i>
            Riwayat Perbaikan
        </h2>

        <?php if (empty($detail)): ?>

            <p class="text-gray-600 text-center py-6">
                Belum ada tindakan servis.
            </p>

        <?php else: ?>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead>
                    <tr class="bg-gray-100">
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-600 uppercase">Tanggal</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-600 uppercase">Deskripsi</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-600 uppercase">Biaya</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-600 uppercase">Petugas</th>
                    </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-200 bg-white">
                    <?php foreach ($detail as $d): ?>
                        <tr>
                            <td class="px-4 py-3 text-gray-800"><?= $d['tanggal_update']; ?></td>
                            <td class="px-4 py-3 text-gray-800"><?= htmlspecialchars($d['deskripsi_tindakan']); ?></td>
                            <td class="px-4 py-3 text-gray-800">Rp <?= number_format($d['biaya'], 0, ',', '.'); ?></td>
                            <td class="px-4 py-3 text-gray-800"><?= htmlspecialchars($d['admin_name']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>

                </table>
            </div>

        <?php endif; ?>

    </div>


    <!-- BACK BUTTON -->
    <div class="text-center mt-8">
        <a href="servis_saya.php"
           class="text-blue-600 hover:underline flex items-center justify-center gap-2">
            <i class="ri-arrow-left-line"></i>
            Kembali ke Riwayat Servis
        </a>
    </div>

</div>

</body>
</html>