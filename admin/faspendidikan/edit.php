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
$data = mysqli_query($conn, "SELECT * FROM fasilitas_pendidikan WHERE id=$id");
$row = mysqli_fetch_assoc($data);
if (!$row) {
    header('Location: index.php');
    exit;
}
$kategori = mysqli_query($conn, "SELECT * FROM fasilitas_pendidikan_kategori ORDER BY nama");
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama']);
    $kategori_id = $_POST['kategori_id'] ?: null;
    $deskripsi = trim($_POST['deskripsi']);
    $peta = trim($_POST['peta']);
    $lat = $_POST['lat'] ?: null;
    $lng = $_POST['lng'] ?: null;
    $foto = $row['foto'];
    if (!empty($_FILES['foto']['name'])) {
        $ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
        $foto_baru = 'fasp_' . time() . '.' . $ext;
        move_uploaded_file($_FILES['foto']['tmp_name'], '../../assets/images/' . $foto_baru);
        if ($foto && file_exists('../../assets/images/' . $foto)) {
            unlink('../../assets/images/' . $foto);
        }
        $foto = $foto_baru;
    }
    $q = mysqli_query($conn, "UPDATE fasilitas_pendidikan SET nama='".mysqli_real_escape_string($conn,$nama)."', kategori_id=".($kategori_id ? intval($kategori_id) : 'NULL').", deskripsi='".mysqli_real_escape_string($conn,$deskripsi)."', foto='".mysqli_real_escape_string($conn,$foto)."', peta='".mysqli_real_escape_string($conn,$peta)."', lat=".($lat ? floatval($lat) : 'NULL').", lng=".($lng ? floatval($lng) : 'NULL')." WHERE id=$id");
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
    <title>Edit Fasilitas Pendidikan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <h2>Edit Fasilitas Pendidikan</h2>
    <?php if($msg): ?><div class="alert alert-danger"><?= $msg ?></div><?php endif; ?>
    <form method="post" enctype="multipart/form-data">
        <div class="mb-3">
            <label>Nama</label>
            <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($row['nama']) ?>" required>
        </div>
        <div class="mb-3">
            <label>Kategori</label>
            <select name="kategori_id" class="form-control" required>
                <option value="">- Pilih Kategori -</option>
                <?php while($k = mysqli_fetch_assoc($kategori)): ?>
                    <option value="<?= $k['id'] ?>" <?= $row['kategori_id']==$k['id']?'selected':'' ?>><?= htmlspecialchars($k['nama']) ?></option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="mb-3">
            <label>Deskripsi</label>
            <textarea name="deskripsi" class="form-control" rows="4"><?= htmlspecialchars($row['deskripsi']) ?></textarea>
        </div>
        <div class="mb-3">
            <label>Foto</label><br>
            <?php if($row['foto']): ?><img src="../../assets/images/<?= htmlspecialchars($row['foto']) ?>" width="80" class="mb-2"><br><?php endif; ?>
            <input type="file" name="foto" class="form-control">
            <small class="text-muted">Kosongkan jika tidak ingin mengganti foto</small>
        </div>
        <div class="mb-3">
            <label>Peta (Embed Google Maps, opsional)</label>
            <textarea name="peta" class="form-control" rows="2"><?= htmlspecialchars($row['peta']) ?></textarea>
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