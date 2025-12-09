<?php
// index_detail_servis.php (ADMIN)

session_start();

require_once "Client_detail_servis.php";
require_once "Client_user.php";
require_once "Client_servis.php"; // supaya bisa ambil info servis untuk header

$BASE_API = "http://172.20.10.2/bengkelServisApp/api.php";

$CD = new ClientDetailServis($BASE_API);
$CU = new ClientUser($BASE_API);
$CS = new ClientServis($BASE_API);

// optional: hanya admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

$adminName = $_SESSION['name'] ?? 'Admin';

// --- ambil servis_id dari query ---
$servis_id = $_GET['servis_id'] ?? null;
if (!$servis_id) {
    echo "Servis ID tidak valid.";
    exit;
}

// --- data servis utama (pelanggan, plat, status, dll) ---
$servis = $CS->getById($servis_id);

// --- data detail servis (riwayat tindakan) ---
$data_detail = $CD->getByServis($servis_id);
if (!is_array($data_detail)) $data_detail = [];

// --- daftar admin (user) ---
$data_admin  = $CU->getAll();
if (!is_array($data_admin)) $data_admin = [];

// --- cek apakah mode edit detail ---
$edit = isset($_GET['edit']);
$detail_edit = $edit ? $CD->getById($_GET['edit']) : null;

// hitung total biaya
$total_biaya = 0;
foreach ($data_detail as $d) {
    $total_biaya += (int)($d['biaya'] ?? 0);
}

// helper tampilan status
$status = $servis['status'] ?? 'menunggu';
$statusClass = [
    'selesai'  => 'bg-green-100 text-green-800',
    'proses'   => 'bg-blue-100 text-blue-800',
    'menunggu' => 'bg-yellow-100 text-yellow-800',
][$status] ?? 'bg-gray-100 text-gray-800';

