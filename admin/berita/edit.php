<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: ../login.php');
    exit;
}
include '../../includes/koneksi.php';
if (!isset($_GET['id'])) header('Location: index.php');
$id = intval($_GET['id']);
$berita = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM berita WHERE id=$id"));
if (!$berita) header('Location: index.php');

// Proses hapus gambar
if (isset($_GET['hapus_gambar'])) {
    $gid = intval($_GET['hapus_gambar']);
    $g = mysqli_fetch_assoc(mysqli_query($conn, "SELECT gambar FROM berita_gambar WHERE id=$gid AND berita_id=$id"));
    if ($g) {
        $file = '../../assets/images/' . $g['gambar'];
        if (file_exists($file)) unlink($file);
        mysqli_query($conn, "DELETE FROM berita_gambar WHERE id=$gid");
    }
    header("Location: edit.php?id=$id");
    exit;
}

if (isset($_POST['update'])) {
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $tanggal = $_POST['tanggal'];
    $isi = mysqli_real_escape_string($conn, $_POST['isi']);
    // Update data berita tanpa gambar
    $sql = "UPDATE berita SET judul='$judul', tanggal='$tanggal', isi='$isi' WHERE id=$id";
    mysqli_query($conn, $sql);
    // Hitung jumlah gambar yang sudah ada
    $gambarq = mysqli_query($conn, "SELECT * FROM berita_gambar WHERE berita_id=$id ORDER BY id ASC");
    $gambarArr = array();
    while($g = mysqli_fetch_assoc($gambarq)) {
        $gambarArr[] = $g;
    }
    // Proses upload gambar1-5 jika slot kosong
    for ($i = 1; $i <= 5; $i++) {
        if (!isset($gambarArr[$i-1]) && !empty($_FILES['gambar'.$i]['name'])) {
            $ext = pathinfo($_FILES['gambar'.$i]['name'], PATHINFO_EXTENSION);
            $newname = 'berita_' . time() . '_' . $i . '.' . $ext;
            if (move_uploaded_file($_FILES['gambar'.$i]['tmp_name'], '../../assets/images/' . $newname)) {
                mysqli_query($conn, "INSERT INTO berita_gambar (berita_id, gambar) VALUES ('$id', '$newname')");
            }
        }
    }
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Berita - Admin Desa Geneng</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <h2>Edit Berita</h2>
        <form method="post" enctype="multipart/form-data">
            <div class="mb-3">
                <label>Judul</label>
                <input type="text" name="judul" class="form-control" value="<?= htmlspecialchars($berita['judul']) ?>" required>
            </div>
            <div class="mb-3">
                <label>Tanggal</label>
                <input type="date" name="tanggal" class="form-control" value="<?= htmlspecialchars($berita['tanggal']) ?>" required>
            </div>
            <div class="mb-3">
                <label>Isi</label>
                <textarea name="isi" class="form-control" rows="5" required><?= htmlspecialchars($berita['isi']) ?></textarea>
            </div>
            <div class="mb-3">
                <label>Gambar</label><br>
                <div class="row">
                <?php
                $gambarq = mysqli_query($conn, "SELECT * FROM berita_gambar WHERE berita_id=$id ORDER BY id ASC");
                $gambarArr = array();
                while($g = mysqli_fetch_assoc($gambarq)) {
                    $gambarArr[] = $g;
                }
                for ($i = 1; $i <= 5; $i++) {
                    echo '<div class="col-md-2 text-center mb-2">';
                    if (isset($gambarArr[$i-1])) {
                        $g = $gambarArr[$i-1];
                        echo '<img src="../../assets/images/'.htmlspecialchars($g['gambar']).'" width="80" style="border:1px solid #ccc;"><br>';
                        echo '<a href="?id='.$id.'&hapus_gambar='.$g['id'].'" onclick="return confirm(\'Hapus gambar ini?\')" class="btn btn-danger btn-sm mt-1">Hapus</a>';
                    } else {
                        echo '<input type="file" name="gambar'.$i.'" class="form-control" accept="image/*">';
                    }
                    echo '</div>';
                }
                ?>
                </div>
                <small class="text-muted">Max 5 gambar. Hapus gambar jika ingin mengganti slot.</small>
            </div>
            <button type="submit" name="update" class="btn btn-primary">Update</button>
            <a href="index.php" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</body>
</html> 