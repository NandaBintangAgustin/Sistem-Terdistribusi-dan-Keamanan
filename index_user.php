<?php
// index_user.php
session_start();
require_once 'Client_user.php';

// optional: pastikan hanya admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

$client = new ClientUser("http://172.20.10.2/bengkelServisApp/api.php");

// ambil semua user via REST
$data_user = $client->getAll();
if (!is_array($data_user)) {
    $data_user = [];
}
if (isset($data_user['error'])) {
    // kalau API error, anggap kosong tapi nanti bisa kamu tampilkan pesan
    $data_user = [];
}

$adminName = $_SESSION['name'] ?? 'Admin';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Pelanggan - Bengkel AutoCare</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Remix Icon (untuk icon edit / hapus) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.5.0/remixicon.min.css"/>

    <style>
        :root {
            --primary: #2563eb;
            --primary-soft: #e0ecff;
            --bg: #f4f5fb;
            --card: #ffffff;
            --text-main: #111827;
            --text-muted: #6b7280;
            --danger: #ef4444;
            --radius-lg: 18px;
            --shadow-soft: 0 18px 40px rgba(15, 23, 42, 0.12);
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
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

        /* PAGE WRAPPER */
        .page {
            max-width: 1180px;
            margin: 26px auto 40px;
            padding: 0 20px;
        }

        .page-header {
            margin-bottom: 16px;
        }

        .page-header h1 {
            font-size: 28px;
            margin: 0 0 6px;
        }

        .page-header small {
            color: var(--text-muted);
        }

        /* CARD TABLE */
        .card {
            background: var(--card);
            border-radius: 22px;
            box-shadow: var(--shadow-soft);
            padding: 20px 22px;
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 16px;
        }

        .search-input {
            width: 360px;
            max-width: 100%;
            border-radius: 999px;
            border: 1px solid #e5e7eb;
            padding: 10px 14px;
            font-size: 14px;
            background: #f9fafb;
        }

        .btn-primary {
            border: none;
            border-radius: 999px;
            background: linear-gradient(135deg, var(--primary), #1d4ed8);
            color: #fff;
            padding: 10px 18px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            box-shadow: 0 14px 30px rgba(37, 99, 235, 0.55);
        }
        .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 18px 40px rgba(15, 23, 42, 0.38);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }
        thead {
            background: #f3f4ff;
        }
        th, td {
            padding: 12px 10px;
            text-align: left;
        }
        th {
            font-weight: 600;
            color: var(--text-muted);
            font-size: 13px;
            border-bottom: 1px solid #e5e7eb;
        }
        tbody tr:nth-child(even) {
            background: #f9fafb;
        }

        .action-btn {
            border: none;
            background: transparent;
            cursor: pointer;
            padding: 4px;
            font-size: 18px;
        }
        .action-btn.edit {
            color: #f97316;
        }
        .action-btn.delete {
            color: var(--danger);
        }

        /* MODAL OVERLAY */
        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.28);
            display: none; /* default hidden */
            align-items: center;
            justify-content: center;
            z-index: 50;
        }

        .modal-overlay.show {
            display: flex;
        }

        .modal-card {
            background: #ffffff;
            border-radius: 24px;
            box-shadow: 0 26px 70px rgba(15,23,42,.45);
            padding: 22px 24px 24px;
            width: 520px;
            max-width: 90%;
        }

        .modal-card h2 {
            margin: 0 0 4px;
            font-size: 20px;
        }

        .modal-subtitle {
            font-size: 13px;
            color: var(--text-muted);
            margin-bottom: 16px;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #374151;
            margin-bottom: 4px;
        }

        .form-input, .form-select {
            width: 100%;
            border-radius: 12px;
            border: 1px solid #d1d5db;
            padding: 9px 11px;
            font-size: 14px;
            background: #f9fafb;
            margin-bottom: 12px;
        }

        .form-input:focus, .form-select:focus {
            outline: none;
            border-color: var(--primary);
            background: #ffffff;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.25);
        }

        .modal-footer {
            margin-top: 10px;
            display: flex;
            gap: 10px;
        }

        .btn-secondary {
            border-radius: 999px;
            border: none;
            background: #e5e7eb;
            color: #111827;
            padding: 9px 16px;
            font-size: 14px;
            cursor: pointer;
        }

        @media (max-width: 768px) {
            .navbar {
                padding: 10px 14px;
                flex-wrap: wrap;
                gap: 8px;
            }
            .nav-links {
                margin-left: 0;
                flex-wrap: wrap;
            }
            .search-input {
                width: 100%;
            }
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
            <a href="index_user.php" class="nav-link active">Pelanggan</a>
            <a href="index_kendaraan.php" class="nav-link">Kendaraan</a>
            <a href="index_servis.php" class="nav-link">Servis</a>
        </nav>
    </div>
    <div class="navbar-right">
        <div class="user-pill">
            <div class="avatar"><?php echo strtoupper(substr($adminName, 0, 1)); ?></div>
            <span><?php echo htmlspecialchars($adminName); ?></span>
        </div>
        <a class="logout-link" href="logout.php">Logout</a>
    </div>
</header>

<main class="page">
    <section class="page-header">
        <h1>Kelola Pelanggan</h1>
        <small>Manajemen akun pengguna bengkel.</small>
    </section>

    <section class="card">
        <div class="card-header">
            <input type="text" class="search-input" id="searchInput" placeholder="Cari pelanggan (nama / email)…">
            <button id="btnAdd" class="btn-primary" type="button">
                + Tambah Pelanggan
            </button>
        </div>

        <div class="table-wrapper">
            <table id="tableUser">
                <thead>
                <tr>
                    <th style="width:40%">Nama</th>
                    <th style="width:30%">Email</th>
                    <th style="width:15%">Role</th>
                    <th style="width:15%">Aksi</th>
                </tr>
                </thead>
                <tbody>
                <?php if (!empty($data_user) && isset($data_user[0])): ?>
                    <?php foreach ($data_user as $row): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['name'] ?? ''); ?></td>
                            <td><?php echo htmlspecialchars($row['email'] ?? ''); ?></td>
                            <td><?php echo htmlspecialchars($row['role'] ?? ''); ?></td>
                            <td>
                                <button
                                    class="action-btn edit btn-edit"
                                    type="button"
                                    title="Edit"
                                    data-id="<?php echo $row['user_id']; ?>"
                                    data-name="<?php echo htmlspecialchars($row['name']); ?>"
                                    data-email="<?php echo htmlspecialchars($row['email']); ?>"
                                    data-role="<?php echo htmlspecialchars($row['role']); ?>"
                                >
                                    <i class="ri-pencil-line"></i>
                                </button>

                                <a
                                    href="proses_user.php?aksi=hapus&user_id=<?php echo $row['user_id']; ?>"
                                    onclick="return confirm('Hapus user ini?');"
                                    class="action-btn delete"
                                    title="Hapus"
                                >
                                    <i class="ri-delete-bin-line"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="4" style="text-align:center;color:var(--text-muted);padding:16px;">Belum ada data pengguna.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>

