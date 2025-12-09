<?php
// backend tetap sesuai permintaan
require 'auth_guard.php';
$payload = require_role('pelanggan');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Pelanggan</title>

    <!-- FONT & ICON -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.5.0/remixicon.min.css">

    <!-- TAILWIND CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body { background-color: #f8fafc; }
    </style>
</head>
<body>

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



<!-- CONTAINER -->
<div class="max-w-7xl mx-auto py-6 px-4">

    <!-- TITLE -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold">Dashboard Pelanggan</h1>
        <p class="text-gray-600">Selamat datang, <?= htmlspecialchars($payload['name']); ?> 👋</p>
    </div>


    <!-- SUMMARY CARD -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">

        <!-- Dummy -->
        <div class="bg-white shadow rounded-lg p-6 flex">
            <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                <i class="ri-car-line text-blue-600 text-2xl"></i>
            </div>
            <div class="ml-4">
                <p class="text-sm text-gray-600">Kendaraan Terdaftar</p>
                <p class="text-2xl font-bold text-gray-900">1</p>
            </div>
        </div>

        <!-- Dummy -->
        <div class="bg-white shadow rounded-lg p-6 flex">
            <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                <i class="ri-tools-line text-green-600 text-2xl"></i>
            </div>
            <div class="ml-4">
                <p class="text-sm text-gray-600">Total Servis</p>
                <p class="text-2xl font-bold text-gray-900">1</p>
            </div>
        </div>

        <!-- Dummy -->
        <div class="bg-white shadow rounded-lg p-6 flex">
            <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                <i class="ri-settings-2-line text-purple-600 text-2xl"></i>
            </div>
            <div class="ml-4">
                <p class="text-sm text-gray-600">Servis Aktif</p>
                <p class="text-2xl font-bold text-gray-900">0</p>
            </div>
        </div>

    </div>


    <!-- QUICK ACTION -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">

        <div class="bg-white shadow rounded-lg p-6">
            <h3 class="text-lg font-semibold mb-4">Aksi Cepat</h3>

            <div class="grid grid-cols-2 gap-4">

                <a href="ajukan_servis.php" class="bg-blue-50 hover:bg-blue-100 transition rounded-lg p-4 text-center">
                    <i class="ri-add-circle-line text-3xl mb-2 text-blue-700"></i>
                    <p class="font-medium text-blue-700">Ajukan Servis</p>
                </a>

                <a href="servis_saya.php" class="bg-green-50 hover:bg-green-100 transition rounded-lg p-4 text-center">
                    <i class="ri-history-line text-3xl mb-2 text-green-700"></i>
                    <p class="font-medium text-green-700">Riwayat Servis</p>
                </a>

            </div>
        </div>


        <!-- STATUS LAYANAN (Dummy UI) -->
        <div class="bg-white shadow rounded-lg p-6">
            <h3 class="text-lg font-semibold mb-4">Status Layanan</h3>

            <div class="space-y-4">

                <div class="flex justify-between items-center">
                    <div class="flex items-center">
                        <span class="w-3 h-3 bg-green-500 rounded-full mr-3"></span>
                        Selesai
                    </div>
                    <span class="font-semibold">1</span>
                </div>

                <div class="flex justify-between items-center">
                    <div class="flex items-center">
                        <span class="w-3 h-3 bg-blue-500 rounded-full mr-3"></span>
                        Dalam Proses
                    </div>
                    <span class="font-semibold">0</span>
                </div>

                <div class="flex justify-between items-center">
                    <div class="flex items-center">
                        <span class="w-3 h-3 bg-yellow-500 rounded-full mr-3"></span>
                        Menunggu
                    </div>
                    <span class="font-semibold">0</span>
                </div>

            </div>
        </div>
    </div>


    <!-- KENDARAAN SAYA (Dummy) -->
    <div class="bg-white shadow rounded-lg mb-8">
        <div class="p-6 border-b">
            <h3 class="text-lg font-semibold">Kendaraan Saya</h3>
        </div>

        <div class="p-6">
            <div class="flex items-center border-b py-3">
                <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center mr-4">
                    <i class="ri-car-line text-blue-600"></i>
                </div>

                <div>
                    <p class="font-medium">Toyota Avanza</p>
                    <p class="text-xs text-gray-500">B 1234 ABC • Putih • 2020</p>
                </div>
            </div>
        </div>
    </div>


    <!-- RIWAYAT SERVIS TERBARU -->
    <div class="bg-white shadow rounded-lg mb-8">
        <div class="p-6 border-b">
            <h3 class="text-lg font-semibold">Riwayat Servis Terbaru</h3>
        </div>

        <div class="p-6">
            <div class="flex justify-between items-center py-3 border-b">
                <div class="flex items-center">

                    <div class="w-10 h-10 bg-purple-100 rounded-full flex items-center justify-center mr-4">
                        <i class="ri-tools-line text-purple-600"></i>
                    </div>

                    <div>
                        <p class="font-medium">Toyota Avanza</p>
                        <p class="text-xs text-gray-500">
                            Teknisi: Agus Setiawan • 15-01-2024
                        </p>
                    </div>
                </div>

                <span class="px-2 py-1 bg-green-100 text-green-800 text-xs rounded-full">
                    Selesai
                </span>
            </div>
        </div>
    </div>


    <p class="text-center mt-6">
        <a href="logout.php" class="text-red-600 hover:underline">Logout</a>
    </p>

</div>

</body>
</html>
