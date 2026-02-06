<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: ../login.php');
    exit;
}
include '../../includes/koneksi.php';
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama']);
    $deskripsi = trim($_POST['deskripsi']);
    $lat = $_POST['lat'] ?: null;
    $lng = $_POST['lng'] ?: null;
    $gambar = '';
    if (!empty($_FILES['gambar']['name'])) {
        $ext = pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION);
        $gambar = 'fasilitas_' . time() . '.' . $ext;
        move_uploaded_file($_FILES['gambar']['tmp_name'], '../../assets/images/' . $gambar);
    }
    $q = mysqli_query($conn, "INSERT INTO fasilitas (nama, deskripsi, gambar, lat, lng) VALUES ('".mysqli_real_escape_string($conn,$nama)."', '".mysqli_real_escape_string($conn,$deskripsi)."', '".mysqli_real_escape_string($conn,$gambar)."', ".($lat ? floatval($lat) : 'NULL').", ".($lng ? floatval($lng) : 'NULL').")");
    if ($q) {
        header('Location: index.php');
        exit;
    } else {
        $msg = 'Gagal menambah data!';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Fasilitas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <h2>Tambah Fasilitas</h2>
    <?php if($msg): ?><div class="alert alert-danger"><?= $msg ?></div><?php endif; ?>
    <form method="post" enctype="multipart/form-data">
        <div class="mb-3">
            <label>Nama</label>
            <input type="text" name="nama" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Deskripsi</label>
            <textarea name="deskripsi" class="form-control" rows="4"></textarea>
        </div>
        <div class="mb-3">
            <label>Gambar</label>
            <input type="file" name="gambar" class="form-control">
        </div>
        <div class="row mb-3">
            <div class="col">
                <label>Latitude</label>
                <input type="text" name="lat" class="form-control">
            </div>
            <div class="col">
                <label>Longitude</label>
                <input type="text" name="lng" class="form-control">
            </div>
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="index.php" class="btn btn-secondary">Batal</a>
    </form>
</div>
</body>
</html> 