<?php
require 'auth_guard.php';
$payload = require_role('pelanggan');

require_once 'config_client.php';

// Ambil list kendaraan
$data_kendaraan = api_request("GET", "/kendaraan");

// Filter hanya kendaraan milik user login
$user_id = $payload['user_id'];
$kendaraan_saya = array_filter($data_kendaraan, function($k) use ($user_id) {
    return $k['user_id'] == $user_id;
});
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Ajukan Servis Baru</title>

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
<div class="max-w-7xl mx-auto py-10 px-4 sm:px-6 lg:px-8">


    <!-- HEADER -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Ajukan Servis Baru</h1>
        <p class="text-gray-600 mt-1">Isi formulir berikut untuk mengajukan servis kendaraan.</p>
    </div>


    <!-- FORM -->
    <div class="bg-white shadow rounded-lg p-8">

        <form action="proses_ajukan_servis.php" method="POST" class="space-y-6">

            <!-- PILIH KENDARAAN -->
            <div>
                <label class="block text-gray-700 font-medium mb-2">Pilih Kendaraan</label>
                <select name="kendaraan_id"
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-3"
                        required>

                    <option value="">-- Pilih Kendaraan --</option>

                    <?php foreach ($kendaraan_saya as $k): ?>
                        <option value="<?= $k['kendaraan_id']; ?>">
                            <?= htmlspecialchars($k['nomor_plat']); ?> —
                            <?= htmlspecialchars($k['merk']); ?> <?= htmlspecialchars($k['jenis']); ?>
                        </option>
                    <?php endforeach; ?>

                </select>
            </div>

            <!-- KELUHAN -->
            <div>
                <label class="block text-gray-700 font-medium mb-2">Keluhan / Permasalahan</label>
                <textarea name="keluhan"
                          class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-3 h-32"
                          placeholder="Contoh: Mesin bergetar, ganti oli, rem kurang pakem."
                          required></textarea>
            </div>

            <!-- SUBMIT BUTTON -->
            <div class="flex justify-end">
                <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg transition text-sm font-medium flex items-center gap-2">
                    <i class="ri-send-plane-line text-lg"></i>
                    Ajukan Servis
                </button>
            </div>

        </form>

    </div>

    <div class="text-center mt-6">
        <a href="servis_saya.php" class="text-blue-600 hover:underline">&larr; Kembali ke Riwayat Servis</a>
    </div>

</div>

</body>
</html>
