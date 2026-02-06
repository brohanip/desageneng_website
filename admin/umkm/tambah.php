<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: ../login.php');
    exit;
}
include '../../includes/koneksi.php';

// Ambil kategori
$kategori = mysqli_query($conn, "SELECT * FROM kategori_umkm");

if (isset($_POST['simpan'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $kategori_id = $_POST['kategori_id'];
    $kontak = mysqli_real_escape_string($conn, $_POST['kontak']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    // Simpan UMKM tanpa gambar
    $sql = "INSERT INTO umkm (nama, kategori_id, kontak, deskripsi) VALUES ('$nama', '$kategori_id', '$kontak', '$deskripsi')";
    mysqli_query($conn, $sql);
    $umkm_id = mysqli_insert_id($conn);
    // Proses upload gambar1-5
    for ($i = 1; $i <= 5; $i++) {
        $input = 'gambar'.$i;
        if (!empty($_FILES[$input]['name'])) {
            $ext = pathinfo($_FILES[$input]['name'], PATHINFO_EXTENSION);
            $newname = 'umkm_' . time() . '_' . $i . '.' . $ext;
            if (move_uploaded_file($_FILES[$input]['tmp_name'], '../../assets/images/' . $newname)) {
                mysqli_query($conn, "INSERT INTO umkm_gambar (umkm_id, gambar) VALUES ('$umkm_id', '$newname')");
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
    <title>Tambah UMKM - Admin Desa Geneng</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <h2>Tambah UMKM</h2>
        <form method="post" enctype="multipart/form-data">
            <div class="mb-3">
                <label>Nama UMKM</label>
                <input type="text" name="nama" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Kategori</label>
                <select name="kategori_id" class="form-control" required>
                    <option value="">- Pilih Kategori -</option>
                    <?php while($k = mysqli_fetch_assoc($kategori)): ?>
                        <option value="<?= $k['id'] ?>"><?= htmlspecialchars($k['nama']) ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="mb-3">
                <label>Kontak</label>
                <input type="text" name="kontak" class="form-control">
            </div>
            <div class="mb-3">
                <label>Deskripsi</label>
                <textarea name="deskripsi" class="form-control" rows="3"></textarea>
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