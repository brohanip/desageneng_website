<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: ../login.php');
    exit;
}
include '../../includes/koneksi.php';
if (isset($_POST['simpan'])) {
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $tanggal = $_POST['tanggal'];
    $isi = mysqli_real_escape_string($conn, $_POST['isi']);
    // Simpan berita tanpa gambar
    $sql = "INSERT INTO berita (judul, tanggal, isi) VALUES ('$judul', '$tanggal', '$isi')";
    mysqli_query($conn, $sql);
    $berita_id = mysqli_insert_id($conn);
    // Proses upload gambar1-5
    for ($i = 1; $i <= 5; $i++) {
        $input = 'gambar'.$i;
        if (!empty($_FILES[$input]['name'])) {
            $ext = pathinfo($_FILES[$input]['name'], PATHINFO_EXTENSION);
            $newname = 'berita_' . time() . '_' . $i . '.' . $ext;
            if (move_uploaded_file($_FILES[$input]['tmp_name'], '../../assets/images/' . $newname)) {
                mysqli_query($conn, "INSERT INTO berita_gambar (berita_id, gambar) VALUES ('$berita_id', '$newname')");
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
    <title>Tambah Berita - Admin Desa Geneng</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <h2>Tambah Berita</h2>
        <form method="post" enctype="multipart/form-data">
            <div class="mb-3">
                <label>Judul</label>
                <input type="text" name="judul" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Tanggal</label>
                <input type="date" name="tanggal" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Isi</label>
                <textarea name="isi" class="form-control" rows="5" required></textarea>
            </div>
            <div class="mb-3">
                <label>Gambar 1</label>
                <input type="file" name="gambar1" class="form-control" accept="image/*">
            </div>
            <div class="mb-3">
                <label>Gambar 2</label>
                <input type="file" name="gambar2" class="form-control" accept="image/*">
            </div>
            <div class="mb-3">
                <label>Gambar 3</label>
                <input type="file" name="gambar3" class="form-control" accept="image/*">
            </div>
            <div class="mb-3">
                <label>Gambar 4</label>
                <input type="file" name="gambar4" class="form-control" accept="image/*">
            </div>
            <div class="mb-3">
                <label>Gambar 5</label>
                <input type="file" name="gambar5" class="form-control" accept="image/*">
                <small class="text-muted">Upload hingga 5 gambar</small>
            </div>
            <button type="submit" name="simpan" class="btn btn-success">Simpan</button>
            <a href="index.php" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</body>
</html> 