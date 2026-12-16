<?php
session_start();
include 'koneksi.php';

// Jika sudah login, arahkan ke dashboard masing-masing
if (isset($_SESSION['role'])) {
    if ($_SESSION['role'] === 'admin') {
        header("Location: dashboard_admin.php");
    } else {
        header("Location: dashboard_user.php");
    }
    exit;
}

$error = false;
if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    $result = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username'");
    
    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);
        if ($password === $row['password']) {
            $_SESSION['id'] = $row['id'];
            $_SESSION['nama'] = $row['nama'];
            $_SESSION['role'] = $row['role'];

            if ($row['role'] === 'admin') {
                header("Location: dashboard_admin.php");
                exit;
            } else {
                header("Location: dashboard_user.php");
                exit;
            }
        }
    }
    $error = true;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- Judul dan Logo di Tab Browser -->
    <title>SMK Telekomunikasi Telesandi</title>
    <link rel="icon" type="image/png" href="logo_sekolah.png">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body { 
            /* Pengaturan Gambar Background */
            background-image: url('image background.jpg'); /* <-- Ganti dengan nama file gambarmu */
            background-position: center center;      
            background-repeat: no-repeat;           
            background-size: cover;                 
            background-attachment: fixed;           
            background-color: #0b4172;
            backdrop-filter: blur(8px);          
            font-family: sans-serif; 
        }

        .login-box {
            /* Membuat kotak login agak transparan dan memberikan efek kaca (glassmorphism/blur halus) */
            background: rgba(255, 255, 255, 0.85); /* Angka 0.85 adalah tingkat transparan (0 - 1) */
            backdrop-filter: blur(8px);            /* <-- INI YANG MEMBERIKAN EFEK BLUR DI BELAKANG KOTAK */
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.3);
            overflow: hidden;
        }

        .login-header {
            background-color: #ffffff;
            padding: 30px 20px 10px 20px;
            text-align: center;
        }

        .logo-img {
            max-width: 80px;
            margin-bottom: 15px;
        }
    </style>
</head>
<body class="d-flex align-items-center vh-100">

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5 col-lg-4">
                <div class="login-box">
                    <div class="login-header">
                        <!-- Logo Sekolah -->
                        <img src="logo_sekolah.png" alt="Logo Sekolah" class="logo-img" onerror="this.src='https://via.placeholder.com/80'">
                        <h4 class="fw-bold text-primary mb-1">E-ASPIRASI SISWA</h4>
                        <p class="text-muted small">SMK Telekomunikasi Telesandi</p>
                    </div>

                    <div class="card-body p-4">
                        <?php if ($error) : ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <small>Username atau Password salah!</small>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>

                        <form action="" method="POST">
                            <div class="mb-3">
                                <label class="form-label fw-bold small">Username</label>
                                <input type="text" name="username" class="form-control" placeholder="Masukkan username" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold small">Password</label>
                                <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
                            </div>
                            <div class="d-grid gap-2 mt-4">
                                <button type="submit" name="login" class="btn btn-primary fw-bold">MASUK</button>
                            </div>
                        </form>

                        <div class="text-center mt-3">
                            <small class="text-muted">Belum punya akun? <a href="register.php" class="fw-bold text-decoration-none">Daftar</a></small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>