<?php
// index_kendaraan.php
session_start();

require_once 'Client_kendaraan.php';
require_once 'Client_user.php';

// SESUAIKAN BASE URL API DENGAN PUNYAMU
$CK = new ClientKendaraan("http://172.20.10.2/bengkelServisApp/api.php");
$CU = new ClientUser("http://172.20.10.2/bengkelServisApp/api.php");

// optional: hanya admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

$adminName = $_SESSION['name'] ?? 'Admin';

// ambil data kendaraan + user via REST
$data_kendaraan = $CK->getAll();
if (!is_array($data_kendaraan)) $data_kendaraan = [];

$data_user = $CU->getAll();
if (!is_array($data_user)) $data_user = [];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Kendaraan - Bengkel AutoCare</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.5.0/remixicon.min.css"/>

    <style>
        :root{
            --primary:#2563eb;
            --primary-soft:#e0ecff;
            --bg:#f4f5fb;
            --card:#ffffff;
            --text-main:#111827;
            --text-muted:#6b7280;
            --danger:#ef4444;
            --radius-lg:18px;
            --shadow-soft:0 18px 40px rgba(15,23,42,.12);
        }
        *{box-sizing:border-box}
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
        }
        .navbar-left{display:flex;align-items:center;gap:12px}
        .brand-icon{
            width:34px;height:34px;border-radius:999px;
            background:#1d4ed8;display:flex;align-items:center;
            justify-content:center;font-size:18px;
        }
        .brand-text{font-weight:700;font-size:18px}
        .nav-links{display:flex;gap:10px;margin-left:40px}
        .nav-link{
            padding:8px 16px;border-radius:999px;
            font-size:14px;text-decoration:none;color:#e5e7eb;
        }
        .nav-link.active{background:#1d4ed8;color:#fff;font-weight:600}
        .navbar-right{display:flex;align-items:center;gap:10px}
        .user-pill{
            background:rgba(15,23,42,.18);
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
        .logout-link:hover{opacity:1;text-decoration:underline}

        /* PAGE */
        .page{max-width:1180px;margin:26px auto 40px;padding:0 20px}
        .page-header{margin-bottom:16px}
        .page-header h1{font-size:28px;margin:0 0 6px}
        .page-header small{color:var(--text-muted)}

        .card{
            background:var(--card);
            border-radius:22px;
            box-shadow:var(--shadow-soft);
            padding:20px 22px;
        }

        .card-header{
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:16px;
            gap:10px;
        }

        .search-input{
            width:420px;max-width:100%;
            border-radius:999px;border:1px solid #e5e7eb;
            padding:10px 14px;font-size:14px;background:#f9fafb;
        }

        .btn-primary{
            border:none;border-radius:999px;
            background:linear-gradient(135deg,var(--primary),#1d4ed8);
            color:#fff;padding:10px 18px;font-size:14px;
            font-weight:600;cursor:pointer;
            box-shadow:0 14px 30px rgba(37,99,235,.55);
            display:inline-flex;align-items:center;gap:6px;
        }
        .btn-primary i{font-size:16px}
        .btn-primary:hover{
            transform:translateY(-1px);
            box-shadow:0 18px 40px rgba(15,23,42,.38);
        }

        table{width:100%;border-collapse:collapse;font-size:14px}
        thead{background:#f3f4ff}
        th,td{padding:12px 10px;text-align:left}
        th{
            font-weight:600;color:var(--text-muted);
            font-size:13px;border-bottom:1px solid #e5e7eb;
        }
        tbody tr:nth-child(even){background:#f9fafb}
        tbody tr:hover{background:#eef2ff}
        .text-right{text-align:right}

        .icon-btn{
            background:transparent;border:none;
            cursor:pointer;font-size:16px;
        }
        .icon-edit{color:#fb923c}
        .icon-delete{color:var(--danger)}
        .icon-btn:focus{outline:none}

        /* MODAL */
        .modal-backdrop{
            position:fixed;
            inset:0;
            background:rgba(15,23,42,.35);
            display:none;
            align-items:center;
            justify-content:center;
            z-index:40;
        }
        .modal-backdrop.show{display:flex}
        .modal{
            background:#f9fafb;
            border-radius:22px;
            box-shadow:0 25px 65px rgba(15,23,42,.4);
            max-width:640px;
            width:100%;
            padding:24px 26px 22px;
        }
        .modal-title{font-size:20px;font-weight:700;margin:0 0 6px}
        .modal-subtitle{font-size:13px;color:var(--text-muted);margin:0 0 16px}
        .form-group{margin-bottom:12px}
        label{
            display:block;font-size:13px;font-weight:600;
            color:#374151;margin-bottom:4px;
        }
        input[type="text"],
        select{
            width:100%;
            border-radius:12px;
            border:1px solid #d1d5db;
            padding:9px 11px;
            font-size:14px;
            background:#f9fafb;
            transition:border .15s, box-shadow .15s, background .15s;
        }
        input[type="text"]:focus,
        select:focus{
            outline:none;
            border-color:var(--primary);
            background:#fff;
            box-shadow:0 0 0 3px rgba(37,99,235,.25);
        }

        .modal-footer{
            margin-top:18px;
            display:flex;
            gap:10px;
            justify-content:flex-start;
        }
        .btn-secondary{
            border:none;border-radius:999px;
            padding:9px 18px;
            font-size:14px;font-weight:500;
            background:#e5e7eb;color:#111827;
            cursor:pointer;
        }
        .btn-secondary:hover{background:#d1d5db}

        @media (max-width:768px){
            .navbar{padding:12px 16px;flex-wrap:wrap;gap:10px}
            .nav-links{margin-left:0;flex-wrap:wrap}
            .page{padding:0 12px}
            .card{padding:16px}
        }
    </style>
</head>
<body>

<header class="navbar">
    <div class="navbar-left">
        <div class="brand-icon"><i class="ri-tools-line"></i></div>
        <div>
            <div class="brand-text">Bengkel AutoCare</div>
        </div>
        <nav class="nav-links">
            <a href="home_admin.php" class="nav-link">Dashboard</a>
            <a href="index_user.php" class="nav-link">Pelanggan</a>
            <a href="index_kendaraan.php" class="nav-link active">Kendaraan</a>
            <a href="index_servis.php" class="nav-link">Servis</a>
        </nav>
    </div>
    <div class="navbar-right">
        <div class="user-pill">
            <div class="avatar"><?php echo strtoupper(substr($adminName,0,1)); ?></div>
            <span><?php echo htmlspecialchars($adminName); ?></span>
        </div>
        <a href="logout.php" class="logout-link">Logout</a>
    </div>
</header>

<main class="page">
    <section class="page-header">
        <h1>Kelola Kendaraan</h1>
        <small>Manajemen data kendaraan pelanggan.</small>
    </section>

    <section class="card">
        <div class="card-header">
            <input id="searchInput" type="text" class="search-input"
                   placeholder="Cari kendaraan (plat / pemilik / merk)...">
            <button type="button" class="btn-primary" id="btnShowTambah">
                <i class="ri-add-line"></i>
                <span>Tambah Kendaraan</span>
            </button>
        </div>

        <div class="table-wrapper">
            <table id="kendaraanTable">
                <thead>
                <tr>
                    <th>No. Plat</th>
                    <th>Jenis</th>
                    <th>Merk</th>
                    <th>Pemilik</th>
                    <th class="text-right">Aksi</th>
                </tr>
                </thead>
                <tbody>
                <?php if (count($data_kendaraan)): ?>
                    <?php foreach ($data_kendaraan as $row): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['nomor_plat']); ?></td>
                            <td><?php echo htmlspecialchars($row['jenis']); ?></td>
                            <td><?php echo htmlspecialchars($row['merk']); ?></td>
                            <td><?php echo htmlspecialchars($row['pemilik']); ?></td>
                            <td class="text-right">
                                <button
                                    class="icon-btn icon-edit btnEdit"
                                    type="button"
                                    data-id="<?php echo $row['kendaraan_id']; ?>"
                                    data-user-id="<?php echo $row['user_id']; ?>"
                                    data-plat="<?php echo htmlspecialchars($row['nomor_plat'],ENT_QUOTES); ?>"
                                    data-jenis="<?php echo htmlspecialchars($row['jenis'],ENT_QUOTES); ?>"
                                    data-merk="<?php echo htmlspecialchars($row['merk'],ENT_QUOTES); ?>"
                                >
                                    <i class="ri-pencil-line"></i>
                                </button>
                                <a class="icon-btn icon-delete"
                                   href="proses_kendaraan.php?aksi=hapus&kendaraan_id=<?php echo $row['kendaraan_id']; ?>"
                                   onclick="return confirm('Hapus kendaraan ini?');">
                                    <i class="ri-delete-bin-6-line"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="5">Belum ada data kendaraan.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>

<!-- MODAL TAMBAH -->
<div class="modal-backdrop" id="modalTambah">
    <div class="modal">
        <h2 class="modal-title">Tambah Kendaraan</h2>
        <p class="modal-subtitle">Tambahkan kendaraan baru ke sistem.</p>

        <form method="post" action="proses_kendaraan.php">
            <input type="hidden" name="aksi" value="tambah">

            <div class="form-group">
                <label for="user_id_tambah">Pemilik</label>
                <select id="user_id_tambah" name="user_id" required>
                    <option value="">Pilih pemilik...</option>
                    <?php foreach ($data_user as $u): ?>
                        <option value="<?php echo $u['user_id']; ?>">
                            <?php echo htmlspecialchars($u['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="plat_tambah">Nomor Plat</label>
                <input id="plat_tambah" type="text" name="nomor_plat"
                       placeholder="Contoh: B 1234 ABC" required>
            </div>

            <div class="form-group">
                <label for="jenis_tambah">Jenis Kendaraan</label>
                <input id="jenis_tambah" type="text" name="jenis"
                       placeholder="Mobil / Motor" required>
            </div>

            <div class="form-group">
                <label for="merk_tambah">Merk</label>
                <input id="merk_tambah" type="text" name="merk"
                       placeholder="Honda Brio, Yamaha NMAX, dll." required>
            </div>

            <div class="modal-footer">
                <button type="submit" class="btn-primary">Simpan</button>
                <button type="button" class="btn-secondary" data-close="#modalTambah">Batal</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL EDIT -->
<div class="modal-backdrop" id="modalEdit">
    <div class="modal">
        <h2 class="modal-title">Edit Kendaraan</h2>
        <p class="modal-subtitle">Perbarui data kendaraan pelanggan.</p>

        <form method="post" action="proses_kendaraan.php">
            <input type="hidden" name="aksi" value="update">
            <input type="hidden" name="kendaraan_id" id="edit_kendaraan_id">
            <!-- untuk dikirim ke proses_kendaraan (walau select di-disable) -->
            <input type="hidden" name="user_id" id="edit_user_id_hidden">

            <div class="form-group">
                <label for="edit_user_id">Pemilik</label>
                <select id="edit_user_id" disabled>
                    <?php foreach ($data_user as $u): ?>
                        <option value="<?php echo $u['user_id']; ?>">
                            <?php echo htmlspecialchars($u['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <small style="font-size:11px;color:var(--text-muted)">
                    Pemilik tidak bisa diubah dari sini.
                </small>
            </div>

            <div class="form-group">
                <label for="edit_plat">Nomor Plat</label>
                <input id="edit_plat" type="text" name="nomor_plat" required>
            </div>

            <div class="form-group">
                <label for="edit_jenis">Jenis Kendaraan</label>
                <input id="edit_jenis" type="text" name="jenis" required>
            </div>

            <div class="form-group">
                <label for="edit_merk">Merk</label>
                <input id="edit_merk" type="text" name="merk" required>
            </div>

            <div class="modal-footer">
                <button type="submit" class="btn-primary">Simpan Perubahan</button>
                <button type="button" class="btn-secondary" data-close="#modalEdit">Batal</button>
            </div>
        </form>
    </div>
</div>

<script>
    // buka modal tambah
    document.getElementById('btnShowTambah')?.addEventListener('click', function () {
        document.getElementById('modalTambah').classList.add('show');
    });

    // tombol batal di modal
    document.querySelectorAll('[data-close]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var target = btn.getAttribute('data-close');
            var el = document.querySelector(target);
            if (el) el.classList.remove('show');
        });
    });

    // klik overlay tutup modal
    ['modalTambah', 'modalEdit'].forEach(function (id) {
        var backdrop = document.getElementById(id);
        if (!backdrop) return;
        backdrop.addEventListener('click', function (e) {
            if (e.target === backdrop) backdrop.classList.remove('show');
        });
    });

    // isi modal edit saat klik icon edit
    document.querySelectorAll('.btnEdit').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var id = btn.dataset.id;
            var userId = btn.dataset.userId;
            var plat = btn.dataset.plat || '';
            var jenis = btn.dataset.jenis || '';
            var merk = btn.dataset.merk || '';

            document.getElementById('edit_kendaraan_id').value = id;
            document.getElementById('edit_plat').value = plat;
            document.getElementById('edit_jenis').value = jenis;
            document.getElementById('edit_merk').value = merk;

            // set select pemilik (hanya tampilan), dan hidden user_id untuk proses
            var sel = document.getElementById('edit_user_id');
            if (sel) {
                Array.from(sel.options).forEach(function (opt) {
                    opt.selected = (opt.value === userId);
                });
            }
            document.getElementById('edit_user_id_hidden').value = userId;

            document.getElementById('modalEdit').classList.add('show');
        });
    });

    // simple search filter
    document.getElementById('searchInput')?.addEventListener('input', function () {
        var q = this.value.toLowerCase();
        var rows = document.querySelectorAll('#kendaraanTable tbody tr');
        rows.forEach(function (tr) {
            var text = tr.textContent.toLowerCase();
            tr.style.display = text.indexOf(q) !== -1 ? '' : 'none';
        });
    });
</script>
</body>
</html>
