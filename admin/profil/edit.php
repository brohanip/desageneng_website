<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: ../login.php');
    exit;
}
include '../../includes/koneksi.php';
$profil = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM profil LIMIT 1"));
if (isset($_POST['update'])) {
    $visi = mysqli_real_escape_string($conn, $_POST['visi']);
    $misi = mysqli_real_escape_string($conn, $_POST['misi']);
    $sejarah = mysqli_real_escape_string($conn, $_POST['sejarah']);
    $struktur = mysqli_real_escape_string($conn, $_POST['struktur']);
    $sambutan = mysqli_real_escape_string($conn, $_POST['sambutan']);
    $peta = mysqli_real_escape_string($conn, $_POST['peta']);
    $lat = isset($_POST['lat']) ? mysqli_real_escape_string($conn, $_POST['lat']) : '';
    $lng = isset($_POST['lng']) ? mysqli_real_escape_string($conn, $_POST['lng']) : '';
    $jumlah_penduduk = isset($_POST['jumlah_penduduk']) ? intval($_POST['jumlah_penduduk']) : null;
    $kontak = mysqli_real_escape_string($conn, $_POST['kontak']);
    $hero = $profil['hero'];
    if (isset($_FILES['hero']) && $_FILES['hero']['name']) {
        $ext = pathinfo($_FILES['hero']['name'], PATHINFO_EXTENSION);
        $hero = 'hero_' . time() . '.' . $ext;
        move_uploaded_file($_FILES['hero']['tmp_name'], '../../assets/images/' . $hero);
    }
    $background = $profil['background'];
    if (isset($_FILES['background']) && $_FILES['background']['name']) {
        $ext = pathinfo($_FILES['background']['name'], PATHINFO_EXTENSION);
        $background = 'background_' . time() . '.' . $ext;
        move_uploaded_file($_FILES['background']['tmp_name'], '../../assets/images/' . $background);
    }
    $sql = "UPDATE profil SET visi='$visi', misi='$misi', sejarah='$sejarah', struktur='$struktur', sambutan='$sambutan', peta='$peta', lat='$lat', lng='$lng', jumlah_penduduk=".($jumlah_penduduk!==null?"'$jumlah_penduduk'":"NULL").", kontak='$kontak', hero='$hero', background='$background' WHERE id=" . $profil['id'];
    mysqli_query($conn, $sql);
    header('Location: ../dashboard.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profil Desa - Admin Desa Geneng</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <h2>Edit Profil Desa</h2>
        <form method="post" enctype="multipart/form-data">
            <div class="mb-3">
                <label>Visi</label>
                <textarea name="visi" class="form-control" rows="2" required><?= htmlspecialchars($profil['visi']) ?></textarea>
            </div>
            <div class="mb-3">
                <label>Misi</label>
                <textarea name="misi" class="form-control" rows="2" required><?= htmlspecialchars($profil['misi']) ?></textarea>
            </div>
            <div class="mb-3">
                <label>Sejarah</label>
                <textarea name="sejarah" class="form-control" rows="2" required><?= htmlspecialchars($profil['sejarah']) ?></textarea>
            </div>
            <div class="mb-3">
                <label>Struktur</label>
                <textarea name="struktur" class="form-control" rows="2" required><?= htmlspecialchars($profil['struktur']) ?></textarea>
            </div>
            <div class="mb-3">
                <label>Sambutan</label>
                <textarea name="sambutan" class="form-control" rows="2" required><?= htmlspecialchars($profil['sambutan']) ?></textarea>
            </div>
            <div class="mb-3">
                <label>Link Embed Google Maps</label>
                <input type="text" name="peta" class="form-control" value="<?= htmlspecialchars($profil['peta']) ?>">
                <small class="text-muted">Masukkan link <b>embed</b> Google Maps. <br>Contoh: <code>https://www.google.com/maps/embed?pb=...</code><br>Caranya: di Google Maps klik "Bagikan" &gt; "Sematkan peta" &gt; salin link embed.</small>
            </div>
            <div class="mb-3">
                <label>Koordinat Latitude</label>
                <input type="text" name="lat" class="form-control" value="<?= htmlspecialchars($profil['lat']) ?>">
                <small class="text-muted">Contoh: -6.854961. Cara dapatkan: klik kanan di Google Maps &gt; pilih "Apa di sini?" &gt; salin angka pertama.</small>
            </div>
            <div class="mb-3">
                <label>Koordinat Longitude</label>
                <input type="text" name="lng" class="form-control" value="<?= htmlspecialchars($profil['lng']) ?>">
                <small class="text-muted">Contoh: 110.694372. Cara dapatkan: klik kanan di Google Maps &gt; pilih "Apa di sini?" &gt; salin angka kedua.</small>
            </div>
            <div class="mb-3">
                <label>Jumlah Penduduk</label>
                <input type="number" name="jumlah_penduduk" class="form-control" value="<?= htmlspecialchars($profil['jumlah_penduduk']) ?>" min="0">
            </div>
            <div class="mb-3">
                <label>Kontak</label>
                <textarea name="kontak" class="form-control" rows="2" required><?= htmlspecialchars($profil['kontak']) ?></textarea>
            </div>
            <div class="mb-3">
                <label>Gambar Hero (Home)</label><br>
                <?php if($profil['hero']): ?>
                    <img src="../../assets/images/<?= htmlspecialchars($profil['hero']) ?>" width="120" class="mb-2"><br>
                <?php endif; ?>
                <input type="file" name="hero" class="form-control">
                <small class="text-muted">Kosongkan jika tidak ingin mengganti gambar hero</small>
            </div>
            <div class="mb-3">
                <label>Gambar Background (Seluruh Website)</label><br>
                <?php if($profil['background']): ?>
                    <img src="../../assets/images/<?= htmlspecialchars($profil['background']) ?>" width="120" class="mb-2"><br>
                <?php endif; ?>
                <input type="file" name="background" class="form-control">
                <small class="text-muted">Kosongkan jika tidak ingin mengganti gambar background</small>
            </div>
            <button type="submit" name="update" class="btn btn-primary">Update</button>
            <a href="../dashboard.php" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</body>
</html> 