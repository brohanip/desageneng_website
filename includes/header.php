<?php
include_once __DIR__ . '/../includes/koneksi.php';
$profil = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM profil LIMIT 1"));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Desa Geneng</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<?php
$bgStyle = '';
$bgClass = '';
if (!empty($profil['background'])) {
    $bgClass = 'body-bg';
    $bgStyle = "background-image: url('assets/images/" . htmlspecialchars($profil['background']) . "');";
}
?>
<body class="<?= $bgClass ?>" style="<?= $bgStyle ?>">
    <nav class="navbar navbar-expand-lg navbar-light bg-light mb-4">
        <div class="container">
            <a class="navbar-brand" href="index.php">Desa Geneng</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php?page=profil">Profil</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php?page=umkm">UMKM</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php?page=fasilitas">Fasilitas Umum</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php?page=fasilitas_pendidikan">Fasilitas Pendidikan</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php?page=galeri">Galeri</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php?page=berita">Berita</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php?page=kontak">Kontak</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php?page=kesenian">Kesenian</a></li>
                    <li class="nav-item"><a class="nav-link" href="struktur.php">Struktur Desa</a></li>
                    <li class="nav-item">
                        <a class="btn btn-outline-secondary btn-circle ms-2" href="admin/login.php" title="Login Admin" style="opacity:0.15; border:none; background:none; box-shadow:none; width:38px;height:38px;padding:0;display:flex;align-items:center;justify-content:center;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-person" viewBox="0 0 16 16">
                              <path d="M8 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6z"/>
                              <path fill-rule="evenodd" d="M8 9a5 5 0 0 0-5 5v.5a.5.5 0 0 0 .5.5h9a.5.5 0 0 0 .5-.5V14a5 5 0 0 0-5-5z"/>
                            </svg>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <style>
.btn-circle {
    border-radius: 50% !important;
    font-size: 1.2rem;
}
</style> 