<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Aspirasi Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- HANYA CSS INI YANG DITAMBAHKAN DI DALAM <head> -->
    <style>
        body { 
            background-image: url('img/background2.jpg'); 
            background-position: center center ;
            background-repeat: no-repeat ;
            background-size: cover ;
            background-attachment: fixed ;
            background-color: #0b4172 ;
            font-family: sans-serif; 
        }

        .card { 
            background: rgba(255, 255, 255, 0.85); 
            backdrop-filter: blur(8px);            
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.3);
        }
    </style>
</head>
<body class="d-flex align-items-center vh-100">

    <!-- JANGAN HAPUS KODE HTML FORM PENDAFTARANMU DI SINI -->
    <div class="container">
        <!-- Kotak form dan inputan kamu yang sebelumnya tetap ditaruh di sini -->
    </div>

    <?php
// Masukkan koneksi database jika diperlukan di sini
include 'koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Aspirasi Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- CSS BACKGROUND & BLUR -->
    <style>
        body { 
            background-image: url('img/background2.jpg') !important; 
            background-position: center center !important;
            background-repeat: no-repeat !important;
            background-size: cover !important;
            background-attachment: fixed !important;
            background-color: #0b4172 !important;
            font-family: sans-serif; 
        }

        .card { 
            background: rgba(255, 255, 255, 0.85) !important; 
            backdrop-filter: blur(8px) !important;            
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.3);
        }
    </style>
</head>
<body class="d-flex align-items-center vh-100">

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <!-- KOTAK CARD UTAMA (FORM PENDAFTARAN) -->
                <div class="card shadow p-4">
                    <div class="text-center mb-3">
                        <h4 class="fw-bold text-primary">Daftar Akun Baru</h4>
                        <p class="text-muted small">E-Aspirasi Siswa SMK Telekomunikasi Telesandi</p>
                    </div>

                    <!-- FORM PENDAFTARAN -->
                    <form action="" method="POST">
                        <div class="mb-3">
                            <label class="form-label fw-bold small">Nama Lengkap</label>
                            <input type="text" name="nama" class="form-control" placeholder="Masukkan nama lengkap" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold small">Username</label>
                            <input type="text" name="username" class="form-control" placeholder="Masukkan username" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold small">Password</label>
                            <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
                        </div>
                        <div class="d-grid gap-2 mt-4">
                            <button type="submit" name="register" class="btn btn-success fw-bold">Daftar</button>
                        </div>
                    </form>

                    <div class="text-center mt-3">
                        <small class="text-muted">Sudah punya akun? <a href="login.php" class="fw-bold text-decoration-none">Login</a></small>
                    </div>
                </div>
                <!-- AKHIR KOTAK CARD -->
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

</body>
</html>