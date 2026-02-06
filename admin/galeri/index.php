<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: ../login.php');
    exit;
}
include '../../includes/koneksi.php';
$res = mysqli_query($conn, "SELECT * FROM galeri ORDER BY tanggal DESC, id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Galeri - Admin Desa Geneng</title>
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
        <h2 class="mb-4">Manajemen Galeri</h2>
        <a href="tambah.php" class="btn btn-success mb-3">+ Tambah Galeri</a>
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Judul</th>
                        <th>Tipe</th>
                        <th>Tanggal</th>
                        <th>File</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php $no=1; while($row = mysqli_fetch_assoc($res)): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($row['judul']) ?></td>
                        <td><?= htmlspecialchars($row['tipe']) ?></td>
                        <td><?= htmlspecialchars($row['tanggal']) ?></td>
                        <td>
                            <?php
                            $galeri_id = $row['id'];
                            $fileq = mysqli_query($conn, "SELECT * FROM galeri_file WHERE galeri_id='$galeri_id'");
                            $ada = false;
                            while($f = mysqli_fetch_assoc($fileq)) {
                                $ada = true;
                                if($f['tipe']=='foto') {
                                    echo '<img src="../../assets/images/'.htmlspecialchars($f['file']).'" style="max-width:40px; margin-right:2px; margin-bottom:2px;">';
                                } else {
                                    echo '<video width="50" style="margin-right:2px; margin-bottom:2px;" controls><source src="../../assets/images/'.htmlspecialchars($f['file']).'"></video>';
                                }
                            }
                            if (!$ada) echo '<span class="text-muted">-</span>';
                            ?>
                        </td>
                        <td>
                            <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a href="hapus.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus galeri ini?')">Hapus</a>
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