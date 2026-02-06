<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: ../login.php');
    exit;
}
include '../../includes/koneksi.php';
if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit;
}
$id = intval($_GET['id']);
$data = mysqli_query($conn, "SELECT * FROM fasilitas WHERE id=$id");
$row = mysqli_fetch_assoc($data);
if (!$row) {
    header('Location: index.php');
    exit;
}
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama']);
    $deskripsi = trim($_POST['deskripsi']);
    $lat = $_POST['lat'] ?: null;
    $lng = $_POST['lng'] ?: null;
    $gambar = $row['gambar'];
    if (!empty($_FILES['gambar']['name'])) {
        $ext = pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION);
        $gambar_baru = 'fasilitas_' . time() . '.' . $ext;
        move_uploaded_file($_FILES['gambar']['tmp_name'], '../../assets/images/' . $gambar_baru);
        if ($gambar && file_exists('../../assets/images/' . $gambar)) {
            unlink('../../assets/images/' . $gambar);
        }
        $gambar = $gambar_baru;
    }
    $q = mysqli_query($conn, "UPDATE fasilitas SET nama='".mysqli_real_escape_string($conn,$nama)."', deskripsi='".mysqli_real_escape_string($conn,$deskripsi)."', gambar='".mysqli_real_escape_string($conn,$gambar)."', lat=".($lat ? floatval($lat) : 'NULL').", lng=".($lng ? floatval($lng) : 'NULL')." WHERE id=$id");
    if ($q) {
        header('Location: index.php');
        exit;
    } else {
        $msg = 'Gagal mengupdate data!';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Fasilitas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <h2>Edit Fasilitas</h2>
    <?php if($msg): ?><div class="alert alert-danger"><?= $msg ?></div><?php endif; ?>
    <form method="post" enctype="multipart/form-data">
        <div class="mb-3">
            <label>Nama</label>
            <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($row['nama']) ?>" required>
        </div>
        <div class="mb-3">
            <label>Deskripsi</label>
            <textarea name="deskripsi" class="form-control" rows="4"><?= htmlspecialchars($row['deskripsi']) ?></textarea>
        </div>
        <div class="mb-3">
            <label>Gambar</label><br>
            <?php if($row['gambar']): ?><img src="../../assets/images/<?= htmlspecialchars($row['gambar']) ?>" width="80" class="mb-2"><br><?php endif; ?>
            <input type="file" name="gambar" class="form-control">
            <small class="text-muted">Kosongkan jika tidak ingin mengganti gambar</small>
        </div>
        <div class="row mb-3">
            <div class="col">
                <label>Latitude</label>
                <input type="text" name="lat" class="form-control" value="<?= htmlspecialchars($row['lat']) ?>">
            </div>
            <div class="col">
                <label>Longitude</label>
                <input type="text" name="lng" class="form-control" value="<?= htmlspecialchars($row['lng']) ?>">
            </div>
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="index.php" class="btn btn-secondary">Batal</a>
    </form>
</div>
</body>
</html> 