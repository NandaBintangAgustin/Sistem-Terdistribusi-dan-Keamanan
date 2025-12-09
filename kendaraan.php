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
    <title>Kelola Kendaraan - Bengkel AutoCare</title>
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
        .toolbar{display:flex;justify-content:space-between;align-items:center;gap:10px;margin-bottom:16px;}
        .search-input{flex:1;border-radius:999px;border:1px solid #e5e7eb;padding:10px 16px;font-size:14px;background:#f9fafb;}
        .btn-primary{border:none;border-radius:999px;padding:10px 18px;background:var(--primary);color:#fff;font-size:14px;font-weight:600;cursor:pointer;}
        .btn-primary span{margin-left:6px}
        table{width:100%;border-collapse:collapse;font-size:14px;}
        thead{background:#f9fafb}
        th,td{padding:10px 12px;text-align:left;border-bottom:1px solid #e5e7eb;}
        th{font-size:12px;text-transform:uppercase;color:var(--text-muted);letter-spacing:.04em}
        tbody tr:hover{background:#f3f4ff}
        .aksi{display:flex;gap:10px;justify-content:flex-end}
        .icon-btn{border:none;background:none;cursor:pointer;font-size:16px;padding:2px 4px;}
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
            <a href="kendaraan.php" class="nav-link active">Kendaraan</a>
            <a href="servis.php" class="nav-link">Servis</a>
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
        <h1>Kelola Kendaraan</h1>
        <p>Manajemen data kendaraan pelanggan</p>
    </section>

    <div style="height:18px"></div>

    <section class="card">
        <div class="toolbar">
            <input id="search-input" class="search-input" type="text" placeholder="Cari kendaraan (plat / pemilik / merk)..." />
            <button type="button" class="btn-primary" onclick="alert('Form tambah kendaraan bisa dibuat terpisah ya 😊')">
                +<span>Tambah Kendaraan</span>
            </button>
        </div>

        <table>
            <thead>
            <tr>
                <th>NO. PLAT</th>
                <th>JENIS</th>
                <th>MERK</th>
                <th>PEMILIK</th>
                <th style="text-align:right">AKSI</th>
            </tr>
            </thead>
            <tbody id="kendaraan-body">
            <tr><td colspan="5">Memuat data...</td></tr>
            </tbody>
        </table>
    </section>
</main>

<script>
const API_BASE = 'http://localhost/bengkelServisApp/api.php';
let semuaKendaraan = [];

async function loadKendaraan(){
    const body = document.getElementById('kendaraan-body');
    body.innerHTML = '<tr><td colspan="5">Memuat data...</td></tr>';
    try{
        const res = await fetch(`${API_BASE}/kendaraan`);
        const data = await res.json();
        if(!Array.isArray(data)){
            body.innerHTML = '<tr><td colspan="5">Gagal memuat data kendaraan.</td></tr>';
            console.error(data);return;
        }
        semuaKendaraan = data;
        renderTable(semuaKendaraan);
    }catch(e){
        console.error(e);
        body.innerHTML = '<tr><td colspan="5">Terjadi error saat mengambil data.</td></tr>';
    }
}

function renderTable(list){
    const body = document.getElementById('kendaraan-body');
    if(!list.length){
        body.innerHTML = '<tr><td colspan="5">Belum ada data kendaraan.</td></tr>';
        return;
    }
    body.innerHTML = '';
    list.forEach(row=>{
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td>${row.nomor_plat}</td>
            <td>${row.jenis}</td>
            <td>${row.merk}</td>
            <td>${row.pemilik}</td>
            <td style="text-align:right">
                <div class="aksi">
                    <button class="icon-btn icon-edit" onclick="alert('Edit kendaraan ${row.kendaraan_id}')">✏️</button>
                    <button class="icon-btn icon-delete" onclick="hapusKendaraan(${row.kendaraan_id})">🗑️</button>
                </div>
            </td>
        `;
        body.appendChild(tr);
    });
}

async function hapusKendaraan(id){
    if(!confirm('Yakin ingin menghapus kendaraan ini?')) return;
    try{
        const res = await fetch(`${API_BASE}/kendaraan/${id}`,{method:'DELETE'});
        const data = await res.json();
        if(data.status === 'success'){
            semuaKendaraan = semuaKendaraan.filter(k=>k.kendaraan_id != id);
            renderTable(semuaKendaraan);
        }else{
            alert('Gagal menghapus kendaraan.');
            console.error(data);
        }
    }catch(e){
        console.error(e);
        alert('Terjadi error saat menghapus.');
    }
}

document.getElementById('search-input').addEventListener('input',e=>{
    const q = e.target.value.toLowerCase();
    const filtered = semuaKendaraan.filter(k=>
        k.nomor_plat.toLowerCase().includes(q) ||
        k.merk.toLowerCase().includes(q) ||
        k.jenis.toLowerCase().includes(q) ||
        (k.pemilik ?? '').toLowerCase().includes(q)
    );
    renderTable(filtered);
});

document.addEventListener('DOMContentLoaded',loadKendaraan);
</script>
</body>
</html>
