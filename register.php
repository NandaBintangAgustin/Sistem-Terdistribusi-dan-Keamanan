<?php
require_once 'config_client.php';

// kalau sudah login, redirect
if (isset($_SESSION['role'])) {
	header('Location: ' . ($_SESSION['role'] === 'admin' ? 'home_admin.php' : 'home_pelanggan.php'));
	exit;
}

$error = $_SESSION['register_error'] ?? null;
$success = $_SESSION['register_success'] ?? null;
unset($_SESSION['register_error'], $_SESSION['register_success']);
?>
<!doctype html>
<html lang="en">
	<head>
		<meta charset="utf-8" />
		<meta name="viewport" content="width=device-width,initial-scale=1.0" />
		<title>Bengkel AutoCare - Daftar</title>
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.5.0/remixicon.min.css" />
		<style>
			:root{--primary:#2563eb;--primary-dark:#1d4ed8;--card-radius:18px;--shadow-soft:0 20px 55px rgba(15,23,42,0.16)}
			html,body{height:100%;margin:0;font-family:system-ui,-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif;background:#e5f0ff;color:#0f172a}
			.min-h-screen{min-height:100vh}
			.flex{display:flex}
			.items-center{align-items:center}
			.justify-center{justify-content:center}
			.p-4{padding:1rem}
			.max-w-md{max-width:560px;width:100%}
			.text-center{text-align:center}
			.auth-card{background:#fff;border-radius:22px;box-shadow:var(--shadow-soft);padding:2rem;border:1px solid rgba(148,163,184,0.22)}
			label{display:block;font-size:.85rem;font-weight:600;color:#374151;margin-bottom:.35rem}
			input,select{width:100%;border-radius:10px;border:1px solid #d1d5db;padding:.7rem .85rem;font-size:.95rem;background:#f9fafb}
			button[type=submit]{width:100%;border:none;border-radius:999px;background:linear-gradient(135deg,var(--primary),var(--primary-dark));color:#fff;padding:.85rem 1rem;font-weight:600;cursor:pointer}
			.mt-6{margin-top:1.5rem}.mb-8{margin-bottom:2rem}
			.note-card{background:#eff6ff;border:1px solid #bfdbfe;border-radius:12px;padding:12px;margin-top:12px;color:#1e40af}
		</style>
	</head>
	<body>
		<div class="min-h-screen flex items-center justify-center p-4">
			<div class="max-w-md">
				<div class="text-center mb-8">
					<div style="display:flex;justify-content:center;align-items:center;margin-bottom:16px">
						<div style="width:64px;height:64px;border-radius:999px;background:linear-gradient(135deg,var(--primary),var(--primary-dark));display:flex;align-items:center;justify-content:center;color:#fff;box-shadow:0 18px 42px rgba(37,99,235,0.6)"><i class="ri-tools-line" style="font-size:1.6rem"></i></div>
					</div>
					<h1 style="font-size:1.75rem;margin:0;font-weight:800">Bengkel AutoCare</h1>
					<p style="color:#6b7280;margin-top:6px">Buat akun baru</p>
				</div>

				<div class="auth-card">
					<?php if ($error): ?>
						<p style="color:red; margin-bottom:10px"><?= htmlspecialchars($error) ?></p>
					<?php endif; ?>

					<?php if ($success): ?>
						<p style="color:green; margin-bottom:10px"><?= htmlspecialchars($success) ?></p>
					<?php endif; ?>

					<form id="registerForm" class="" method="POST" action="proses_register.php">
						<div style="margin-bottom:12px">
							<label for="nama">Nama Lengkap</label>
							<input id="nama" name="name" type="text" required placeholder="Masukkan nama lengkap" autofocus />
						</div>

						<div style="margin-bottom:12px">
							<label for="email">Email</label>
							<input id="email" name="email" type="email" required placeholder="Masukkan email" />
						</div>

						<!-- removed phone/address so form matches the `users` table (name,email,password,role) -->

						<div style="margin-bottom:12px">
							<label for="role">Daftar Sebagai</label>
							<select id="role" name="role">
								<option value="pelanggan" selected>Pelanggan</option>
								<option value="admin">Admin</option>
							</select>
							<small style="display:block;margin-top:6px;color:#6b7280">Pilih <strong>Admin</strong> hanya untuk akun admin (gunakan hati-hati pada lingkungan produksi).</small>
						</div>

						<div style="margin-bottom:12px">
							<label for="password">Password</label>
							<input id="password" name="password" type="password" minlength="6" required placeholder="Minimal 6 karakter" />
						</div>

						<div style="margin-bottom:12px">
							<label for="confirmPassword">Konfirmasi Password</label>
							<input id="confirmPassword" name="password_confirm" type="password" required placeholder="Ulangi password" />
						</div>

						<button type="submit">Daftar Sekarang</button>
					</form>

					<script>
						(function(){
							const form = document.getElementById('registerForm');
							form.addEventListener('submit', function(e){
								const pass = form.querySelector('input[name="password"]').value;
								const confirm = form.querySelector('input[name="password_confirm"]').value;
								if (pass !== confirm) {
									e.preventDefault();
									alert('Password dan konfirmasi tidak cocok');
									return false;
								}
							});
						})();
					</script>

					<div class="mt-6 text-center">
						<p style="color:#6b7280">Sudah punya akun? <a href="login.php" style="color:var(--primary)">Masuk di sini</a></p>
					</div>

					<div style="margin-top:18px;padding-top:14px;border-top:1px solid #e5e7eb">
						<a href="/" style="display:inline-flex;align-items:center;gap:0.4rem;color:#6b7280;text-decoration:none"><i class="ri-arrow-left-line"></i>Kembali ke Beranda</a>
					</div>
				</div>

				<div class="note-card">
					<div style="display:flex;gap:8px;align-items:flex-start"><i class="ri-information-line" style="font-size:1.1rem;margin-top:3px"></i><div style="font-size:.95rem"><strong>Catatan:</strong> Setelah mendaftar, akun Anda akan langsung aktif dan bisa digunakan untuk mengakses sistem bengkel.</div></div>
				</div>
			</div>
		</div>
	</body>
</html>
