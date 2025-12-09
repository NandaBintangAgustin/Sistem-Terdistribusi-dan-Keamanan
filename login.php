<?php
// login.php
require_once 'config_client.php';

// kalau sudah login, redirect langsung
if (isset($_SESSION['role'])) {
    if ($_SESSION['role'] === 'admin') {
        header("Location: home_admin.php");
        exit;
    } elseif ($_SESSION['role'] === 'pelanggan') {
        header("Location: home_pelanggan.php");
        exit;
    }
}

// ambil error dari proses_login.php (jika ada)
$error = $_SESSION['login_error'] ?? null;
unset($_SESSION['login_error']);
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <title>Bengkel AutoCare - Masuk</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <!-- FONT -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Pacifico&display=swap"
      rel="stylesheet"
    />
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.5.0/remixicon.min.css"
    />

    <!-- ================== CUSTOM CSS KEREN ================== -->
    <style>
      *,
      *::before,
      *::after {
        box-sizing: border-box;
      }

      html,
      body {
        margin: 0;
        padding: 0;
      }

      body {
        font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI",
          sans-serif;
        background-color: #e5f0ff;
        color: #0f172a;
      }

      :root {
        --primary: #2563eb;
        --primary-dark: #1d4ed8;
        --text-main: #0f172a;
        --text-muted: #6b7280;
        --card-radius: 18px;
        --shadow-soft: 0 20px 55px rgba(15, 23, 42, 0.16);
      }

      .min-h-screen {
        min-height: 100vh;
      }

      .flex {
        display: flex;
      }
      .items-center {
        align-items: center;
      }
      .justify-center {
        justify-content: center;
      }

      .p-4 {
        padding: 1rem;
      }

      .max-w-md {
        max-width: 480px;
      }
      .w-full {
        width: 100%;
      }

      .text-center {
        text-align: center;
      }

      .mb-2 {
        margin-bottom: 0.5rem;
      }
      .mb-4 {
        margin-bottom: 1rem;
      }
      .mb-6 {
        margin-bottom: 1.5rem;
      }
      .mb-8 {
        margin-bottom: 2rem;
      }
      .mt-6 {
        margin-top: 1.5rem;
      }
      .mt-8 {
        margin-top: 2rem;
      }

      .bg-white {
        background-color: #ffffff;
      }

      .rounded-lg {
        border-radius: var(--card-radius);
      }

      .shadow-md {
        box-shadow: var(--shadow-soft);
      }

      .p-6 {
        padding: 1.5rem;
      }
      .p-8 {
        padding: 2rem;
      }

      .text-3xl {
        font-size: 2rem;
      }

      .font-bold {
        font-weight: 700;
      }

      .text-gray-900 {
        color: var(--text-main);
      }

      .text-gray-600 {
        color: var(--text-muted);
      }

      .bg-gradient-to-br.from-blue-50.to-blue-100 {
        background: radial-gradient(
            circle at top left,
            #dbeafe 0,
            transparent 55%
          ),
          radial-gradient(circle at bottom right, #bfdbfe 0, transparent 55%),
          #e5f0ff;
      }

      .auth-wrapper {
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 100vh;
        padding: 1.5rem;
      }

      .logo-circle {
        width: 70px;
        height: 70px;
        border-radius: 999px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        color: #ffffff;
        box-shadow: 0 18px 40px rgba(37, 99, 235, 0.5);
      }

      .logo-circle i {
        font-size: 1.8rem;
      }

      .brand-title {
        font-weight: 800;
        letter-spacing: -0.03em;
      }

      .brand-title span {
        font-family: "Pacifico", cursive;
        font-weight: 400;
        font-size: 1.1rem;
        color: var(--primary);
        margin-left: 4px;
      }

      .auth-card {
        background: #ffffff;
        border-radius: 22px;
        box-shadow: var(--shadow-soft);
        padding: 2.4rem 2.2rem;
        border: 1px solid rgba(148, 163, 184, 0.2);
      }

      label {
        display: block;
        font-size: 0.85rem;
        font-weight: 600;
        color: #374151;
        margin-bottom: 0.35rem;
      }

      input[type="email"],
      input[type="password"] {
        width: 100%;
        border-radius: 10px;
        border: 1px solid #d1d5db;
        padding: 0.7rem 0.85rem;
        font-size: 0.95rem;
        color: #111827;
        transition: border 0.15s ease, box-shadow 0.15s ease,
          transform 0.1s ease, background-color 0.15s ease;
        background-color: #f9fafb;
      }

      input::placeholder {
        color: #9ca3af;
      }

      input:focus {
        outline: none;
        border-color: var(--primary);
        background-color: #ffffff;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.25);
        transform: translateY(-1px);
      }

      button[type="submit"] {
        width: 100%;
        border: none;
        border-radius: 999px;
        background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        color: #ffffff;
        padding: 0.8rem 1rem;
        font-size: 0.95rem;
        font-weight: 600;
        letter-spacing: 0.01em;
        box-shadow: 0 20px 45px rgba(37, 99, 235, 0.55);
        transition: transform 0.15s ease, box-shadow 0.15s ease,
          background 0.15s ease;
        cursor: pointer;
      }

      button[type="submit"]:hover {
        transform: translateY(-2px);
        box-shadow: 0 26px 60px rgba(15, 23, 42, 0.4);
        background: linear-gradient(135deg, #1d4ed8, #1e40af);
      }

      button[type="submit"]:active {
        transform: translateY(0);
        box-shadow: 0 14px 40px rgba(15, 23, 42, 0.35);
      }

      a {
        color: var(--primary);
        text-decoration: none;
        font-weight: 500;
      }

      a:hover {
        color: var(--primary-dark);
        text-decoration: underline;
      }

      .auth-footer-divider {
        margin-top: 1.75rem;
        padding-top: 1.25rem;
        border-top: 1px solid #e5e7eb;
      }

      .back-home {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        color: #6b7280;
        font-size: 0.9rem;
        font-weight: 500;
      }

      .back-home i {
        font-size: 1rem;
      }

      .back-home:hover {
        color: #111827;
      }

      .demo-card {
        background: #ffffff;
        border-radius: 18px;
        box-shadow: 0 16px 40px rgba(15, 23, 42, 0.12);
        padding: 1.75rem 1.5rem;
        border: 1px solid rgba(148, 163, 184, 0.18);
      }

      .demo-pill {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0.85rem 0.9rem;
        border-radius: 12px;
        border: 1px solid #e5e7eb;
        background-color: #f9fafb;
        cursor: pointer;
        transition: 0.18s ease;
        width: 100%;
      }

      .demo-pill:hover {
        background-color: #eff6ff;
        border-color: rgba(37, 99, 235, 0.6);
        transform: translateY(-2px);
        box-shadow: 0 10px 30px rgba(37, 99, 235, 0.25);
      }

      .role-name {
        font-weight: 600;
        color: #111827;
        margin-bottom: 0.15rem;
      }

      .role-email {
        font-size: 0.85rem;
        color: #6b7280;
      }

      .demo-pill i {
        color: #9ca3af;
        transition: transform 0.18s ease, color 0.18s ease;
      }

      .demo-pill:hover i {
        transform: translateX(3px);
        color: var(--primary);
      }

      .error-box {
        background:#fee2e2;
        border:1px solid #fecaca;
        color:#b91c1c;
        padding:.6rem .8rem;
        border-radius:10px;
        font-size:.85rem;
        margin-bottom:.8rem;
      }

      @media (max-width: 480px) {
        .auth-card {
          padding: 1.8rem 1.5rem;
        }
        .demo-card {
          padding: 1.5rem 1.25rem;
        }
      }
    </style>
  </head>

  <body>
    <div
      class="min-h-screen bg-gradient-to-br from-blue-50 to-blue-100"
    >
      <div class="auth-wrapper">
        <div class="max-w-md w-full">
          <!-- header kecil di atas form -->
          <div class="text-center mb-8">
            <div class="flex justify-center items-center mb-4">
              <div class="logo-circle">
                <i class="ri-tools-line"></i>
              </div>
            </div>
            <h1 class="text-3xl font-bold text-gray-900 mb-2 brand-title">
              Bengkel AutoCare
            </h1>
            <p class="text-gray-600">Masuk ke akun Anda</p>
          </div>

          <!-- CARD LOGIN -->
          <div class="bg-white rounded-lg shadow-md p-8 auth-card">
            <?php if ($error): ?>
              <div class="error-box">
                <?= htmlspecialchars($error); ?>
              </div>
            <?php endif; ?>

            <form
              id="loginForm"
              class="space-y-6"
              method="POST"
              action="proses_login.php"
            >
              <div>
                <label
                  for="email"
                  class="block text-sm font-medium text-gray-700 mb-2"
                  >Email</label
                >
                <input
                  id="email"
                  name="email"
                  type="email"
                  required
                  placeholder="Masukkan email Anda"
                />
              </div>

              <div>
                <label
                  for="password"
                  class="block text-sm font-medium text-gray-700 mb-2"
                  >Password</label
                >
                <input
                  id="password"
                  name="password"
                  type="password"
                  required
                  placeholder="Masukkan password Anda"
                />
              </div>

              <button
                type="submit"
              >
                Masuk
              </button>
            </form>

            <div class="mt-6 text-center">
              <p class="text-gray-600">
                Belum punya akun?
                <a href="register.php" class="text-blue-600 hover:text-blue-700 font-medium">
                  Daftar sekarang
                </a>
              </p>
            </div>

            <div class="mt-6 auth-footer-divider">
              <a
                href="/"
                class="back-home"
              >
                <i class="ri-arrow-left-line"></i>
                <span>Kembali ke Beranda</span>
              </a>
            </div>
          </div>

          <!-- CARD AKUN DEMO -->
          <div class="mt-8 bg-white rounded-lg shadow-md p-6 demo-card">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">
              Akun Demo
            </h3>
            <p class="text-sm text-gray-600 mb-4">
              Klik salah satu untuk mengisi email otomatis:
            </p>

            <div class="space-y-2">
              <button type="button" class="demo-pill">
                <div>
                  <div class="role-name">Admin</div>
                  <div class="role-email">admin@bengkel.com</div>
                </div>
                <i class="ri-arrow-right-line"></i>
              </button>

              <button type="button" class="demo-pill">
                <div>
                  <div class="role-name">Teknisi</div>
                  <div class="role-email">agus.setiawan@bengkel.com</div>
                </div>
                <i class="ri-arrow-right-line"></i>
              </button>

              <button type="button" class="demo-pill">
                <div>
                  <div class="role-name">Pelanggan</div>
                  <div class="role-email">ahmad.susanto@email.com</div>
                </div>
                <i class="ri-arrow-right-line"></i>
              </button>
            </div>
          </div>
        </div>
      </div>

      <script>
        (function () {
          const demoButtons = document.querySelectorAll('.demo-pill');
          const emailInput = document.querySelector('#email');
          const passInput = document.querySelector('#password');

          demoButtons.forEach(btn => {
            btn.addEventListener('click', () => {
              const email = btn.querySelector('.role-email')?.textContent?.trim();
              if (email) emailInput.value = email;

              // sesuaikan dengan password nyata di database kalau mau beneran login
              passInput.value = 'secret123';
              passInput.focus();
            });
          });
        })();
      </script>
    </div>
  </body>
</html>
