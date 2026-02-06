<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: ../login.php');
    exit;
}
include '../../includes/koneksi.php';
$profil = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM profil LIMIT 1"));
// Parsing kontak lama
$alamat = $email = $telepon = '';
if (!empty($profil['kontak'])) {
    $lines = explode("\n", $profil['kontak']);
    $alamat = isset($lines[0]) ? trim(str_replace('Alamat:', '', $lines[0])) : '';
    $email = isset($lines[1]) ? trim(str_replace('Email:', '', $lines[1])) : '';
    $telepon = isset($lines[2]) ? trim(str_replace('Telepon:', '', $lines[2])) : '';
}
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $alamat = trim($_POST['alamat']);
    $email = trim($_POST['email']);
    $telepon = trim($_POST['telepon']);
    $kontak = "Alamat: $alamat\nEmail: $email\nTelepon: $telepon";
    $q = mysqli_query($conn, "UPDATE profil SET kontak='".mysqli_real_escape_string($conn,$kontak)."' WHERE id=".$profil['id']);
    if ($q) {
        $msg = 'Kontak berhasil diperbarui!';
        // Refresh data
        $profil['kontak'] = $kontak;
    } else {
        $msg = 'Gagal memperbarui kontak!';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Kontak</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4" style="max-width:500px;">
    <h2 class="mb-4">Manajemen Kontak</h2>
    <?php if($msg): ?><div class="alert alert-info"><?= $msg ?></div><?php endif; ?>
    <form method="post">
        <div class="mb-3">
            <label>Alamat</label>
            <input type="text" name="alamat" class="form-control" value="<?= htmlspecialchars($alamat) ?>" required>
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($email) ?>" required>
        </div>
        <div class="mb-3">
            <label>Telepon</label>
            <input type="text" name="telepon" class="form-control" value="<?= htmlspecialchars($telepon) ?>" required>
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="../dashboard.php" class="btn btn-secondary">Kembali</a>
    </form>
</div>
</body>
</html> 