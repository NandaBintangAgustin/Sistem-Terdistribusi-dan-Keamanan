<?php
session_start();

// Contoh: validasi login admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

$adminName = $_SESSION['name'] ?? 'Admin';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin - Bengkel AutoCare</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #2563eb;
            --primary-soft: #e0ecff;
            --bg: #f4f5fb;
            --card: #ffffff;
            --text-main: #111827;
            --text-muted: #6b7280;
            --radius-lg: 18px;
            --shadow-soft: 0 16px 40px rgba(15, 23, 42, 0.08);
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Poppins', system-ui, -apple-system, BlinkMacSystemFont, sans-serif;
            background: var(--bg);
            color: var(--text-main);
        }

        /* NAVBAR */
        .navbar {
            background: var(--primary);
            color: #fff;
            padding: 14px 40px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 20;
        }

        .navbar-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-icon {
            width: 34px;
            height: 34px;
            border-radius: 999px;
            background: #1d4ed8;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }

        .brand-text {
            font-weight: 700;
            font-size: 18px;
        }

        .nav-links {
            display: flex;
            gap: 10px;
            margin-left: 40px;
        }

        .nav-link {
            padding: 8px 16px;
            border-radius: 999px;
            font-size: 14px;
            text-decoration: none;
            color: #e5e7eb;
        }

        .nav-link.active {
            background: #1d4ed8;
            color: #fff;
            font-weight: 600;
        }

        .navbar-right {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .user-pill {
            background: rgba(15, 23, 42, 0.18);
            padding: 6px 14px;
            border-radius: 999px;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
        }

        .avatar {
            width: 28px;
            height: 28px;
            border-radius: 999px;
            background: linear-gradient(135deg, #fde68a, #f97316);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 14px;
            color: #111827;
        }

        .logout-link {
            text-decoration: none;
            color: #e5e7eb;
            font-size: 13px;
            opacity: .8;
        }

        .logout-link:hover {
            opacity: 1;
            text-decoration: underline;
        }

        /* LAYOUT */
        .page {
            max-width: 1180px;
            margin: 26px auto 40px;
            padding: 0 20px;
        }

        .page-header h1 {
            font-size: 28px;
            margin: 0;
        }

        .page-header small {
            color: var(--text-muted);
        }

        /* GRID */
        .grid {
            display: grid;
            gap: 20px;
        }

        .grid-3-2 {
            grid-template-columns: minmax(0, 3fr) minmax(0, 2fr);
        }

        @media (max-width: 900px) {
            .navbar {
                padding: 12px 16px;
                flex-wrap: wrap;
                gap: 10px;
            }
            .nav-links {
                margin-left: 0;
                flex-wrap: wrap;
            }
            .grid-3-2 {
                grid-template-columns: minmax(0, 1fr);
            }
        }

        /* CARDS */
        .card {
            background: var(--card);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-soft);
            padding: 18px 20px;
        }

        .card-title {
            font-size: 15px;
            color: var(--text-muted);
            margin-bottom: 8px;
        }

        .card-stat-main {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .stat-value {
            font-size: 30px;
            font-weight: 700;
        }

        .stat-label {
            font-size: 14px;
            color: var(--text-muted);
        }

        .stat-icon {
            width: 44px;
            height: 44px;
            border-radius: 16px;
            background: var(--primary-soft);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: var(--primary);
        }

        /* QUICK ACTIONS */
        .quick-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 14px;
        }

        @media (max-width: 768px) {
            .quick-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        .quick-item {
            border-radius: 16px;
            padding: 14px 16px;
            cursor: pointer;
            transition: transform .12s ease, box-shadow .12s ease;
            background: #eef2ff;
        }

        .quick-item.green {
            background: #ecfdf3;
        }

        .quick-item.orange {
            background: #fff7ed;
        }

        .quick-item.purple {
            background: #f5f3ff;
        }

        .quick-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 24px rgba(15, 23, 42, 0.12);
        }

        .quick-title {
            font-size: 14px;
            font-weight: 600;
            margin-top: 8px;
        }

        .quick-caption {
            font-size: 12px;
            color: var(--text-muted);
        }

        /* STATUS SERVIS */
        .status-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .status-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 6px 0;
            font-size: 14px;
        }

        .status-left {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .status-dot {
            width: 10px;
            height: 10px;
            border-radius: 999px;
        }

        .dot-selesai { background: #22c55e; }
        .dot-proses  { background: #3b82f6; }
        .dot-menunggu{ background: #eab308; }

        .status-count {
            font-weight: 600;
        }

        /* AKTIVITAS */
        .activity-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #e5e7eb;
        }

        .activity-item:last-child {
            border-bottom: none;
        }

        .activity-left {
            display: flex;
            gap: 10px;
        }

        .activity-icon {
            width: 34px;
            height: 34px;
            border-radius: 999px;
            background: #e0edff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            color: var(--primary);
        }

        .activity-title {
            font-size: 14px;
            font-weight: 600;
        }

        .activity-sub {
            font-size: 12px;
            color: var(--text-muted);
        }

        .activity-status {
            font-size: 12px;
            padding: 4px 10px;
            border-radius: 999px;
            font-weight: 500;
            text-align: right;
        }

        .badge-selesai {
            background: #dcfce7;
            color: #166534;
        }

        .badge-proses {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .badge-menunggu {
            background: #fef9c3;
            color: #854d0e;
        }

        .activity-date {
            font-size: 11px;
            color: var(--text-muted);
            margin-top: 4px;
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<header class="navbar">
    <div class="navbar-left">
        <div class="brand-icon">🔧</div>
        <div>
            <div class="brand-text">Bengkel AutoCare</div>
        </div>
        <nav class="nav-links">
            <a href="home_admin.php" class="nav-link active">Dashboard</a>
            <a href="index_user.php" class="nav-link">Pelanggan</a>
            <a href="index_kendaraan.php" class="nav-link">Kendaraan</a>
            <a href="index_servis.php" class="nav-link">Servis</a>
        </nav>
    </div>
    <div class="navbar-right">
        <div class="user-pill">
            <div class="avatar">
                <?php echo strtoupper(substr($adminName, 0, 1)); ?>
            </div>
            <span><?php echo htmlspecialchars($adminName); ?></span>
        </div>
        <a class="logout-link" href="logout.php">Logout</a>
    </div>
</header>

<main class="page">
    <section class="page-header">
        <h1>Dashboard Admin</h1>
        <small>Selamat datang, <?php echo htmlspecialchars($adminName); ?></small>
    </section>

    <div style="height: 16px;"></div>

    <!-- STAT: TOTAL PELANGGAN -->
    <div class="grid">
        <div class="card">
            <div class="card-title">Total Pelanggan</div>
            <div class="card-stat-main">
                <div>
                    <div id="stat-total-pelanggan" class="stat-value">0</div>
                    <div class="stat-label">Pelanggan terdaftar di sistem</div>
                </div>
                <div class="stat-icon">👤</div>
            </div>
        </div>
    </div>

    <div style="height: 20px;"></div>

    <!-- GRID UTAMA: Aksi Cepat + Status / Aktivitas -->
    <div class="grid grid-3-2">
        <!-- KIRI -->
        <section class="card">
            <h3 style="margin: 0 0 12px; font-size: 17px;">Aksi Cepat</h3>
            <p style="margin: 0 0 16px; font-size: 13px; color: var(--text-muted);">
                Akses menu utama pengelolaan data bengkel.
            </p>

            <div class="quick-grid">
                <div class="quick-item" onclick="location.href='pelanggan.php'">
                    <div>👥</div>
                    <div class="quick-title">Kelola Pelanggan</div>
                    <div class="quick-caption">Tambah & ubah data pelanggan</div>
                </div>
                <div class="quick-item green" onclick="location.href='kendaraan.php'">
                    <div>🚗</div>
                    <div class="quick-title">Kelola Kendaraan</div>
                    <div class="quick-caption">Manajemen kendaraan pelanggan</div>
                </div>
                <div class="quick-item purple" onclick="location.href='servis.php'">
                    <div>🛠️</div>
                    <div class="quick-title">Kelola Servis</div>
                    <div class="quick-caption">Pantau status servis kendaraan</div>
                </div>
            </div>
        </section>

        <!-- KANAN -->
        <section class="grid" style="gap: 18px;">
            <!-- STATUS SERVIS -->
            <div class="card">
                <h3 style="margin: 0 0 10px; font-size: 16px;">Status Servis</h3>
                <ul class="status-list">
                    <li class="status-row">
                        <div class="status-left">
                            <span class="status-dot dot-selesai"></span>
                            <span>Selesai</span>
                        </div>
                        <span id="stat-selesai" class="status-count">0</span>
                    </li>
                    <li class="status-row">
                        <div class="status-left">
                            <span class="status-dot dot-proses"></span>
                            <span>Dalam Proses</span>
                        </div>
                        <span id="stat-proses" class="status-count">0</span>
                    </li>
                    <li class="status-row">
                        <div class="status-left">
                            <span class="status-dot dot-menunggu"></span>
                            <span>Menunggu</span>
                        </div>
                        <span id="stat-menunggu" class="status-count">0</span>
                    </li>
                </ul>
            </div>

            <!-- AKTIVITAS TERBARU -->
            <div class="card">
                <h3 style="margin: 0 0 10px; font-size: 16px;">Aktivitas Terbaru</h3>
                <div id="activity-container">
                    <p style="font-size: 13px; color: var(--text-muted); margin: 4px 0 0;">
                        Memuat data...
                    </p>
                </div>
            </div>
        </section>
    </div>
</main>

<script>
// >> GANTI BASE URL SESUAI LOKASI API-MU <<
const API_BASE = 'api.php'; 
// kalau akses dari laptop client lewat hotspot:
// const API_BASE = 'http://172.20.10.4/restful-json-bengkel/api.php';

async function loadDashboard() {
    try {
        const res  = await fetch(`${API_BASE}?endpoint=dashboard`);
        const data = await res.json();

        if (!data.success) {
            console.error(data);
            return alert('Gagal mengambil data dashboard dari API');
        }

        // TOTAL PELANGGAN
        document.getElementById('stat-total-pelanggan').textContent = data.total_pelanggan ?? 0;

        // STATUS SERVIS
        document.getElementById('stat-selesai').textContent   = data.status?.selesai  ?? 0;
        document.getElementById('stat-proses').textContent    = data.status?.proses   ?? 0;
        document.getElementById('stat-menunggu').textContent  = data.status?.menunggu ?? 0;

        // AKTIVITAS
        renderActivities(data.aktivitas || []);
    } catch (err) {
        console.error(err);
        alert('Terjadi kesalahan saat menghubungi API dashboard.');
    }
}

function renderActivities(items) {
    const container = document.getElementById('activity-container');
    container.innerHTML = '';

    if (!items.length) {
        container.innerHTML = `
            <p style="font-size: 13px; color: var(--text-muted); margin: 4px 0 0;">
                Belum ada aktivitas servis terbaru.
            </p>
        `;
        return;
    }

    items.forEach(item => {
        const wrapper = document.createElement('div');
        wrapper.className = 'activity-item';

        let badgeClass = 'badge-menunggu';
        let label = 'Menunggu';
        if (item.status === 'selesai') {
            badgeClass = 'badge-selesai';
            label = 'Selesai';
        } else if (item.status === 'proses') {
            badgeClass = 'badge-proses';
            label = 'Dalam Proses';
        }

        wrapper.innerHTML = `
            <div class="activity-left">
                <div class="activity-icon">🛠️</div>
                <div>
                    <div class="activity-title">
                        Servis #${item.servis_id} - ${item.nama_pelanggan}
                    </div>
                    <div class="activity-sub">
                        ${item.nomor_plat} • ${item.merk}
                    </div>
                    <div class="activity-date">
                        ${item.tanggal_ajuan} • ${item.keluhan}
                    </div>
                </div>
            </div>
            <div>
                <div class="activity-status ${badgeClass}">${label}</div>
            </div>
        `;
        container.appendChild(wrapper);
    });
}

document.addEventListener('DOMContentLoaded', loadDashboard);
</script>
</body>
</html>
