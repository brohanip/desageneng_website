<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: ../login.php');
    exit;
}
include '../../includes/koneksi.php';
if (!isset($_GET['id'])) header('Location: index.php');
$id = intval($_GET['id']);
$row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM struktur_desa WHERE id=$id"));
if (!$row) header('Location: index.php');
if (isset($_POST['update'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $jabatan = mysqli_real_escape_string($conn, $_POST['jabatan']);
    $bio = mysqli_real_escape_string($conn, $_POST['bio']);
    $foto = $row['foto'];
    if (isset($_FILES['foto']) && $_FILES['foto']['name']) {
        if ($foto && file_exists('../../assets/images/' . $foto)) unlink('../../assets/images/' . $foto);
        $ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
        $foto = 'struktur_' . time() . '.' . $ext;
        move_uploaded_file($_FILES['foto']['tmp_name'], '../../assets/images/' . $foto);
    }
    $sql = "UPDATE struktur_desa SET nama='$nama', jabatan='$jabatan', bio='$bio', foto='$foto' WHERE id=$id";
    mysqli_query($conn, $sql);
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Anggota Struktur Desa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <h2>Edit Anggota Struktur Desa</h2>
        <form method="post" enctype="multipart/form-data">
            <div class="mb-3">
                <label>Nama</label>
                <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($row['nama']) ?>" required>
            </div>
            <div class="mb-3">
                <label>Jabatan</label>
                <input type="text" name="jabatan" class="form-control" value="<?= htmlspecialchars($row['jabatan']) ?>" required>
            </div>
            <div class="mb-3">
                <label>Bio Singkat</label>
                <textarea name="bio" class="form-control" rows="2"><?= htmlspecialchars($row['bio']) ?></textarea>
            </div>
            <div class="mb-3">
                <label>Foto</label><br>
                <?php if($row['foto']): ?>
                    <img src="../../assets/images/<?= htmlspecialchars($row['foto']) ?>" width="90" class="mb-2 rounded-circle"><br>
                <?php endif; ?>
                <input type="file" name="foto" class="form-control" accept="image/*">
                <small class="text-muted">Kosongkan jika tidak ingin mengganti foto</small>
            </div>
            <button type="submit" name="update" class="btn btn-primary">Update</button>
            <a href="index.php" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</body>
</html> 