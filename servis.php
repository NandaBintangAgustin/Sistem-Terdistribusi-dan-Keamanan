<?php
session_start();
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
    header('Location: login.php');
    exit;
}
$adminName = $_SESSION['name'] ?? 'Admin';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Servis - Bengkel AutoCare</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root{--primary:#2563eb;--bg:#f4f5fb;--card:#fff;--text-main:#111827;--text-muted:#6b7280;--radius-lg:18px;--shadow-soft:0 16px 40px rgba(15,23,42,0.08);--danger:#ef4444;}
        *{box-sizing:border-box}
        body{margin:0;font-family:'Poppins',system-ui,-apple-system,BlinkMacSystemFont,sans-serif;background:var(--bg);color:var(--text-main);}
        .navbar{background:var(--primary);color:#fff;padding:14px 40px;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:20;}
        .navbar-left{display:flex;align-items:center;gap:12px}
        .brand-icon{width:34px;height:34px;border-radius:999px;background:#1d4ed8;display:flex;align-items:center;justify-content:center;font-size:18px;}
        .brand-text{font-weight:700;font-size:18px}
        .nav-links{display:flex;gap:10px;margin-left:40px}
        .nav-link{padding:8px 16px;border-radius:999px;font-size:14px;text-decoration:none;color:#e5e7eb;}
        .nav-link.active{background:#1d4ed8;color:#fff;font-weight:600}
        .navbar-right{display:flex;align-items:center;gap:10px}
        .user-pill{background:rgba(15,23,42,0.18);padding:6px 14px;border-radius:999px;display:flex;align-items:center;gap:8px;font-size:14px;}
        .avatar{width:28px;height:28px;border-radius:999px;background:linear-gradient(135deg,#fde68a,#f97316);display:flex;align-items:center;justify-content:center;font-weight:600;font-size:14px;color:#111827;}
        .logout-link{text-decoration:none;color:#e5e7eb;font-size:13px;opacity:.8}
        .logout-link:hover{opacity:1;text-decoration:underline}
        .page{max-width:1180px;margin:26px auto 40px;padding:0 20px}
        .page-header h1{font-size:28px;margin:0}
        .page-header p{margin:4px 0 0;color:var(--text-muted);font-size:14px}
        .card{background:var(--card);border-radius:var(--radius-lg);box-shadow:var(--shadow-soft);padding:18px 20px;}
        .toolbar{display:flex;justify-content:space-between;align-items:center;gap:10px;margin-bottom:16px;flex-wrap:wrap}
        .search-input{flex:1;min-width:200px;border-radius:999px;border:1px solid #e5e7eb;padding:10px 16px;font-size:14px;background:#f9fafb;}
        .select-filter{border-radius:999px;border:1px solid #e5e7eb;padding:10px 16px;font-size:14px;background:#f9fafb;}
        .btn-primary{border:none;border-radius:999px;padding:10px 18px;background:var(--primary);color:#fff;font-size:14px;font-weight:600;cursor:pointer;}
        .btn-primary span{margin-left:6px}
        table{width:100%;border-collapse:collapse;font-size:14px;}
        thead{background:#f9fafb}
        th,td{padding:10px 12px;text-align:left;border-bottom:1px solid #e5e7eb;}
        th{font-size:12px;text-transform:uppercase;color:var(--text-muted);letter-spacing:.04em}
        tbody tr:hover{background:#f3f4ff}
        .badge{font-size:12px;padding:4px 10px;border-radius:999px;font-weight:500;display:inline-block;}
        .badge-selesai{background:#dcfce7;color:#166534;}
        .badge-proses{background:#dbeafe;color:#1d4ed8;}
        .badge-menunggu{background:#fef9c3;color:#854d0e;}
        .aksi{display:flex;gap:10px;justify-content:flex-end}
        .icon-btn{border:none;background:none;cursor:pointer;font-size:16px;padding:2px 4px;}
        .icon-view{color:#16a34a}
        .icon-edit{color:#2563eb}
        .icon-delete{color:var(--danger)}
    </style>
</head>
<body>
<header class="navbar">
    <div class="navbar-left">
        <div class="brand-icon">🔧</div>
        <div><div class="brand-text">Bengkel AutoCare</div></div>
        <nav class="nav-links">
            <a href="home_admin.php" class="nav-link">Dashboard</a>
            <a href="pelanggan.php" class="nav-link">Pelanggan</a>
            <a href="kendaraan.php" class="nav-link">Kendaraan</a>
            <a href="servis.php" class="nav-link active">Servis</a>
        </nav>
    </div>
    <div class="navbar-right">
        <div class="user-pill">
            <div class="avatar"><?= strtoupper(substr($adminName,0,1)) ?></div>
            <span><?= htmlspecialchars($adminName) ?></span>
        </div>
        <a class="logout-link" href="logout.php">Logout</a>
    </div>
</header>

<main class="page">
    <section class="page-header">
        <h1>Kelola Servis</h1>
        <p>Manajemen data servis kendaraan</p>
    </section>

    <div style="height:18px"></div>

    <section class="card">
        <div class="toolbar">
            <input id="search-input" class="search-input" type="text" placeholder="Cari servis (pelanggan / plat / keluhan)..." />
            <select id="status-filter" class="select-filter">
                <option value="">Semua Status</option>
                <option value="menunggu">Menunggu</option>
                <option value="proses">Dalam Proses</option>
                <option value="selesai">Selesai</option>
            </select>
            <button type="button" class="btn-primary" onclick="alert('Form tambah servis bisa dibuat terpisah ya 😊')">
                +<span>Tambah Servis</span>
            </button>
        </div>

        <table>
            <thead>
            <tr>
                <th>ID</th>
                <th>PELANGGAN & KENDARAAN</th>
                <th>TANGGAL</th>
                <th>STATUS</th>
                <th style="text-align:right">AKSI</th>
            </tr>
            </thead>
            <tbody id="servis-body">
            <tr><td colspan="5">Memuat data...</td></tr>
            </tbody>
        </table>
    </section>
</main>

<script>
const API_BASE = 'http://localhost/bengkelServisApp/api.php';
let semuaServis = [];

async function loadServis(){
    const body = document.getElementById('servis-body');
    body.innerHTML = '<tr><td colspan="5">Memuat data...</td></tr>';
    try{
        const res = await fetch(`${API_BASE}/servis`);
        const data = await res.json();
        if(!Array.isArray(data)){
            body.innerHTML = '<tr><td colspan="5">Gagal memuat data servis.</td></tr>';
            console.error(data);return;
        }
        semuaServis = data;
        renderTable();
    }catch(e){
        console.error(e);
        body.innerHTML = '<tr><td colspan="5">Terjadi error saat mengambil data.</td></tr>';
    }
}

function getBadge(status){
    if(status === 'selesai') return '<span class="badge badge-selesai">Selesai</span>';
    if(status === 'proses') return '<span class="badge badge-proses">Dalam Proses</span>';
    return '<span class="badge badge-menunggu">Menunggu</span>';
}

function renderTable(){
    const body = document.getElementById('servis-body');
    const q = document.getElementById('search-input').value.toLowerCase();
    const statusFilter = document.getElementById('status-filter').value;

    let list = semuaServis.slice();

    if(statusFilter){
        list = list.filter(s=>s.status === statusFilter);
    }

    if(q){
        list = list.filter(s =>
            (s.name ?? '').toLowerCase().includes(q) ||
            (s.nomor_plat ?? '').toLowerCase().includes(q) ||
            (s.keluhan ?? '').toLowerCase().includes(q)
        );
    }

    if(!list.length){
        body.innerHTML = '<tr><td colspan="5">Tidak ada data sesuai filter.</td></tr>';
        return;
    }

    body.innerHTML = '';
    list.forEach(row=>{
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td>SRV${String(row.servis_id).padStart(3,'0')}</td>
            <td>
                <div style="font-weight:600">${row.name ?? '-'}</div>
                <div style="font-size:12px;color:#6b7280">${row.nomor_plat ?? ''} • ${row.merk ?? ''}</div>
                <div style="font-size:12px;color:#9ca3af;margin-top:2px">${row.keluhan ?? ''}</div>
            </td>
            <td>${row.tanggal_ajuan}</td>
            <td>${getBadge(row.status)}</td>
            <td style="text-align:right">
                <div class="aksi">
                    <button class="icon-btn icon-view" title="Detail" onclick="alert('Detail servis ${row.servis_id} bisa diarahkan ke detail_servis.php?id=${row.servis_id}')">👁️</button>
                    <button class="icon-btn icon-edit" title="Edit" onclick="alert('Edit servis ${row.servis_id}')">✏️</button>
                    <button class="icon-btn icon-delete" title="Hapus" onclick="hapusServis(${row.servis_id})">🗑️</button>
                </div>
            </td>
        `;
        body.appendChild(tr);
    });
}

async function hapusServis(id){
    if(!confirm('Yakin ingin menghapus servis ini?')) return;
    try{
        const res = await fetch(`${API_BASE}/servis/${id}`,{method:'DELETE'});
        const data = await res.json();
        if(data.status === 'success'){
            semuaServis = semuaServis.filter(s=>s.servis_id != id);
            renderTable();
        }else{
            alert('Gagal menghapus servis.');
            console.error(data);
        }
    }catch(e){
        console.error(e);
        alert('Terjadi error saat menghapus.');
    }
}

document.getElementById('search-input').addEventListener('input',renderTable);
document.getElementById('status-filter').addEventListener('change',renderTable);
document.addEventListener('DOMContentLoaded',loadServis);
</script>
</body>
</html>
