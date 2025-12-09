<?php
// pelanggan_edit.php
require_once 'config_client.php';

// Wajib login sebagai admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

$adminName = $_SESSION['name'] ?? 'Admin';
$id = $_GET['id'] ?? null;

if (!$id) {
    header('Location: pelanggan.php');
    exit;
}

$error = null;

// ---------------------------------
// Ambil data pelanggan (GET /users/{id})
// ---------------------------------
$pelanggan = api_request('GET', "users/$id");
if (!$pelanggan || !isset($pelanggan['user_id'])) {
    $_SESSION['flash_error'] = 'Data pelanggan tidak ditemukan.';
    header('Location: pelanggan.php');
    exit;
}

// Kalau form disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');

    if ($name === '' || $email === '') {
        $error = 'Nama dan email wajib diisi.';
    } else {
        // role kita paksa tetap "pelanggan"
        $payload = [
            'name'  => $name,
            'email' => $email,
            'role'  => 'pelanggan',
        ];

        $res = api_request('PUT', "users/$id", $payload);

        if (isset($res['status']) && $res['status'] === 'success') {
            $_SESSION['flash_success'] = 'Data pelanggan berhasil diperbarui.';
            header('Location: pelanggan.php');
            exit;
        } else {
            $error = 'Gagal mengupdate pelanggan: ' . htmlspecialchars($res['error'] ?? 'Unknown error');
        }
    }

    // kalau error, isi form pakai data yang baru diinput
    $pelanggan['name']  = $name;
    $pelanggan['email'] = $email;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Pelanggan - Bengkel AutoCare</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.5.0/remixicon.min.css"
    />
    <style>
        :root{
            --primary:#2563eb;
            --primary-dark:#1d4ed8;
            --bg:#f3f4ff;
            --card:#ffffff;
            --text-main:#0f172a;
            --text-muted:#6b7280;
            --radius-lg:22px;
            --shadow-soft:0 22px 55px rgba(15,23,42,0.12);
        }
        *{box-sizing:border-box;}
        body{
            margin:0;
            font-family:system-ui,-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif;
            background:var(--bg);
            color:var(--text-main);
        }
        /* NAVBAR */
        .navbar{
            background:var(--primary);
            color:#fff;
            padding:14px 40px;
            display:flex;
            align-items:center;
            justify-content:space-between;
            position:sticky;
            top:0;
            z-index:30;
        }
        .navbar-left{display:flex;align-items:center;gap:12px;}
        .brand-icon{
            width:34px;height:34px;border-radius:999px;
            background:#1d4ed8;display:flex;align-items:center;justify-content:center;
        }
        .brand-text{font-weight:700;font-size:18px;}
        .nav-links{display:flex;gap:10px;margin-left:40px;}
        .nav-link{
            padding:8px 16px;border-radius:999px;font-size:14px;
            text-decoration:none;color:#e5e7eb;
        }
        .nav-link.active{background:#1d4ed8;color:#fff;font-weight:600;}
        .navbar-right{display:flex;align-items:center;gap:10px;}
        .user-pill{
            background:rgba(15,23,42,0.18);
            padding:6px 14px;border-radius:999px;
            display:flex;align-items:center;gap:8px;font-size:14px;
        }
        .avatar{
            width:28px;height:28px;border-radius:999px;
            background:linear-gradient(135deg,#fde68a,#f97316);
            display:flex;align-items:center;justify-content:center;
            font-weight:600;font-size:14px;color:#111827;
        }
        .logout-link{
            text-decoration:none;color:#e5e7eb;font-size:13px;opacity:.8;
        }
        .logout-link:hover{opacity:1;text-decoration:underline;}

        /* LAYOUT */
        .page{
            max-width:1100px;
            margin:26px auto 40px;
            padding:0 24px;
        }
        .page-header h1{
            margin:0;
            font-size:28px;
        }
        .page-header p{
            margin:6px 0 0;
            color:var(--text-muted);
            font-size:14px;
        }

        .form-wrapper{margin-top:22px;}
        .card{
            background:var(--card);
            border-radius:28px;
            box-shadow:var(--shadow-soft);
            padding:26px 28px 24px;
            max-width:850px;
            margin:0 auto;
        }
        .form-grid{
            display:flex;
            flex-direction:column;
            gap:14px;
        }
        .field{display:flex;flex-direction:column;gap:6px;}
        label{
            font-size:13px;
            font-weight:600;
            color:#374151;
        }
        input{
            border-radius:14px;
            border:1px solid #e5e7eb;
            padding:.8rem 1rem;
            font-size:.95rem;
            background:#f9fafb;
            transition:border .15s ease,box-shadow .15s ease,background .15s ease,transform .1s ease;
        }
        input::placeholder{color:#9ca3af;}
        input:focus{
            outline:none;
            border-color:var(--primary);
            background:#fff;
            box-shadow:0 0 0 2px rgba(37,99,235,.28);
            transform:translateY(-1px);
        }

        .readonly-pill{
            display:inline-flex;
            align-items:center;
            gap:6px;
            padding:.45rem .9rem;
            border-radius:999px;
            background:#eff6ff;
            color:#1d4ed8;
            font-size:.85rem;
            font-weight:600;
        }

        .alert-error{
            background:#fee2e2;
            color:#b91c1c;
            border:1px solid #fecaca;
            border-radius:14px;
            padding:10px 12px;
            margin-bottom:16px;
            font-size:13px;
        }

        .actions{
            margin-top:18px;
            display:flex;
            gap:10px;
        }
        .btn-primary{
            border:none;
            border-radius:999px;
            background:linear-gradient(135deg,var(--primary),var(--primary-dark));
            color:#fff;
            padding:.8rem 1.8rem;
            font-size:.95rem;
            font-weight:600;
            cursor:pointer;
            box-shadow:0 20px 45px rgba(37,99,235,.6);
            display:inline-flex;
            align-items:center;
            gap:6px;
        }
        .btn-primary:hover{
            transform:translateY(-1px);
            box-shadow:0 26px 60px rgba(15,23,42,.45);
        }
        .btn-secondary{
            border:none;
            border-radius:999px;
            background:#e5e7eb;
            color:#111827;
            padding:.8rem 1.6rem;
            font-size:.9rem;
            font-weight:500;
            cursor:pointer;
        }
        .btn-secondary:hover{
            background:#d1d5db;
        }

        @media (max-width:768px){
            .navbar{padding:12px 16px;flex-wrap:wrap;}
            .nav-links{margin-left:0;flex-wrap:wrap;}
            .card{padding:20px 16px;border-radius:20px;}
        }
    </style>
</head>
<body>
<header class="navbar">
    <div class="navbar-left">
        <div class="brand-icon">🔧</div>
        <div class="brand-text">Bengkel AutoCare</div>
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
        <h1>Edit Pelanggan</h1>
        <p>Perbarui data pelanggan yang sudah terdaftar.</p>
    </section>

    <section class="form-wrapper">
        <div class="card">
            <?php if ($error): ?>
                <div class="alert-error"><?= $error; ?></div>
            <?php endif; ?>

            <form method="POST" class="form-grid">
                <div class="field">
                    <label for="name">Nama Lengkap</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="<?= htmlspecialchars($pelanggan['name'] ?? '') ?>"
                        placeholder="Nama pelanggan"
                        required
                    >
                </div>

                <div class="field">
                    <label for="email">Email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="<?= htmlspecialchars($pelanggan['email'] ?? '') ?>"
                        placeholder="email@contoh.com"
                        required
                    >
                </div>

                <div class="field">
                    <label>Role</label>
                    <div class="readonly-pill">
                        <i class="ri-user-3-line"></i>
                        <span>Pelanggan</span>
                    </div>
                </div>

                <div class="actions">
                    <button type="submit" class="btn-primary">
                        <i class="ri-save-2-line"></i>
                        <span>Simpan Perubahan</span>
                    </button>
                    <button type="button" class="btn-secondary" onclick="window.location='pelanggan.php'">
                        Batal
                    </button>
                </div>
            </form>
        </div>
    </section>
</main>
</body>
</html>
