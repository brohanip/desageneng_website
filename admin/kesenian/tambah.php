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
    $q = mysqli_query($conn, "INSERT INTO kesenian (nama, deskripsi) VALUES ('".mysqli_real_escape_string($conn,$nama)."', '".mysqli_real_escape_string($conn,$deskripsi)."')");
    if ($q) {
        $kesenian_id = mysqli_insert_id($conn);
        for ($i = 1; $i <= 5; $i++) {
            $input = 'file'.$i;
            if (!empty($_FILES[$input]['name'])) {
                $ext = pathinfo($_FILES[$input]['name'], PATHINFO_EXTENSION);
                $fileName = 'kesenian_' . time() . '_' . $i . '.' . $ext;
                if (move_uploaded_file($_FILES[$input]['tmp_name'], '../../assets/images/' . $fileName)) {
                    mysqli_query($conn, "INSERT INTO kesenian_galeri (kesenian_id, gambar) VALUES ($kesenian_id, '".mysqli_real_escape_string($conn,$fileName)."')");
                }
            }
        }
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
    <title>Tambah Kesenian</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <h2>Tambah Kesenian</h2>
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
        <?php for($i=1;$i<=5;$i++): ?>
        <div class="mb-3">
            <label>File <?= $i ?> (Gambar/Video)</label>
            <input type="file" name="file<?= $i ?>" class="form-control" accept="image/*,video/*">
        </div>
        <?php endfor; ?>
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="index.php" class="btn btn-secondary">Batal</a>
    </form>
</div>
</body>
</html> 