<!-- MODAL TAMBAH / EDIT -->
<div class="modal-overlay" id="modalUser">
    <div class="modal-card">
        <h2 id="modalTitle">Tambah Pelanggan</h2>
        <div class="modal-subtitle" id="modalSubtitle">
            Tambahkan akun pelanggan baru ke sistem.
        </div>

        <form id="formUser" method="post" action="proses_user.php">
            <input type="hidden" name="aksi" id="fieldAksi" value="tambah">
            <input type="hidden" name="user_id" id="fieldUserId">

            <div>
                <label for="fieldName">Nama Lengkap</label>
                <input type="text" id="fieldName" name="name" class="form-input" placeholder="Nama pelanggan" required>
            </div>

            <div>
                <label for="fieldEmail">Email</label>
                <input type="email" id="fieldEmail" name="email" class="form-input" placeholder="email@contoh.com" required>
            </div>

            <div id="passwordGroup">
                <label for="fieldPassword">Password</label>
                <input type="password" id="fieldPassword" name="password" class="form-input" placeholder="Minimal 6 karakter">
            </div>

            <div>
                <label for="fieldRole">Role</label>
                <select id="fieldRole" name="role" class="form-select">
                    <option value="pelanggan">Pelanggan</option>
                    <option value="admin">Admin</option>
                </select>
            </div>

            <div class="modal-footer">
                <button type="submit" class="btn-primary" id="btnSubmitModal">Simpan</button>
                <button type="button" class="btn-secondary" id="btnCancelModal">Batal</button>
            </div>
        </form>
    </div>
