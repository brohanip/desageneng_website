<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: ../login.php');
    exit;
}
include '../../includes/koneksi.php';
$res = mysqli_query($conn, "SELECT f.*, k.nama AS kategori FROM fasilitas_pendidikan f LEFT JOIN fasilitas_pendidikan_kategori k ON f.kategori_id = k.id ORDER BY f.id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Fasilitas Pendidikan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <h2 class="mb-4">Manajemen Fasilitas Pendidikan</h2>
        <a href="tambah.php" class="btn btn-success mb-3">+ Tambah Fasilitas Pendidikan</a>
        <a href="kategori.php" class="btn btn-info mb-3 ms-2">Manajemen Kategori</a>
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Kategori</th>
                        <th>Deskripsi</th>
                        <th>Foto</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php $no=1; while($row = mysqli_fetch_assoc($res)): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($row['nama']) ?></td>
                        <td><?= htmlspecialchars($row['kategori']) ?></td>
                        <td><?= nl2br(htmlspecialchars($row['deskripsi'])) ?></td>
                        <td><?php if($row['foto']): ?><img src="../../assets/images/<?= htmlspecialchars($row['foto']) ?>" width="60" class="rounded shadow"><?php endif; ?></td>
                        <td>
                            <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a href="hapus.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus fasilitas ini?')">Hapus</a>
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