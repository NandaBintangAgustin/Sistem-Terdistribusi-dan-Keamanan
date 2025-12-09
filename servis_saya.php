<?php
require_once 'auth_guard.php';

// pelanggan wajib login
$payload = require_role('pelanggan');
$user_id = $payload['user_id'];

require_once 'config_client.php';

// 1) Ambil semua kendaraan
$kendaraan = api_request("GET", "/kendaraan");

// filter kendaraan milik user
$kendaraan_saya = array_filter($kendaraan, function($k) use ($user_id) {
    return $k['user_id'] == $user_id;
});

// 2) Ambil semua servis
$semua_servis = api_request("GET", "/servis");

// filter servis berdasarkan kendaraan user
$servis_saya = [];
foreach ($kendaraan_saya as $k) {
    foreach ($semua_servis as $s) {
        if ($s['kendaraan_id'] == $k['kendaraan_id']) {
            $servis_saya[] = $s;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Servis</title>

    <!-- FONTS & ICON -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.5.0/remixicon.min.css">

    <!-- TAILWIND -->
    <script src="https://cdn.tailwindcss.com"></script>

</head>
<body class="bg-gray-50">
<!-- NAVBAR -->
<nav class="bg-blue-600 text-white shadow-lg">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">

            <!-- LOGO -->
            <div class="flex items-center space-x-2">
                <i class="ri-tools-line text-2xl"></i>
                <span class="font-bold text-xl">Bengkel AutoCare</span>
            </div>

            <!-- MENU -->
            <div class="hidden md:flex items-center space-x-6">

                <a href="home_pelanggan.php"
                   class="px-3 py-2 rounded-md 
                   <?= basename($_SERVER['PHP_SELF']) == 'home_pelanggan.php' ? 'bg-blue-700' : 'hover:bg-blue-500' ?>">
                    Dasbor
                </a>

                <a href="servis_saya.php"
                   class="px-3 py-2 rounded-md 
                   <?= basename($_SERVER['PHP_SELF']) == 'servis_saya.php' ? 'bg-blue-700' : 'hover:bg-blue-500' ?>">
                    Riwayat Servis
                </a>

                <a href="ajukan_servis.php"
                   class="px-3 py-2 rounded-md 
                   <?= basename($_SERVER['PHP_SELF']) == 'ajukan_servis.php' ? 'bg-blue-700' : 'hover:bg-blue-500' ?>">
                    Ajukan Servis
                </a>
            </div>

            <!-- USER + LOGOUT -->
            <div class="hidden md:flex items-center space-x-4">

                <div class="flex items-center bg-blue-700 px-4 py-2 rounded-lg space-x-2">
                    <i class="ri-user-line text-lg"></i>
                    <span><?= htmlspecialchars($payload['name']); ?></span>
                </div>

                <a href="logout.php"
                   class="flex items-center gap-2 bg-red-500 hover:bg-red-600 px-4 py-2 rounded-lg text-white transition">
                    <i class="ri-logout-box-r-line text-lg"></i>
                    Logout
                </a>

            </div>

        </div>
    </div>
</nav>


<!-- CONTENT -->
<div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">

    <!-- HEADER -->
    <div class="mb-8 flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Riwayat Servis</h1>
            <p class="text-gray-600">Lihat semua servis kendaraan Anda</p>
        </div>

        <a href="ajukan_servis.php"
           class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg transition flex items-center gap-2">
            <i class="ri-add-line"></i>
            Ajukan Servis Baru
        </a>
    </div>

    <!-- LIST SERVIS -->
    <div class="space-y-4">

        <?php if (empty($servis_saya)): ?>

            <div class="bg-white p-6 rounded-lg shadow text-center text-gray-600">
                Belum ada riwayat servis.
            </div>

        <?php else: ?>

            <?php foreach ($servis_saya as $s): ?>

                <div class="bg-white rounded-lg shadow hover:shadow-md transition">
                    <div class="p-6">

                        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">

                            <!-- LEFT -->
                            <div class="flex-1 flex items-start gap-4">

                                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                                    <i class="ri-tools-line text-2xl text-blue-600"></i>
                                </div>

                                <div class="flex-1">

                                    <!-- ID + STATUS -->
                                    <div class="flex items-center gap-3 mb-2">
                                        <h3 class="text-lg font-semibold text-gray-900">
                                            SRV<?= str_pad($s['servis_id'], 3, "0", STR_PAD_LEFT); ?>
                                        </h3>

                                        <!-- UI status -->
                                        <?php
                                        $status = $s['status'];
                                        $class = [
                                            'selesai' => 'bg-green-100 text-green-800',
                                            'proses' => 'bg-blue-100 text-blue-800',
                                            'menunggu' => 'bg-yellow-100 text-yellow-800'
                                        ][$status];
                                        ?>
                                        <span class="px-3 py-1 text-xs rounded-full <?= $class ?>">
                                            <?= ucfirst($status) ?>
                                        </span>
                                    </div>

                                    <!-- GRID INFO -->
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3 text-sm">

                                        <div>
                                            <p class="text-gray-600">Kendaraan</p>
                                            <p class="font-medium text-gray-900">
                                                <?= htmlspecialchars($s['nomor_plat']); ?> -
                                                <?= htmlspecialchars($s['merk']); ?>
                                                <?= htmlspecialchars($s['jenis']); ?>
                                            </p>
                                        </div>

                                        <div>
                                            <p class="text-gray-600">Tanggal Ajuan</p>
                                            <p class="font-medium text-gray-900"><?= $s['tanggal_ajuan']; ?></p>
                                        </div>

                                        <div>
                                            <p class="text-gray-600">Keluhan</p>
                                            <p class="font-medium text-gray-900">
                                                <?= htmlspecialchars($s['keluhan']); ?>
                                            </p>
                                        </div>

                                    </div>

                                </div>

                            </div>

                            <!-- RIGHT -->
                            <div class="lg:w-64 border-t lg:border-t-0 lg:border-l border-gray-200 pt-4 lg:pt-0 lg:pl-6">
                                <div class="text-center lg:text-right">

                                    <a href="detail_servis.php?id=<?= $s['servis_id']; ?>"
                                       class="inline-flex bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-sm">
                                        <i class="ri-search-line mr-2"></i>
                                        Lihat Detail
                                    </a>

                                </div>
                            </div>

                        </div>

                    </div>
                </div>

            <?php endforeach; ?>

        <?php endif; ?>

    </div>


    <div class="text-center mt-8">
        <a href="home_pelanggan.php" class="text-blue-600 hover:underline">Kembali ke Dashboard</a>
    </div>

</div>

</body>
</html>
