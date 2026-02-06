<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: ../login.php');
    exit;
}
include '../../includes/koneksi.php';
// Tambah kategori
if (isset($_POST['tambah'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    if ($nama) {
        mysqli_query($conn, "INSERT INTO kategori_umkm (nama) VALUES ('$nama')");
    }
    header('Location: kategori.php');
    exit;
}
// Edit kategori
if (isset($_POST['edit'])) {
    $id = intval($_POST['id']);
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    if ($id && $nama) {
        mysqli_query($conn, "UPDATE kategori_umkm SET nama='$nama' WHERE id=$id");
    }
    header('Location: kategori.php');
    exit;
}
// Hapus kategori
if (isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']);
    mysqli_query($conn, "DELETE FROM kategori_umkm WHERE id=$id");
    header('Location: kategori.php');
    exit;
}
$kategori = mysqli_query($conn, "SELECT * FROM kategori_umkm ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Kategori UMKM - Admin Desa Geneng</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <h2>Manajemen Kategori UMKM</h2>
        <form method="post" class="row g-2 mb-4">
            <div class="col-auto">
                <input type="text" name="nama" class="form-control" placeholder="Nama kategori" required>
            </div>
            <div class="col-auto">
                <button type="submit" name="tambah" class="btn btn-success">Tambah</button>
            </div>
        </form>
        <table class="table table-bordered table-hover">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Nama Kategori</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no=1; while($row = mysqli_fetch_assoc($kategori)): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td>
                        <form method="post" class="d-flex align-items-center">
                            <input type="hidden" name="id" value="<?= $row['id'] ?>">
                            <input type="text" name="nama" value="<?= htmlspecialchars($row['nama']) ?>" class="form-control me-2" required>
                            <button type="submit" name="edit" class="btn btn-warning btn-sm me-1">Edit</button>
                            <a href="kategori.php?hapus=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus kategori ini?')">Hapus</a>
                        </form>
                    </td>
                    <td></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <a href="index.php" class="btn btn-secondary mt-3">Kembali ke UMKM</a>
    </div>
</body>
</html> 