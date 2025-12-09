<?php
// pelanggan.php
require_once 'config_client.php';

// Wajib login sebagai admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

// Ambil list user dari API
$res = api_request('GET', 'users');

// Filter hanya role = pelanggan
$pelanggan = [];
if (is_array($res)) {
    foreach ($res as $row) {
        if (($row['role'] ?? '') === 'pelanggan') {
            $pelanggan[] = $row;
        }
    }
}

$flash_success = $_SESSION['flash_success'] ?? null;
$flash_error   = $_SESSION['flash_error']   ?? null;
unset($_SESSION['flash_success'], $_SESSION['flash_error']);

$adminName = $_SESSION['name'] ?? 'Admin';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Pelanggan - Bengkel AutoCare</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.5.0/remixicon.min.css"
    />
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
        * { box-sizing:border-box; }
        body {
            margin:0;
            font-family: system-ui,-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif;
            background: var(--bg);
            color: var(--text-main);
        }
        /* NAVBAR */
        .navbar {
            background: var(--primary);
            color:#fff;
            padding:14px 40px;
            display:flex;
            align-items:center;
            justify-content:space-between;
            position:sticky;
            top:0;
            z-index:20;
        }
        .navbar-left {
            display:flex;
            align-items:center;
            gap:12px;
        }
        .brand-icon {
            width:34px;height:34px;border-radius:999px;
            background:#1d4ed8;
            display:flex;align-items:center;justify-content:center;
            font-size:18px;
        }
        .brand-text {font-weight:700;font-size:18px;}
        .nav-links {display:flex;gap:10px;margin-left:40px;}
        .nav-link {
            padding:8px 16px;border-radius:999px;font-size:14px;
            text-decoration:none;color:#e5e7eb;
        }
        .nav-link.active {background:#1d4ed8;color:#fff;font-weight:600;}
        .navbar-right {display:flex;align-items:center;gap:10px;}
        .user-pill {
            background:rgba(15,23,42,0.18);
            padding:6px 14px;border-radius:999px;
            display:flex;align-items:center;gap:8px;font-size:14px;
        }
        .avatar {
            width:28px;height:28px;border-radius:999px;
            background:linear-gradient(135deg,#fde68a,#f97316);
            display:flex;align-items:center;justify-content:center;
            font-weight:600;font-size:14px;color:#111827;
        }
        .logout-link {
            text-decoration:none;color:#e5e7eb;font-size:13px;opacity:.8;
        }
        .logout-link:hover {opacity:1;text-decoration:underline;}

        /* PAGE */
        .page {
            max-width:1180px;
            margin:26px auto 40px;
            padding:0 20px;
        }
        .page-header h1 {font-size:28px;margin:0;}
        .page-header small {color:var(--text-muted);}

        .card {
            background:var(--card);
            border-radius:var(--radius-lg);
            box-shadow:var(--shadow-soft);
            padding:18px 20px;
        }

        /* Filter / search */
        .toolbar {
            display:flex;
            align-items:center;
            gap:12px;
            margin-bottom:18px;
        }
        .search-input {
            flex:1;
            border-radius:999px;
            border:1px solid #e5e7eb;
            padding:8px 14px;
            font-size:14px;
            background:#f9fafb;
        }
        .search-input:focus {
            outline:none;
            border-color:var(--primary);
            background:#fff;
            box-shadow:0 0 0 2px rgba(37,99,235,.2);
        }
        .btn-primary {
            border:none;
            border-radius:999px;
            background:var(--primary);
            color:#fff;
            padding:9px 18px;
            font-size:14px;
            font-weight:600;
            cursor:pointer;
            display:inline-flex;
            align-items:center;
            gap:6px;
        }
        .btn-primary i {font-size:16px;}

        /* Table */
        table {
            width:100%;
            border-collapse:collapse;
            font-size:14px;
        }
        thead {
            background:#f9fafb;
            text-transform:uppercase;
            font-size:12px;
            letter-spacing:.03em;
        }
        th,td {
            padding:10px 12px;
            text-align:left;
            border-bottom:1px solid #e5e7eb;
        }
        tbody tr:hover {background:#f9fafb;}
        .aksi {
            display:flex;
            gap:8px;
        }
        .aksi button,
        .aksi a {
            border:none;
            background:none;
            cursor:pointer;
            padding:4px;
        }
        .icon-edit {color:#f97316;font-size:16px;}
        .icon-trash {color:#ef4444;font-size:16px;}

        .badge-role {
            display:inline-flex;
            padding:3px 10px;
            border-radius:999px;
            font-size:11px;
            background:#e0f2fe;
            color:#0369a1;
            font-weight:500;
        }

        .alert {
            padding:10px 12px;
            border-radius:10px;
            margin-bottom:14px;
            font-size:13px;
        }
        .alert-success {
            background:#dcfce7;
            color:#166534;
            border:1px solid #bbf7d0;
        }
        .alert-error {
            background:#fee2e2;
            color:#b91c1c;
            border:1px solid #fecaca;
        }
    </style>
</head>
<body>
<header class="navbar">
    <div class="navbar-left">
        <div class="brand-icon">🔧</div>
        <div>
            <div class="brand-text">Bengkel AutoCare</div>
        </div>
        <nav class="nav-links">
            <a href="home_admin.php" class="nav-link">Dashboard</a>
            <a href="pelanggan.php" class="nav-link active">Pelanggan</a>
            <a href="kendaraan.php" class="nav-link">Kendaraan</a>
            <a href="servis.php" class="nav-link">Servis</a>
        </nav>
    </div>
    <div class="navbar-right">
        <div class="user-pill">
            <div class="avatar"><?= strtoupper(substr($adminName,0,1)); ?></div>
            <span><?= htmlspecialchars($adminName); ?></span>
        </div>
        <a class="logout-link" href="logout.php">Logout</a>
    </div>
</header>

<main class="page">
    <section class="page-header">
        <h1>Kelola Pelanggan</h1>
        <small>Manage data pelanggan bengkel</small>
    </section>

    <div style="height:18px;"></div>

    <section class="card">
        <?php if ($flash_success): ?>
            <div class="alert alert-success"><?= htmlspecialchars($flash_success); ?></div>
        <?php endif; ?>
        <?php if ($flash_error): ?>
            <div class="alert alert-error"><?= htmlspecialchars($flash_error); ?></div>
        <?php endif; ?>

        <div class="toolbar">
            <input
              type="text"
              id="searchInput"
              class="search-input"
              placeholder="Cari pelanggan (nama / email)..."
            />
            <button class="btn-primary" onclick="location.href='pelanggan_tambah.php'">
                <i class="ri-add-line"></i>
                <span>Tambah Pelanggan</span>
            </button>
        </div>

        <div style="overflow-x:auto;">
            <table id="pelangganTable">
                <thead>
                    <tr>
                        <th style="width:30%">Nama</th>
                        <th style="width:35%">Email</th>
                        <th style="width:20%">Role</th>
                        <th style="width:15%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (empty($pelanggan)): ?>
                    <tr>
                        <td colspan="4">Belum ada data pelanggan.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($pelanggan as $p): ?>
                        <tr>
                            <td><?= htmlspecialchars($p['name']); ?></td>
                            <td><?= htmlspecialchars($p['email']); ?></td>
                            <td><span class="badge-role"><?= htmlspecialchars($p['role']); ?></span></td>
                            <td>
                                <div class="aksi">
                                    <a href="pelanggan_edit.php?id=<?= (int)$p['user_id']; ?>" title="Edit">
                                        <i class="ri-pencil-line icon-edit"></i>
                                    </a>
                                    <form method="POST" action="pelanggan_hapus.php" onsubmit="return confirm('Hapus pelanggan ini?');">
                                        <input type="hidden" name="id" value="<?= (int)$p['user_id']; ?>">
                                        <button type="submit" title="Hapus">
                                            <i class="ri-delete-bin-6-line icon-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>

<script>
// Filter tabel by search (nama/email)
const searchInput = document.getElementById('searchInput');
const table = document.getElementById('pelangganTable').getElementsByTagName('tbody')[0];

searchInput.addEventListener('input', function() {
    const q = this.value.toLowerCase();
    Array.from(table.rows).forEach(row => {
        const nama  = row.cells[0]?.textContent.toLowerCase() || '';
        const email = row.cells[1]?.textContent.toLowerCase() || '';
        row.style.display = (nama.includes(q) || email.includes(q)) ? '' : 'none';
    });
});
</script>
</body>
</html>
