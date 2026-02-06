<?php
include_once __DIR__ . '/../includes/koneksi.php';
$profil = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM profil LIMIT 1"));
// Ambil UMKM terbaru
$umkm = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM umkm ORDER BY id DESC LIMIT 1"));
// Ambil Berita terbaru
$berita = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM berita ORDER BY tanggal DESC, id DESC LIMIT 1"));
?>
<div class="container">
    <div class="row align-items-center mb-5 hero-gradient">
        <div class="col-md-6">
            <h1 class="display-4 hero-anim">Selamat Datang di Desa Geneng</h1>
            <p class="lead hero-anim">Desa Geneng, desa yang maju, mandiri, dan berdaya saing. Temukan info UMKM, wisata, berita, dan galeri kegiatan desa di sini.</p>
        </div>
        <div class="col-md-6 text-center hero-anim">
            <?php if(!empty($profil['hero'])): ?>
                <img src="assets/images/<?= htmlspecialchars($profil['hero']) ?>" alt="Desa Geneng" class="img-fluid rounded shadow">
            <?php endif; ?>
        </div>
    </div>
    <div class="row mb-4">
        <div class="col-md-6">
            <a href="index.php?page=umkm" class="text-decoration-none text-dark">
                <div class="card h-100 hover-shadow card-anim delay-1" style="cursor:pointer;">
                    <div class="card-body">
                        <h5 class="card-title">Highlight UMKM</h5>
                        <?php if($umkm): ?>
                            <div class="fw-bold mb-1"><?= htmlspecialchars($umkm['nama']) ?></div>
                            <div class="mb-2"><?= nl2br(htmlspecialchars(mb_strimwidth($umkm['deskripsi'], 0, 100, '...'))) ?></div>
                        <?php else: ?>
                            <div class="text-muted">Belum ada data UMKM.</div>
                        <?php endif; ?>
                        <span class="btn btn-primary btn-shine">Lihat UMKM</span>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-6">
            <a href="index.php?page=berita" class="text-decoration-none text-dark">
                <div class="card h-100 hover-shadow card-anim delay-2" style="cursor:pointer;">
                    <div class="card-body">
                        <h5 class="card-title">Berita Terbaru</h5>
                        <?php if($berita): ?>
                            <div class="fw-bold mb-1"><?= htmlspecialchars($berita['judul']) ?></div>
                            <div class="mb-2"><?= nl2br(htmlspecialchars(mb_strimwidth($berita['isi'], 0, 100, '...'))) ?></div>
                        <?php else: ?>
                            <div class="text-muted">Belum ada berita.</div>
                        <?php endif; ?>
                        <span class="btn btn-primary btn-shine">Lihat Berita</span>
                    </div>
                </div>
            </a>
        </div>
    </div>
</div>
<style>
.hover-shadow:hover { box-shadow: 0 0 0.5rem #007bff33; transition: box-shadow 0.2s; }
</style> 