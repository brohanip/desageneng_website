<?php
include_once __DIR__ . '/../includes/koneksi.php';
$profil = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM profil LIMIT 1"));
$embed = $profil['peta'];
$lat = $profil['lat'];
$lng = $profil['lng'];
$maps_url = (!empty($lat) && !empty($lng)) ? "https://www.google.com/maps?q=$lat,$lng" : "";
$hero_img = !empty($profil['hero']) ? 'assets/images/' . htmlspecialchars($profil['hero']) : 'assets/images/hero_1753193591.png';
?>

<!-- Hero Section -->
<div class="hero-gradient hero-anim mb-4" style="max-width:950px;margin:auto;">
  <div class="row align-items-center">
    <div class="col-md-4 text-center mb-3 mb-md-0">
      <img src="<?= $hero_img ?>" alt="Hero Desa Geneng" style="width:100%;max-width:220px;aspect-ratio:1/1;object-fit:cover;border-radius:1.2rem;box-shadow:0 4px 24px #2563eb22;" class="card-img-top">
    </div>
    <div class="col-md-8">
      <h1 class="section-title mb-2">Profil Desa Geneng</h1>
      <div class="lead" style="color:#475569;">Selamat datang di website resmi Desa Geneng. Temukan informasi, sejarah, visi-misi, dan peta desa kami di bawah ini.</div>
    </div>
  </div>
</div>

<div class="container">
  <div class="row g-4 justify-content-center">
    <!-- Card Visi & Misi -->
    <div class="col-md-6">
      <div class="card card-anim delay-1 p-4 h-100">
        <h4 class="card-title mb-3">Visi</h4>
        <p class="card-text"><?= htmlspecialchars($profil['visi']) ?></p>
        <h4 class="card-title mt-4 mb-2">Misi</h4>
        <ul class="card-text" style="padding-left:1.2rem;">
          <?php foreach(explode("\n", $profil['misi']) as $misi): if(trim($misi)): ?>
            <li><?= htmlspecialchars(trim($misi)) ?></li>
          <?php endif; endforeach; ?>
        </ul>
        <?php if(!empty($profil['jumlah_penduduk'])): ?>
        <div class="mt-4">
          <span class="badge-new">Jumlah Penduduk</span>
          <div class="mt-1" style="font-size:1.2rem;font-weight:600;">
            <?= number_format($profil['jumlah_penduduk']) ?> jiwa
          </div>
        </div>
        <?php endif; ?>
        <?php if(!empty($profil['kontak'])): ?>
        <div class="mt-4">
          <span class="badge-new">Kontak</span>
          <div class="mt-1" style="white-space:pre-line;">
            <?= nl2br(htmlspecialchars($profil['kontak'])) ?>
          </div>
        </div>
        <?php endif; ?>
      </div>
    </div>
    <!-- Card Sejarah -->
    <div class="col-md-6">
      <div class="card card-anim delay-2 p-4 h-100">
        <h4 class="card-title mb-3">Sejarah</h4>
        <p class="card-text"><?= htmlspecialchars($profil['sejarah']) ?></p>
      </div>
    </div>
    <!-- Card Peta Desa -->
    <div class="col-12">
      <div class="card card-anim delay-3 p-4">
        <h4 class="card-title mb-3">Peta Desa</h4>
        <?php if(!empty($embed)): ?>
          <div class="ratio ratio-16x9 mb-2" style="border-radius:1rem;overflow:hidden;">
            <iframe src="<?= htmlspecialchars($embed) ?>" width="100%" height="320" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
          </div>
          <?php if($maps_url): ?>
          <a href="<?= htmlspecialchars($maps_url) ?>" target="_blank" class="btn btn-primary btn-shine mt-2">
            <i class="bi bi-geo-alt"></i> Lihat di Google Maps
          </a>
          <?php endif; ?>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>