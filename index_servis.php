<?php
// index_servis.php
session_start();

require_once 'Client_servis.php';
require_once 'Client_kendaraan.php';

// SESUAIKAN BASE URL API DENGAN PUNYAMU
$CS = new ClientServis("http://172.20.10.2/bengkelServisApp/api.php");
$CK = new ClientKendaraan("http://172.20.10.2/bengkelServisApp/api.php");

// optional: hanya admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

$adminName = $_SESSION['name'] ?? 'Admin';

// ambil data servis + kendaraan via REST
$data_servis     = $CS->getAll();
if (!is_array($data_servis)) $data_servis = [];

$data_kendaraan  = $CK->getAll();
if (!is_array($data_kendaraan)) $data_kendaraan = [];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Servis - Bengkel AutoCare</title>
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
            flex-wrap:wrap;
        }

        .search-input{
            width:360px;max-width:100%;
            border-radius:999px;border:1px solid #e5e7eb;
            padding:10px 14px;font-size:14px;background:#f9fafb;
        }

        .status-filter{
            border-radius:999px;border:1px solid #e5e7eb;
            padding:9px 12px;
            font-size:14px;
            background:#f9fafb;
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
        th,td{padding:12px 10px;text-align:left;vertical-align:top}
        th{
            font-weight:600;color:var(--text-muted);
            font-size:13px;border-bottom:1px solid #e5e7eb;
        }
        tbody tr:nth-child(even){background:#f9fafb}
        tbody tr:hover{background:#eef2ff}
        .text-right{text-align:right}

        .sub-text{
            font-size:12px;
            color:var(--text-muted);
        }

        .icon-btn{
            background:transparent;border:none;
            cursor:pointer;font-size:16px;
        }
        .icon-view{color:#16a34a}
        .icon-edit{color:#fb923c}
        .icon-delete{color:var(--danger)}
        .icon-btn:focus{outline:none}

        /* BADGE STATUS */
        .badge{
            display:inline-flex;
            align-items:center;
            justify-content:center;
            padding:4px 10px;
            border-radius:999px;
            font-size:12px;
            font-weight:500;
        }
        .badge-selesai{
            background:#dcfce7;
            color:#15803d;
        }
        .badge-proses{
            background:#dbeafe;
            color:#1d4ed8;
        }
        .badge-menunggu{
            background:#fef9c3;
            color:#854d0e;
        }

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
        input[type="date"],
        select,
        textarea{
            width:100%;
            border-radius:12px;
            border:1px solid #d1d5db;
            padding:9px 11px;
            font-size:14px;
            background:#f9fafb;
            transition:border .15s, box-shadow .15s, background .15s;
            resize:vertical;
        }
        textarea{
            min-height:80px;
        }
        input[type="text"]:focus,
        input[type="date"]:focus,
        select:focus,
        textarea:focus{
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
            <a href="index_kendaraan.php" class="nav-link">Kendaraan</a>
            <a href="index_servis.php" class="nav-link active">Servis</a>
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
        <h1>Kelola Servis</h1>
        <small>Manajemen data servis kendaraan.</small>
    </section>

    <section class="card">
        <div class="card-header">
            <input id="searchInput" type="text" class="search-input"
                   placeholder="Cari servis (pelanggan / plat / keluhan)...">

            <select id="statusFilter" class="status-filter">
                <option value="">Semua Status</option>
                <option value="selesai">Selesai</option>
                <option value="proses">Dalam Proses</option>
                <option value="menunggu">Menunggu</option>
            </select>

            <button type="button" class="btn-primary" id="btnShowTambah">
                <i class="ri-add-line"></i>
                <span>Tambah Servis</span>
            </button>
        </div>

        <div class="table-wrapper">
            <table id="servisTable">
                <thead>
                <tr>
                    <th>ID Servis</th>
                    <th>Pelanggan & Kendaraan</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th class="text-right">Aksi</th>
                </tr>
                </thead>
                <tbody>
                <?php if (count($data_servis)): ?>
                    <?php foreach ($data_servis as $row): ?>
                        <?php
                        $status = $row['status'] ?? 'menunggu';
                        $statusClass = 'badge-menunggu';
                        $statusLabel = 'Menunggu';
                        if ($status === 'selesai') {
                            $statusClass = 'badge-selesai';
                            $statusLabel = 'Selesai';
                        } elseif ($status === 'proses') {
                            $statusClass = 'badge-proses';
                            $statusLabel = 'Dalam Proses';
                        }
                        $kodeServis = 'SRV' . str_pad($row['servis_id'], 3, '0', STR_PAD_LEFT);
                        ?>
                        <tr data-status="<?php echo htmlspecialchars($status); ?>">
                            <td><?php echo htmlspecialchars($kodeServis); ?></td>
                            <td>
                                <div><?php echo htmlspecialchars($row['name'] ?? '-'); ?></div>
                                <div class="sub-text">
                                    <?php echo htmlspecialchars(($row['nomor_plat'] ?? '') . ' • ' . ($row['merk'] ?? '')); ?>
                                </div>
                                <div class="sub-text">
                                    Keluhan: <?php echo htmlspecialchars($row['keluhan'] ?? '-'); ?>
                                </div>
                            </td>
                            <td><?php echo htmlspecialchars($row['tanggal_ajuan'] ?? ''); ?></td>
                            <td>
                                <span class="badge <?php echo $statusClass; ?>">
                                    <?php echo $statusLabel; ?>
                                </span>
                            </td>
                            <td class="text-right">
                                <a class="icon-btn icon-view"
                                   href="index_detail_servis.php?servis_id=<?php echo $row['servis_id']; ?>"
                                   title="Lihat Detail">
                                    <i class="ri-eye-line"></i>
                                </a>

                                <button
                                    class="icon-btn icon-edit btnEdit"
                                    type="button"
                                    title="Edit Servis"
                                    data-id="<?php echo $row['servis_id']; ?>"
                                    data-kendaraan="<?php echo htmlspecialchars(($row['nomor_plat'] ?? '') . ' • ' . ($row['merk'] ?? ''), ENT_QUOTES); ?>"
                                    data-pelanggan="<?php echo htmlspecialchars($row['name'] ?? '', ENT_QUOTES); ?>"
                                    data-keluhan="<?php echo htmlspecialchars($row['keluhan'] ?? '', ENT_QUOTES); ?>"
                                    data-status="<?php echo htmlspecialchars($status, ENT_QUOTES); ?>"
                                    data-tanggal="<?php echo htmlspecialchars($row['tanggal_ajuan'] ?? '', ENT_QUOTES); ?>"
                                >
                                    <i class="ri-pencil-line"></i>
                                </button>

                                <a class="icon-btn icon-delete"
                                   href="proses_servis.php?aksi=hapus&servis_id=<?php echo $row['servis_id']; ?>"
                                   onclick="return confirm('Hapus servis ini?');"
                                   title="Hapus Servis">
                                    <i class="ri-delete-bin-6-line"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="5">Belum ada data servis.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>

<!-- MODAL TAMBAH SERVIS -->
<div class="modal-backdrop" id="modalTambah">
    <div class="modal">
        <h2 class="modal-title">Tambah Servis</h2>
        <p class="modal-subtitle">Buat order servis baru untuk kendaraan.</p>

        <form method="post" action="proses_servis.php">
            <input type="hidden" name="aksi" value="tambah">

            <div class="form-group">
                <label for="kendaraan_id_tambah">Kendaraan</label>
                <select id="kendaraan_id_tambah" name="kendaraan_id" required>
                    <option value="">Pilih kendaraan...</option>
                    <?php foreach ($data_kendaraan as $k): ?>
                        <option value="<?php echo $k['kendaraan_id']; ?>">
                            <?php echo htmlspecialchars(($k['nomor_plat'] ?? '') . ' • ' . ($k['merk'] ?? '') . ' • ' . ($k['pemilik'] ?? ''), ENT_QUOTES); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="keluhan_tambah">Keluhan</label>
                <textarea id="keluhan_tambah" name="keluhan"
                          placeholder="Contoh: Mesin bergetar saat kecepatan tinggi"
                          required></textarea>
            </div>

            <div class="form-group">
                <label for="tanggal_tambah">Tanggal Ajuan</label>
                <input id="tanggal_tambah" type="date" name="tanggal_ajuan"
                       value="<?php echo date('Y-m-d'); ?>" required>
            </div>

            <div class="modal-footer">
                <button type="submit" class="btn-primary">Simpan</button>
                <button type="button" class="btn-secondary" data-close="#modalTambah">Batal</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL EDIT SERVIS -->
<div class="modal-backdrop" id="modalEdit">
    <div class="modal">
        <h2 class="modal-title">Edit Servis</h2>
        <p class="modal-subtitle">Perbarui status dan keluhan servis.</p>

        <form method="post" action="proses_servis.php">
            <input type="hidden" name="aksi" value="update">
            <input type="hidden" name="servis_id" id="edit_servis_id">

            <div class="form-group">
                <label>Pelanggan & Kendaraan</label>
                <div id="edit_info" class="sub-text" style="font-size:13px;"></div>
            </div>

            <div class="form-group">
                <label for="edit_tanggal">Tanggal Ajuan</label>
                <input id="edit_tanggal" type="text" disabled>
                <small style="font-size:11px;color:var(--text-muted)">
                    Tanggal tidak dapat diubah dari sini.
                </small>
            </div>

            <div class="form-group">
                <label for="edit_keluhan">Keluhan</label>
                <textarea id="edit_keluhan" name="keluhan" required></textarea>
            </div>

            <div class="form-group">
                <label for="edit_status">Status</label>
                <select id="edit_status" name="status">
                    <option value="menunggu">Menunggu</option>
                    <option value="proses">Proses</option>
                    <option value="selesai">Selesai</option>
                </select>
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
            var id        = btn.dataset.id;
            var kendaraan = btn.dataset.kendaraan || '';
            var pelanggan = btn.dataset.pelanggan || '';
            var keluhan   = btn.dataset.keluhan || '';
            var status    = btn.dataset.status || 'menunggu';
            var tanggal   = btn.dataset.tanggal || '';

            document.getElementById('edit_servis_id').value = id;
            document.getElementById('edit_keluhan').value   = keluhan;
            document.getElementById('edit_tanggal').value   = tanggal;
            document.getElementById('edit_info').textContent =
                (pelanggan ? pelanggan + ' • ' : '') + kendaraan;

            var sel = document.getElementById('edit_status');
            if (sel) {
                Array.from(sel.options).forEach(function (opt) {
                    opt.selected = (opt.value === status);
                });
            }

            document.getElementById('modalEdit').classList.add('show');
        });
    });

    // search + filter status
    function applyFilter() {
        var q = (document.getElementById('searchInput')?.value || '').toLowerCase();
        var statusFilter = document.getElementById('statusFilter')?.value || '';

        var rows = document.querySelectorAll('#servisTable tbody tr');
        rows.forEach(function (tr) {
            var text   = tr.textContent.toLowerCase();
            var status = tr.getAttribute('data-status') || '';

            var matchText   = text.indexOf(q) !== -1;
            var matchStatus = !statusFilter || status === statusFilter;

            tr.style.display = (matchText && matchStatus) ? '' : 'none';
        });
    }

    document.getElementById('searchInput')?.addEventListener('input', applyFilter);
    document.getElementById('statusFilter')?.addEventListener('change', applyFilter);
</script>
</body>
</html>
