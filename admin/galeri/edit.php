<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: ../login.php');
    exit;
}
include '../../includes/koneksi.php';
if (!isset($_GET['id'])) header('Location: index.php');
$id = intval($_GET['id']);
global $conn;
$galeri = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM galeri WHERE id=$id"));
if (!$galeri) header('Location: index.php');
if (isset($_POST['update'])) {
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $tanggal = $_POST['tanggal'];
    $tipe = $_POST['tipe'];
    // Update data galeri tanpa file
    $sql = "UPDATE galeri SET judul='$judul', tanggal='$tanggal', tipe='$tipe' WHERE id=$id";
    mysqli_query($conn, $sql);
    // Hitung jumlah file yang sudah ada
    $fileq = mysqli_query($conn, "SELECT * FROM galeri_file WHERE galeri_id=$id ORDER BY id ASC");
    $fileArr = array();
    while($f = mysqli_fetch_assoc($fileq)) {
        $fileArr[] = $f;
    }
    // Proses upload file1-5 jika slot kosong
    for ($i = 1; $i <= 5; $i++) {
        if (!isset($fileArr[$i-1]) && !empty($_FILES['file'.$i]['name'])) {
            $ext = pathinfo($_FILES['file'.$i]['name'], PATHINFO_EXTENSION);
            $newname = 'galeri_' . time() . '_' . $i . '.' . $ext;
            if (move_uploaded_file($_FILES['file'.$i]['tmp_name'], '../../assets/images/' . $newname)) {
                mysqli_query($conn, "INSERT INTO galeri_file (galeri_id, file, tipe) VALUES ('$id', '$newname', '$tipe')");
            }
        }
    }
    header('Location: index.php');
    exit;
}
// Proses hapus file
if (isset($_GET['hapus_file'])) {
    $fid = intval($_GET['hapus_file']);
    $f = mysqli_fetch_assoc(mysqli_query($conn, "SELECT file FROM galeri_file WHERE id=$fid AND galeri_id=$id"));
    if ($f) {
        $file = '../../assets/images/' . $f['file'];
        if (file_exists($file)) unlink($file);
        mysqli_query($conn, "DELETE FROM galeri_file WHERE id=$fid");
    }
    header("Location: edit.php?id=$id");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Galeri - Admin Desa Geneng</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <h2>Edit Galeri</h2>
        <form method="post" enctype="multipart/form-data">
            <div class="mb-3">
                <label>Judul</label>
                <input type="text" name="judul" class="form-control" value="<?= htmlspecialchars($galeri['judul']) ?>" required>
            </div>
            <div class="mb-3">
                <label>Tanggal</label>
                <input type="date" name="tanggal" class="form-control" value="<?= htmlspecialchars($galeri['tanggal']) ?>" required>
            </div>
            <div class="mb-3">
                <label>Tipe</label>
                <select name="tipe" class="form-control" required>
                    <option value="foto" <?= $galeri['tipe']=='foto'?'selected':'' ?>>Foto</option>
                    <option value="video" <?= $galeri['tipe']=='video'?'selected':'' ?>>Video</option>
                </select>
            </div>
            <div class="mb-3">
                <label>File (foto/video)</label><br>
                <div class="row">
                <?php
                $fileq = mysqli_query($conn, "SELECT * FROM galeri_file WHERE galeri_id=$id ORDER BY id ASC");
                $fileArr = array();
                while($f = mysqli_fetch_assoc($fileq)) {
                    $fileArr[] = $f;
                }
                for ($i = 1; $i <= 5; $i++) {
                    echo '<div class="col-md-2 text-center mb-2">';
                    if (isset($fileArr[$i-1])) {
                        $f = $fileArr[$i-1];
                        if ($f['tipe'] == 'foto') {
                            echo '<img src="../../assets/images/'.htmlspecialchars($f['file']).'" width="80" style="border:1px solid #ccc;"><br>';
                        } else {
                            echo '<video width="80" controls style="border:1px solid #ccc;"><source src="../../assets/images/'.htmlspecialchars($f['file']).'"></video><br>';
                        }
                        echo '<a href="?id='.$id.'&hapus_file='.$f['id'].'" onclick="return confirm(\'Hapus file ini?\')" class="btn btn-danger btn-sm mt-1">Hapus</a>';
                    } else {
                        echo '<input type="file" name="file'.$i.'" class="form-control" accept="image/*,video/*">';
                    }
                    echo '</div>';
                }
                ?>
                </div>
                <small class="text-muted">Max 5 file. Hapus file jika ingin mengganti slot.</small>
            </div>
            <button type="submit" name="update" class="btn btn-primary">Update</button>
            <a href="index.php" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</body>
</html> 