$kodeServis = 'SRV' . str_pad($servis_id, 3, '0', STR_PAD_LEFT);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Servis - Bengkel AutoCare</title>

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.5.0/remixicon.min.css"/>

    <style>
        :root{
            --primary:#2563eb;
            --primary-dark:#1d4ed8;
            --bg:#f4f5fb;
            --card:#ffffff;
            --text-main:#111827;
            --text-muted:#6b7280;
            --danger:#ef4444;
            --radius-lg:18px;
            --shadow-soft:0 18px 40px rgba(15,23,42,.12);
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
        }
        .navbar-left{display:flex;align-items:center;gap:12px}
        .brand-icon{
            width:34px;height:34px;border-radius:999px;
            background:#1d4ed8;
            display:flex;align-items:center;justify-content:center;
            font-size:18px;
        }
        .brand-text{font-weight:700;font-size:18px}
        .brand-sub{font-size:11px;opacity:.85}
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
        .page-header{margin-bottom:18px;display:flex;justify-content:space-between;gap:16px;flex-wrap:wrap}
        .page-header h1{font-size:28px;margin:0 0 6px}
        .page-header small{color:var(--text-muted)}

        .back-link{
            display:inline-flex;align-items:center;gap:6px;
            font-size:14px;color:var(--primary);text-decoration:none;
        }
        .back-link:hover{text-decoration:underline;}

        .card{
            background:var(--card);
            border-radius:22px;
            box-shadow:var(--shadow-soft);
            padding:20px 22px;
            margin-bottom:18px;
        }

        .info-grid{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
            gap:14px 40px;
        }
        .info-label{font-size:11px;text-transform:uppercase;color:var(--text-muted);margin-bottom:2px}
        .info-value{font-size:14px;font-weight:600}

        .badge-status{
            display:inline-flex;align-items:center;
            padding:4px 10px;border-radius:999px;
            font-size:12px;font-weight:600;
        }

        /* FORM & TABLE */
        .section-title{display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;gap:10px}
        .section-title h2{margin:0;font-size:18px}
        .total-biaya-label{font-size:11px;text-transform:uppercase;color:var(--text-muted)}
        .total-biaya-value{font-size:18px;font-weight:700;color:#059669}

        .form-grid{
            display:grid;
            grid-template-columns:1.4fr .6fr .4fr;
            gap:12px;
        }
        @media (max-width:768px){
            .form-grid{grid-template-columns:1fr;}
            .navbar{padding:12px 16px;flex-wrap:wrap;gap:10px}
            .nav-links{margin-left:0;flex-wrap:wrap}
            .page{padding:0 12px}
        }

        label{
            display:block;font-size:12px;font-weight:600;color:#374151;margin-bottom:4px;
        }
        textarea,input,select{
            width:100%;
            border-radius:12px;
            border:1px solid #d1d5db;
            padding:8px 10px;
            font-size:13px;
            background:#f9fafb;
            resize:vertical;
        }
        textarea:focus,input:focus,select:focus{
            outline:none;
            border-color:var(--primary);
            background:#fff;
            box-shadow:0 0 0 3px rgba(37,99,235,.25);
        }

        .btn-primary{
            border:none;border-radius:999px;
            background:linear-gradient(135deg,var(--primary),var(--primary-dark));
            color:#fff;padding:9px 16px;font-size:14px;
            font-weight:600;cursor:pointer;
            display:inline-flex;align-items:center;gap:6px;
            box-shadow:0 16px 38px rgba(37,99,235,.55);
        }
        .btn-primary:hover{
            transform:translateY(-1px);
            box-shadow:0 20px 50px rgba(15,23,42,.38);
        }
        .btn-secondary{
            border:none;border-radius:999px;
            background:#e5e7eb;color:#111827;
            padding:8px 16px;font-size:14px;font-weight:500;cursor:pointer;
        }
        .btn-secondary:hover{background:#d1d5db;}

        table{width:100%;border-collapse:collapse;font-size:13px;margin-top:10px}
        thead{background:#f3f4ff}
        th,td{padding:10px 8px;text-align:left;vertical-align:top}
        th{font-weight:600;color:var(--text-muted);font-size:12px;border-bottom:1px solid #e5e7eb}
        tbody tr:nth-child(even){background:#f9fafb}
        tbody tr:hover{background:#eef2ff}

        .text-right{text-align:right}
        .icon-link{
            border:none;background:transparent;
            cursor:pointer;font-size:16px;
            display:inline-flex;align-items:center;justify-content:center;
            padding:0 4px;
        }
        .icon-edit{color:#fb923c}
        .icon-delete{color:var(--danger)}
        .icon-link a{color:inherit;text-decoration:none}
        .icon-link a:hover{opacity:.9;}
    </style>
</head>
<body>

<header class="navbar">
    <div class="navbar-left">
        <div class="brand-icon"><i class="ri-tools-line"></i></div>
        <div>
            <div class="brand-text">Bengkel AutoCare</div>
            <div class="brand-sub">Panel Admin</div>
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
            <div class="avatar"><?= strtoupper(substr($adminName,0,1)); ?></div>
            <span><?= htmlspecialchars($adminName); ?></span>
        </div>
        <a href="logout.php" class="logout-link">Logout</a>
    </div>
</header>

<main class="page">

    <section class="page-header">
        <div>
            <h1>Detail Servis</h1>
            <small>Kelola tindakan servis dan biaya untuk pesanan ini.</small>
        </div>
        <div>
            <a href="index_servis.php" class="back-link">
                <i class="ri-arrow-left-line"></i>
                Kembali ke daftar servis
            </a>
        </div>
    </section>

    <!-- INFO SERVIS -->
    <section class="card">
        <div class="info-grid">
            <div>
                <div class="info-label">ID Servis</div>
                <div class="info-value"><?= htmlspecialchars($kodeServis); ?></div>
            </div>
            <div>
                <div class="info-label">Pelanggan</div>
                <div class="info-value"><?= htmlspecialchars($servis['name'] ?? '-'); ?></div>
            </div>
            <div>
                <div class="info-label">Kendaraan</div>
                <div class="info-value">
                    <?= htmlspecialchars(($servis['nomor_plat'] ?? '-') . " • " . ($servis['merk'] ?? '-')); ?>
                </div>
            </div>
            <div>
                <div class="info-label">Tanggal Ajuan</div>
                <div class="info-value"><?= htmlspecialchars($servis['tanggal_ajuan'] ?? '-'); ?></div>
            </div>
            <div>
                <div class="info-label">Status Servis</div>
                <span class="badge-status <?= $statusClass; ?>">
                    <?= ucfirst($status); ?>
                </span>
            </div>
            <div style="grid-column:1/-1;">
                <div class="info-label">Keluhan</div>
                <div class="info-value" style="font-weight:500;">
                    <?= nl2br(htmlspecialchars($servis['keluhan'] ?? '-')); ?>
                </div>
            </div>
        </div>
    </section>

    <!-- DETAIL + FORM -->
    <section class="card">
        <div class="section-title">
            <div style="display:flex;align-items:center;gap:8px;">
                <i class="ri-history-line" style="color:#7c3aed;font-size:20px;"></i>
                <h2>Riwayat Tindakan &amp; Biaya</h2>
            </div>
            <div style="text-align:right;">
                <div class="total-biaya-label">Total Biaya</div>
                <div class="total-biaya-value">
                    Rp <?= number_format($total_biaya, 0, ',', '.'); ?>
                </div>
            </div>
        </div>

        <!-- FORM TAMBAH / EDIT -->
        <div style="border-top:1px solid #e5e7eb;padding-top:12px;margin-top:4px;">
            <h3 style="font-size:14px;font-weight:600;margin:0 0 8px;">
                <?= $edit ? "Edit Tindakan Servis" : "Tambah Tindakan Servis"; ?>
            </h3>

            <form method="post" action="proses_detail_servis.php">
                <input type="hidden" name="aksi" value="<?= $edit ? 'update' : 'tambah'; ?>">
                <input type="hidden" name="servis_id" value="<?= htmlspecialchars($servis_id); ?>">
                <?php if ($edit && $detail_edit): ?>
                    <input type="hidden" name="detail_id" value="<?= $detail_edit['detail_id']; ?>">
                <?php endif; ?>

                <div class="form-grid">
                    <div>
                        <label for="deskripsi_tindakan">Deskripsi Tindakan</label>
                        <textarea id="deskripsi_tindakan" name="deskripsi_tindakan" rows="3" required
                                  placeholder="Contoh: Ganti oli mesin, cek rem, dll."><?=
                            $edit && $detail_edit ? htmlspecialchars($detail_edit['deskripsi_tindakan']) : '';
                        ?></textarea>
                    </div>

                    <div>
                        <label for="biaya">Biaya (Rp)</label>
                        <input id="biaya" type="number" name="biaya" min="0" required
                               value="<?= $edit && $detail_edit ? htmlspecialchars($detail_edit['biaya']) : ''; ?>"
                               placeholder="contoh: 150000">
                    </div>

                    <div style="display:flex;flex-direction:column;gap:8px;">
                        <?php if (!$edit): ?>
                            <div>
                                <label for="tanggal_update">Tanggal</label>
                                <input id="tanggal_update" type="date" name="tanggal_update"
                                       value="<?= date('Y-m-d'); ?>" required>
                            </div>
                            <div>
                                <label for="admin_id">Admin</label>
                                <select id="admin_id" name="admin_id" required>
                                    <?php foreach ($data_admin as $a): ?>
                                        <option value="<?= $a['user_id']; ?>">
                                            <?= htmlspecialchars($a['name']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        <?php else: ?>
                            <!-- Saat edit, tanggal & admin tidak diubah -->
                            <div style="font-size:12px;color:var(--text-muted);margin-top:4px;">
                                Tanggal dan admin mengikuti data sebelumnya.
                            </div>
                        <?php endif; ?>

                        <div style="margin-top:auto;display:flex;gap:8px;justify-content:flex-end;">
                            <button type="submit" class="btn-primary">
                                <i class="ri-save-2-line"></i>
                                <span><?= $edit ? "Simpan Perubahan" : "Simpan"; ?></span>
                            </button>
                            <?php if ($edit): ?>
                                <a href="index_detail_servis.php?servis_id=<?= $servis_id; ?>" class="btn-secondary"
                                   style="display:inline-flex;align-items:center;justify-content:center;text-decoration:none;">
                                    Batal
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <!-- TABEL DETAIL -->
        <div style="margin-top:18px;">
            <h3 style="font-size:14px;font-weight:600;margin:0 0 6px;">Daftar Tindakan</h3>
            <?php if (empty($data_detail)): ?>
                <p style="font-size:13px;color:var(--text-muted);margin-top:6px;">
                    Belum ada tindakan servis yang dicatat.
                </p>
            <?php else: ?>
                <table>
                    <thead>
                    <tr>
                        <th style="width:120px;">Tanggal</th>
                        <th>Deskripsi</th>
                        <th style="width:140px;">Biaya</th>
                        <th style="width:160px;">Admin</th>
                        <th style="width:80px;" class="text-right">Aksi</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($data_detail as $d): ?>
                        <tr>
                            <td><?= htmlspecialchars($d['tanggal_update']); ?></td>
                            <td><?= nl2br(htmlspecialchars($d['deskripsi_tindakan'])); ?></td>
                            <td>Rp <?= number_format($d['biaya'], 0, ',', '.'); ?></td>
                            <td><?= htmlspecialchars($d['admin_name']); ?></td>
                            <td class="text-right">
                                <span class="icon-link icon-edit">
                                    <a href="index_detail_servis.php?servis_id=<?= $servis_id; ?>&edit=<?= $d['detail_id']; ?>"
                                       title="Edit">
                                        <i class="ri-pencil-line"></i>
                                    </a>
                                </span>
                                <span class="icon-link icon-delete">
                                    <a href="proses_detail_servis.php?aksi=hapus&detail_id=<?= $d['detail_id']; ?>&servis_id=<?= $servis_id; ?>"
                                       onclick="return confirm('Hapus detail ini?');"
                                       title="Hapus">
                                        <i class="ri-delete-bin-6-line"></i>
                                    </a>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </section>

</main>

</body>
</html>