</div>

<script>
    // ---------- Modal helpers ----------
    const modal      = document.getElementById('modalUser');
    const btnAdd     = document.getElementById('btnAdd');
    const btnCancel  = document.getElementById('btnCancelModal');
    const formUser   = document.getElementById('formUser');

    const fieldAksi   = document.getElementById('fieldAksi');
    const fieldUserId = document.getElementById('fieldUserId');
    const fieldName   = document.getElementById('fieldName');
    const fieldEmail  = document.getElementById('fieldEmail');
    const fieldPass   = document.getElementById('fieldPassword');
    const fieldRole   = document.getElementById('fieldRole');
    const pwdGroup    = document.getElementById('passwordGroup');

    const modalTitle    = document.getElementById('modalTitle');
    const modalSubtitle = document.getElementById('modalSubtitle');
    const btnSubmitModal = document.getElementById('btnSubmitModal');

    function openModal() {
        modal.classList.add('show');
    }

    function closeModal() {
        modal.classList.remove('show');
    }

    function openAddModal() {
        fieldAksi.value = 'tambah';
        fieldUserId.value = '';

        modalTitle.textContent = 'Tambah Pelanggan';
        modalSubtitle.textContent = 'Tambahkan akun pelanggan baru ke sistem.';
        btnSubmitModal.textContent = 'Simpan';

        fieldName.value = '';
        fieldEmail.value = '';
        fieldRole.value = 'pelanggan';

        // password wajib diisi saat tambah
        pwdGroup.style.display = 'block';
        fieldPass.value = '';
        fieldPass.required = true;

        openModal();
    }

    function openEditModalFromButton(btn) {
        const id    = btn.getAttribute('data-id');
        const name  = btn.getAttribute('data-name');
        const email = btn.getAttribute('data-email');
        const role  = btn.getAttribute('data-role') || 'pelanggan';

        fieldAksi.value   = 'update';
        fieldUserId.value = id;

        modalTitle.textContent = 'Edit Pelanggan';
        modalSubtitle.textContent = 'Perbarui data akun pelanggan.';
        btnSubmitModal.textContent = 'Simpan Perubahan';

        fieldName.value  = name;
        fieldEmail.value = email;
        fieldRole.value  = role;

        // saat edit, password tidak ditampilkan / tidak diubah
        pwdGroup.style.display = 'none';
        fieldPass.required = false;
        fieldPass.value = '';

        openModal();
    }

    // Event bindings
    btnAdd.addEventListener('click', openAddModal);
    btnCancel.addEventListener('click', closeModal);

    // klik overlay di luar card = tutup
    modal.addEventListener('click', function (e) {
        if (e.target === modal) {
            closeModal();
        }
    });

    // Tombol edit di tabel
    document.querySelectorAll('.btn-edit').forEach(function (btn) {
        btn.addEventListener('click', function () {
            openEditModalFromButton(this);
        });
    });

    // Filter pencarian sederhana (front-end)
    const searchInput = document.getElementById('searchInput');
    const table = document.getElementById('tableUser').querySelector('tbody');

    searchInput.addEventListener('input', function () {
        const q = this.value.toLowerCase();
        Array.from(table.rows).forEach(function (row) {
            const nama  = row.cells[0]?.textContent.toLowerCase() || '';
            const email = row.cells[1]?.textContent.toLowerCase() || '';
            row.style.display = (nama.includes(q) || email.includes(q)) ? '' : 'none';
        });
    });
</script>
</body>
</html>
