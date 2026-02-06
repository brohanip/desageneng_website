<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: ../login.php');
    exit;
}
include '../../includes/koneksi.php';

// Ambil data UMKM dan kategori
$sql = "SELECT umkm.*, kategori_umkm.nama AS kategori FROM umkm LEFT JOIN kategori_umkm ON umkm.kategori_id = kategori_umkm.id ORDER BY umkm.id DESC";
$res = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen UMKM - Admin Desa Geneng</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
        <div class="container">
            <a class="navbar-brand" href="../dashboard.php">Admin Desa Geneng</a>
            <div class="ms-auto">
                <a href="../logout.php" class="btn btn-outline-light">Logout</a>
            </div>
        </div>
    </nav>
    <div class="container">
        <h2 class="mb-4">Manajemen UMKM</h2>
        <a href="tambah.php" class="btn btn-success mb-3">+ Tambah UMKM</a>
        <a href="kategori.php" class="btn btn-info mb-3 ms-2">Manajemen Kategori</a>
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Kategori</th>
                        <th>Kontak</th>
                        <th>Gambar</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php $no=1; while($row = mysqli_fetch_assoc($res)): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($row['nama']) ?></td>
                        <td><?= htmlspecialchars($row['kategori']) ?></td>
                        <td><?= htmlspecialchars($row['kontak']) ?></td>
                        <td>
                        <?php
                        $umkm_id = $row['id'];
                        $gambarq = mysqli_query($conn, "SELECT gambar FROM umkm_gambar WHERE umkm_id='$umkm_id'");
                        while($g = mysqli_fetch_assoc($gambarq)) {
                            echo '<img src="../../assets/images/'.htmlspecialchars($g['gambar']).'" style="max-width:40px; margin-right:2px; margin-bottom:2px;">';
                        }
                        ?>
                        </td>
                        <td>
                            <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a href="hapus.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus UMKM ini?')">Hapus</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
        <a href="../dashboard.php" class="btn btn-secondary mt-3">Kembali ke Dashboard</a>
    </div>
</body>
</html> 