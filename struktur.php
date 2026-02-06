<?php
include_once __DIR__ . '/includes/koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struktur Desa - Desa Geneng</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
<?php include 'includes/header.php'; ?>
<div class="container mt-4 mb-5">
    <h2 class="mb-4">Struktur Desa</h2>
    <div class="row">
    <?php
    $struktur = mysqli_query($conn, "SELECT * FROM struktur_desa ORDER BY id ASC");
    while($s = mysqli_fetch_assoc($struktur)):
    ?>
      <div class="col-md-4 mb-4">
        <div class="card h-100 text-center">
          <?php if($s['foto']): ?>
            <img src="assets/images/<?= htmlspecialchars($s['foto']) ?>" class="card-img-top" style="max-width:120px;margin:1rem auto;border-radius:50%;">
          <?php endif; ?>
          <div class="card-body">
            <h5 class="card-title mb-1"><?= htmlspecialchars($s['nama']) ?></h5>
            <div class="text-primary mb-2"><?= htmlspecialchars($s['jabatan']) ?></div>
            <p class="card-text"><?= nl2br(htmlspecialchars($s['bio'])) ?></p>
            <button class="btn btn-primary btn-shine rounded-pill" style="min-width:120px;height:44px;font-size:1.1rem;font-weight:600;padding:0 24px;" data-bs-toggle="modal" data-bs-target="#detailStruktur<?= $s['id'] ?>">Detail</button>
          </div>
        </div>
      </div>
      <!-- Modal Detail Struktur -->
      <div class="modal fade" id="detailStruktur<?= $s['id'] ?>" tabindex="-1" aria-labelledby="detailStrukturLabel<?= $s['id'] ?>" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="detailStrukturLabel<?= $s['id'] ?>">Detail Struktur Desa</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
              <?php if($s['foto']): ?>
                <img src="assets/images/<?= htmlspecialchars($s['foto']) ?>" class="mb-3" style="max-width:140px;border-radius:50%;">
              <?php endif; ?>
              <h5 class="mb-1 mt-2"><?= htmlspecialchars($s['nama']) ?></h5>
              <div class="text-primary mb-2"><?= htmlspecialchars($s['jabatan']) ?></div>
              <p><?= nl2br(htmlspecialchars($s['bio'])) ?></p>
            </div>
          </div>
        </div>
      </div>
    <?php endwhile; ?>
    </div>
</div>
<?php include 'includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 