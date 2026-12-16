<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

if (isset($_POST['update_status'])) {
    $id_aspirasi = $_POST['id_aspirasi'];
    $status_baru = $_POST['status'];
    mysqli_query($conn, "UPDATE aspirasi SET status = '$status_baru' WHERE id = '$id_aspirasi'");
    echo "<script>alert('Status berhasil diubah!'); window.location='dashboard_admin.php';</script>";
}

$query = "SELECT aspirasi.*, users.nama FROM aspirasi JOIN users ON aspirasi.user_id = users.id ORDER BY tanggal DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin - Aspirasi Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="#">Panel Admin - Aspirasi Sekolah</a>
            <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
        </div>
    </nav>

    <div class="container my-5">
        <div class="card shadow">
            <div class="card-body">
                <h4>Daftar Masukan & Aspirasi Masuk</h4>
                <table class="table table-bordered table-striped mt-3">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Pengirim</th>
                            <th>Tanggal</th>
                            <th>Kategori</th>
                            <th>Pesan</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; while($row = mysqli_fetch_assoc($result)) : ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= $row['nama']; ?></td>
                            <td><?= $row['tanggal']; ?></td>
                            <td><?= $row['kategori']; ?></td>
                            <td><?= $row['pesan']; ?></td>
                            <td>
                                <?php if($row['status'] == 'Pending'): ?>
                                    <span class="badge bg-warning"> sedang di Pending</span>
                                <?php elseif($row['status'] == 'Diproses'): ?>
                                    <span class="badge bg-info">sedang di proses </span>
                                <?php else: ?>
                                    <span class="badge bg-success">Telah Selesai</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <form action="" method="POST" class="d-flex gap-1">
                                    <input type="hidden" name="id_aspirasi" value="<?= $row['id']; ?>">
                                    <select name="status" class="form-select form-select-sm">
                                        <option value="Pending" <?= $row['status']=='Pending'?'selected':''; ?>>Pending</option>
                                        <option value="Diproses" <?= $row['status']=='Diproses'?'selected':''; ?>>Diproses</option>
                                        <option value="Selesai" <?= $row['status']=='Selesai'?'selected':''; ?>>Selesai</option>
                                    </select>
                                    <button type="submit" name="update_status" class="btn btn-sm btn-primary">Ubah</>
                                </form>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>