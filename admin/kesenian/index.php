<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: ../login.php');
    exit;
}
include '../../includes/koneksi.php';
$res = mysqli_query($conn, "SELECT * FROM kesenian ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Kesenian - Admin Desa Geneng</title>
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
        <h2 class="mb-4">Manajemen Kesenian</h2>
        <a href="tambah.php" class="btn btn-success mb-3">+ Tambah Kesenian</a>
        
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Deskripsi</th>
                        <th>Galeri</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php 
                $no = 1; 
                while($row = mysqli_fetch_assoc($res)): 
                ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($row['nama']) ?></td>
                        <td><?= nl2br(htmlspecialchars($row['deskripsi'])) ?></td>
                        <td>
                            <div class="d-flex flex-wrap gap-2">
                            <?php
                            $galeri = mysqli_query($conn, "SELECT gambar FROM kesenian_galeri WHERE kesenian_id=".$row['id']." LIMIT 5");
                            while($g = mysqli_fetch_assoc($galeri)):
                                $ext = strtolower(pathinfo($g['gambar'], PATHINFO_EXTENSION));
                                if(in_array($ext, ['mp4','webm','ogg'])): ?>
                                    <video width="50" height="40" style="object-fit:cover" controls><source src="../../assets/images/<?= htmlspecialchars($g['gambar']) ?>"></video>
                                <?php else: ?>
                                    <img src="../../assets/images/<?= htmlspecialchars($g['gambar']) ?>" width="40" height="40" style="object-fit:cover" class="rounded border">
                                <?php endif;
                            endwhile; ?>
                            </div>
                        </td>
                        <td>
                            <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a href="hapus.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus kesenian ini?')">Hapus</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
        
        <a href="../dashboard.php" class="btn btn-secondary mt-3">Kembali ke Dashboard</a>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 