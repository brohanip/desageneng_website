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
$data = mysqli_query($conn, "SELECT * FROM kesenian WHERE id=$id");
$row = mysqli_fetch_assoc($data);
if (!$row) {
    header('Location: index.php');
    exit;
}
// Hapus file galeri
if (isset($_GET['hapus_galeri'])) {
    $gid = intval($_GET['hapus_galeri']);
    $g = mysqli_fetch_assoc(mysqli_query($conn, "SELECT gambar FROM kesenian_galeri WHERE id=$gid AND kesenian_id=$id"));
    if ($g) {
        $file = '../../assets/images/' . $g['gambar'];
        if (file_exists($file)) unlink($file);
        mysqli_query($conn, "DELETE FROM kesenian_galeri WHERE id=$gid");
    }
    header("Location: edit.php?id=$id");
    exit;
}
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama']);
    $deskripsi = trim($_POST['deskripsi']);
    $q = mysqli_query($conn, "UPDATE kesenian SET nama='".mysqli_real_escape_string($conn,$nama)."', deskripsi='".mysqli_real_escape_string($conn,$deskripsi)."' WHERE id=$id");
    // Upload file baru
    for ($i = 1; $i <= 5; $i++) {
        $input = 'file'.$i;
        if (!empty($_FILES[$input]['name'])) {
            $ext = pathinfo($_FILES[$input]['name'], PATHINFO_EXTENSION);
            $fileName = 'kesenian_' . time() . '_' . $i . '.' . $ext;
            if (move_uploaded_file($_FILES[$input]['tmp_name'], '../../assets/images/' . $fileName)) {
                mysqli_query($conn, "INSERT INTO kesenian_galeri (kesenian_id, gambar) VALUES ($id, '".mysqli_real_escape_string($conn,$fileName)."')");
            }
        }
    }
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
    <title>Edit Kesenian</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <h2>Edit Kesenian</h2>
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
            <label>Galeri (max 5 file)</label><br>
            <div class="d-flex flex-wrap gap-2 mb-2">
            <?php
            $galeri = mysqli_query($conn, "SELECT * FROM kesenian_galeri WHERE kesenian_id=$id LIMIT 5");
            while($g = mysqli_fetch_assoc($galeri)):
                $ext = strtolower(pathinfo($g['gambar'], PATHINFO_EXTENSION));
                if(in_array($ext, ['mp4','webm','ogg'])): ?>
                    <div class="me-2 mb-2">
                        <video width="70" height="50" style="object-fit:cover" controls><source src="../../assets/images/<?= htmlspecialchars($g['gambar']) ?>"></video><br>
                        <a href="?id=<?= $id ?>&hapus_galeri=<?= $g['id'] ?>" class="btn btn-danger btn-sm mt-1" onclick="return confirm('Hapus file ini?')">Hapus</a>
                    </div>
                <?php else: ?>
                    <div class="me-2 mb-2">
                        <img src="../../assets/images/<?= htmlspecialchars($g['gambar']) ?>" width="50" height="50" style="object-fit:cover" class="rounded border"><br>
                        <a href="?id=<?= $id ?>&hapus_galeri=<?= $g['id'] ?>" class="btn btn-danger btn-sm mt-1" onclick="return confirm('Hapus file ini?')">Hapus</a>
                    </div>
                <?php endif;
            endwhile; ?>
            </div>
        </div>
        <?php for($i=1;$i<=5;$i++): ?>
        <div class="mb-3">
            <label>File <?= $i ?> (Gambar/Video)</label>
            <input type="file" name="file<?= $i ?>" class="form-control" accept="image/*,video/*">
        </div>
        <?php endfor; ?>
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="index.php" class="btn btn-secondary">Batal</a>
    </form>
</div>
</body>
</html> 