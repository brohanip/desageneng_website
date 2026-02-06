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
    $tipe = $_POST['tipe'];
    // Simpan galeri tanpa file
    $sql = "INSERT INTO galeri (judul, tanggal, tipe) VALUES ('$judul', '$tanggal', '$tipe')";
    mysqli_query($conn, $sql);
    $galeri_id = mysqli_insert_id($conn);
    // Proses upload file1-5
    for ($i = 1; $i <= 5; $i++) {
        $input = 'file'.$i;
        if (!empty($_FILES[$input]['name'])) {
            $ext = pathinfo($_FILES[$input]['name'], PATHINFO_EXTENSION);
            $newname = 'galeri_' . time() . '_' . $i . '.' . $ext;
            if (move_uploaded_file($_FILES[$input]['tmp_name'], '../../assets/images/' . $newname)) {
                mysqli_query($conn, "INSERT INTO galeri_file (galeri_id, file, tipe) VALUES ('$galeri_id', '$newname', '$tipe')");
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
    <title>Tambah Galeri - Admin Desa Geneng</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <h2>Tambah Galeri</h2>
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
                <label>Tipe</label>
                <select name="tipe" class="form-control" required>
                    <option value="foto">Foto</option>
                    <option value="video">Video</option>
                </select>
            </div>
            <div class="mb-3">
                <label>File 1 (foto/video)</label>
                <input type="file" name="file1" class="form-control" accept="image/*,video/*">
            </div>
            <div class="mb-3">
                <label>File 2 (foto/video)</label>
                <input type="file" name="file2" class="form-control" accept="image/*,video/*">
            </div>
            <div class="mb-3">
                <label>File 3 (foto/video)</label>
                <input type="file" name="file3" class="form-control" accept="image/*,video/*">
            </div>
            <div class="mb-3">
                <label>File 4 (foto/video)</label>
                <input type="file" name="file4" class="form-control" accept="image/*,video/*">
            </div>
            <div class="mb-3">
                <label>File 5 (foto/video)</label>
                <input type="file" name="file5" class="form-control" accept="image/*,video/*">
                <small class="text-muted">Upload hingga 5 file (foto/video)</small>
            </div>
            <button type="submit" name="simpan" class="btn btn-success">Simpan</button>
            <a href="index.php" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</body>
</html> 