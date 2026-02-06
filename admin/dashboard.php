<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Desa Geneng</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
        <div class="container">
            <a class="navbar-brand" href="#">Admin Desa Geneng</a>
            <div class="ms-auto">
                <a href="logout.php" class="btn btn-outline-light">Logout</a>
            </div>
        </div>
    </nav>
    <div class="container">
        <h2 class="mb-4">Dashboard Admin</h2>
        <div class="row g-4">
            <div class="col-md-3">
                <a href="umkm/index.php" class="btn btn-outline-primary w-100">Manajemen UMKM</a>
            </div>
            <div class="col-md-3">
                <a href="berita/index.php" class="btn btn-outline-primary w-100">Manajemen Berita</a>
            </div>
            <div class="col-md-3">
                <a href="galeri/index.php" class="btn btn-outline-primary w-100">Manajemen Galeri</a>
            </div>
            <div class="col-md-3">
                <a href="fasilitas/index.php" class="btn btn-outline-primary w-100 mb-3">Manajemen Fasilitas</a>
            </div>
            <div class="col-md-3">
                <a href="faspendidikan/index.php" class="btn btn-outline-primary w-100 mb-3">Manajemen Fasilitas Pendidikan</a>
            </div>
            <div class="col-md-3">
                <a href="profil/edit.php" class="btn btn-outline-primary w-100">Manajemen Profil</a>
            </div>
            <div class="col-md-3">
                <a href="struktur/index.php" class="btn btn-outline-primary w-100 mb-3">Manajemen Struktur Desa</a>
            </div>
            <div class="col-md-3">
                <a href="kontak/index.php" class="btn btn-outline-primary w-100 mb-3">Manajemen Kontak</a>
            </div>
            <div class="col-md-3">
                <a href="manajemen_admin/index.php" class="btn btn-outline-primary w-100 mb-3">Manajemen Admin</a>
            </div>
            <div class="col-md-3">
                <a href="kesenian/index.php" class="btn btn-outline-primary w-100 mb-3">Manajemen Kesenian</a>
            </div>
        </div>
    </div>
</body>
</html> 