<?php
// Aktifkan error reporting (opsional, untuk debugging)
// error_reporting(E_ALL);
// ini_set('display_errors', 1);

// Definisikan BASE_PATH agar session_init.php tidak blokir akses
define('BASE_PATH', true);

// Mulai session dengan konfigurasi aman
require_once 'modul/session_init.php';
require_once 'modul/csrf.php';

// Cek apakah user sudah login
if (isset($_SESSION['user_id'])) {
    header("Location: halaman/dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - ARISHA</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome untuk ikon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body {
            background: linear-gradient(135deg, #4a90e2, #50c878);
            font-family: 'Segoe UI', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            margin: 0;
        }
        .card {
            border-radius: 12px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.15);
            border: none;
        }
        .card-header {
            background: #1a73e8;
            color: white;
            text-align: center;
            padding: 1.5rem;
            border-radius: 12px 12px 0 0 !important;
        }
        .form-control:focus {
            border-color: #1a73e8;
            box-shadow: 0 0 0 0.2rem rgba(26, 115, 232, 0.25);
        }
        .btn-primary {
            background: #1a73e8;
            border: none;
            padding: 10px 0;
            font-weight: bold;
            border-radius: 8px;
        }
        .btn-primary:hover {
            background: #1557b0;
        }
        .logo {
            font-size: 2rem;
            margin-bottom: 0.5rem;
        }
        /* Responsif: Atur ukuran di layar kecil */
        @media (max-width: 576px) {
            .card-body {
                padding: 1.5rem;
            }
            .card-header h4 {
                font-size: 1.5rem;
            }
            .btn-lg {
                font-size: 1rem;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-11 col-sm-10 col-md-6 col-lg-5">
                <div class="card">
                    <div class="card-header">
                        <div class="logo">💼</div>
                        <h4 class="mb-0">ARISHA</h4>
                        <small>Sistem Akuntansi & Kasir Terpadu</small>
                    </div>
                    <div class="card-body p-4 p-md-5">
                        <form id="loginForm">
                            <!-- Hidden CSRF Token -->
                            <input type="hidden" name="csrf_token" id="csrf_token" value="<?= generateCSRFToken() ?>">

                            <div class="mb-4">
                                <label class="form-label"><i class="fas fa-user"></i> Username</label>
                                <input type="text" name="username" id="username" class="form-control form-control-lg" placeholder="Masukkan username" required autofocus>
                            </div>
                            <div class="mb-4">
                                <label class="form-label"><i class="fas fa-lock"></i> Password</label>
                                <div class="input-group">
                                    <input type="password" name="password" id="password" class="form-control form-control-lg" placeholder="Masukkan password" required>
                                    <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary w-100 btn-lg" id="loginBtn">
                                <span id="btnText">🔐 Masuk ke ARISHA</span>
                                <span id="loading" class="spinner-border spinner-border-sm d-none ms-2" role="status"></span>
                            </button>
                        </form>
                    </div>
                    <div class="card-footer text-center text-muted small py-2">
                        &copy; <?= date('Y') ?> ARISHA • Solusi Bisnis Modern
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Tampilkan alert jika ada error dari URL
        document.addEventListener('DOMContentLoaded', () => {
            const urlParams = new URLSearchParams(window.location.search);
            const error = urlParams.get('error');
            const status = urlParams.get('status');

            let message = '';
            let icon = 'info';

            if (error) {
                switch (error) {
                    case 'session_expired':
                        message = 'Sesi Anda telah berakhir. Silakan login kembali.';
                        icon = 'warning';
                        break;
                    case 'logged_in_elsewhere':
                        message = 'Akun Anda sedang digunakan di perangkat lain.';
                        icon = 'error';
                        break;
                    case 'invalid_session':
                        message = 'Sesi tidak valid. Login ulang diperlukan.';
                        icon = 'error';
                        break;
                    case 'system_error':
                        message = 'Terjadi kesalahan sistem. Hubungi admin.';
                        icon = 'error';
                        break;
                    default:
                        message = 'Terjadi kesalahan.';
                        icon = 'error';
                }
                Swal.fire({
                    icon: icon,
                    title: icon === 'error' ? 'Gagal' : 'Info',
                    text: message,
                    confirmButtonText: 'Tutup'
                });
            } else if (status === 'logged_out') {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil Logout',
                    text: 'Anda telah berhasil keluar.',
                    timer: 1500,
                    showConfirmButton: false
                });
            }
        });

        // Toggle visibility password
        document.getElementById("togglePassword").addEventListener("click", function () {
            const passwordInput = document.getElementById("password");
            const icon = this.querySelector("i");

            if (passwordInput.type === "password") {
                passwordInput.type = "text";
                icon.classList.replace("fa-eye", "fa-eye-slash");
            } else {
                passwordInput.type = "password";
                icon.classList.replace("fa-eye-slash", "fa-eye");
            }
        });

        // Form login dengan AJAX
        document.getElementById("loginForm").addEventListener("submit", function (e) {
            e.preventDefault();

            const username = document.getElementById("username").value.trim();
            const password = document.getElementById("password").value;
            const csrfToken = document.getElementById("csrf_token").value;
            const btnText = document.getElementById("btnText");
            const loading = document.getElementById("loading");
            const loginBtn = document.getElementById("loginBtn");

            // Validasi input
            if (!username) {
                Swal.fire('Error', 'Username harus diisi!', 'warning');
                return;
            }
            if (!password) {
                Swal.fire('Error', 'Password harus diisi!', 'warning');
                return;
            }

            // Tampilkan loading
            btnText.classList.add("d-none");
            loading.classList.remove("d-none");
            loginBtn.disabled = true;

            // Kirim via AJAX
            fetch('modul/login.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ username, password, csrf_token: csrfToken })
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('HTTP ' + response.status);
                }
                return response.text();
            })
            .then(text => {
                console.log('Raw response dari login.php:', text);

                let data;
                try {
                    data = JSON.parse(text);
                } catch (e) {
                    console.error('Parsing JSON gagal:', e);
                    throw new Error('Respon server tidak valid: ' + text);
                }

                // Sembunyikan loading
                btnText.classList.remove("d-none");
                loading.classList.add("d-none");
                loginBtn.disabled = false;

                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: 'Login berhasil, redirect ke dashboard...',
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => {
                        window.location.href = data.redirect;
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Login Gagal',
                        text: data.message || 'Terjadi kesalahan.',
                        confirmButtonText: 'Coba Lagi'
                    });
                }
            })
            .catch(err => {
                console.error('Fetch error:', err);
                btnText.classList.remove("d-none");
                loading.classList.add("d-none");
                loginBtn.disabled = false;

                Swal.fire({
                    icon: 'error',
                    title: 'Kesalahan Koneksi',
                    html: '<p>Gagal memproses login. Cek koneksi atau coba lagi.</p>',
                    confirmButtonText: 'Muat Ulang',
                    didClose: () => {
                        location.reload();
                    }
                });
            });
        });
    </script>
</body>
</html>