<?php
session_start();
include 'koneksi.php';

// Cek apakah user sudah login
if (!isset($_SESSION['nama'])) {
    header("Location: login.php");
    exit();
}
?>
<style>
    body {
        /* Ganti 'background2.jpg' dengan nama file gambar yang ada di folder project-mu */
        background-image: url('background2.jpg');
        background-position: center center;
        background-repeat: no-repeat;
        background-size: cover;
        background-attachment: fixed;
        background-color: #0b4172;
        font-family: sans-serif;
    }

    .card-custom {
        background: rgba(255, 255, 255, 0.90);
        backdrop-filter: blur(8px);
        border-radius: 15px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.3);
    }
</style>
<?php
$id_user = $_SESSION['id'];
$nama_user = $_SESSION['nama'];
$pesan_sukses = "";

// Proses simpan aspirasi baru
if (isset($_POST['kirim_aspirasi'])) {
    $kategori = mysqli_real_escape_string($conn, $_POST['kategori']);
    $pesan    = mysqli_real_escape_string($conn, $_POST['pesan']);
    $tanggal  = date('Y-m-d H:i:s');
    $status   = 'Pending';

    // Sesuaikan query dengan nama kolom di database aslimu
    $query = "INSERT INTO aspirasi (user_Id, kategori, pesan, tanggal, status) 
              VALUES ('$id_user', '$kategori', '$pesan', '$tanggal', '$status')";
              
    if (mysqli_query($conn, $query)) {
        $pesan_sukses = "Aspirasi berhasil dikirim!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard User - Aspirasi Siswa</title>
    <!-- Bootstrap CSS atau Tailwind sesuai aslimu -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- BACKGROUND: Menggunakan style yang persis seperti di register.php milikmu -->
    <style>
        body {
            background-image: url('background2.jpg'); /* Sesuaikan nama file background-mu */
            background-position: center center;
            background-repeat: no-repeat;
            background-size: cover;
            background-attachment: fixed;
            background-color: #0b4172;
            font-family: sans-serif;
        }

        .card-custom {
            background: rgba(255, 255, 255, 0.90);
            backdrop-filter: blur(8px);
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.3);
        }
    </style>
</head>
<body class="d-flex flex-column min-vh-100 justify-between">

    <!-- Header Asli Kamu -->
    <header class="bg-primary text-white shadow py-3">
        <div class="container d-flex justify-content-between align-items-center">
            <h1 class="h5 m-0 font-weight-bold">Aspirasi Siswa - Halo, <?php echo htmlspecialchars($nama_user); ?> (Siswa)</h1>
            <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
        </div>
    </header>

    <!-- Konten Utama: Hanya Kotak Form Kirim Aspirasi di Tengah (Tabel Riwayat Sudah Dihapus) -->
    <main class="container my-auto py-5 d-flex justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card card-custom p-4 border-0">
                
                <h3 class="h5 font-weight-bold text-dark mb-4 border-bottom pb-2">
                    <i class="fa-solid fa-pen-to-square text-primary me-2"></i> Kirim Aspirasi / Kritik
                </h3>

                <?php if ($pesan_sukses != ""): ?>
                    <div class="alert alert-success py-2 text-sm" role="alert">
                        <i class="fa-solid fa-circle-check me-1"></i> <?php echo $pesan_sukses; ?>
                    </div>
                <?php endif; ?>

                <form action="" method="POST">
                    <div class="mb-3">
                        <label class="form-label font-weight-bold text-secondary small">Kategori Masalah</label>
                        <select name="kategori" required class="form-control">
                            <option value="" disabled selected>Pilih Kategori</option>
                            <option value="Fasilitas Sekolah">Fasilitas Sekolah</option>
                            <option value="Kurikulum">Kurikulum</option>
                            <option value="Kebersihan">Kebersihan</option>
                            <option value="Lainnya">Lainnya</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label font-weight-bold text-secondary small">Pesan / Saran</label>
                        <textarea name="pesan" rows="4" required placeholder="Tuliskan kritik atau aspirasi kamu..." class="form-control"></textarea>
                    </div>

                    <button type="submit" name="kirim_aspirasi" class="btn btn-primary w-12 py-2 font-weight-bold w-100">
                        <i class="fa-solid fa-paper-plane me-1"></i> Kirim Aspirasi
                    </button>
                </form>

            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="text-center py-3 text-white small bg-dark bg-opacity-20">
        &copy; 2026 SMK Telekomunikasi Telesandi Bekasi
    </footer>

</body>
</html>
```[cite: 13]

---

