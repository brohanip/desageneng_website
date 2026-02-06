<?php
include dirname(__DIR__) . '/includes/koneksi.php';
$res = mysqli_query($conn, "SELECT * FROM kesenian ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kesenian Desa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-4">
    <h2 class="mb-4">Kesenian Desa</h2>
    <div class="row g-4">
        <?php $delay=1; while($row = mysqli_fetch_assoc($res)): ?>
        <div class="col-md-6 col-lg-4">
            <div class="card card-anim delay-<?= $delay ?> h-100 shadow-sm" style="transition:box-shadow 0.2s,transform 0.2s;">
                <?php
                $galeri_thumb = mysqli_query($conn, "SELECT gambar FROM kesenian_galeri WHERE kesenian_id=".$row['id']." LIMIT 1");
                $thumb = mysqli_fetch_assoc($galeri_thumb);
                if($thumb):
                    $ext = strtolower(pathinfo($thumb['gambar'], PATHINFO_EXTENSION));
                    if(in_array($ext, ['mp4','webm','ogg'])): ?>
                        <div style="overflow:hidden;border-radius:1.2rem 1.2rem 0 0;">
                          <video width="100%" style="height:200px;object-fit:cover;" controls class="card-img-top"><source src="assets/images/<?= htmlspecialchars($thumb['gambar']) ?>"></video>
                        </div>
                    <?php else: ?>
                        <div style="overflow:hidden;border-radius:1.2rem 1.2rem 0 0;">
                          <img src="assets/images/<?= htmlspecialchars($thumb['gambar']) ?>" class="card-img-top" alt="<?= htmlspecialchars($row['nama']) ?>" style="height:200px;object-fit:cover;transition:transform 0.25s;">
                        </div>
                    <?php endif;
                else: ?>
                    <div style="overflow:hidden;border-radius:1.2rem 1.2rem 0 0;">
                      <img src="https://via.placeholder.com/400x220?text=No+Image" class="card-img-top" alt="No Image" style="height:200px;object-fit:cover;">
                    </div>
                <?php endif; ?>
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title" style="font-weight:700;color:#2563eb;min-height:48px;"><?= htmlspecialchars($row['nama']) ?></h5>
                    <div class="mb-2 card-text" style="font-size:0.97em; white-space:pre-line;flex:1;min-height:60px;"><?= nl2br(htmlspecialchars($row['deskripsi'])) ?></div>
                    <button class="btn btn-primary btn-shine rounded-pill mt-auto" style="min-width:150px;height:44px;font-size:1.1rem;font-weight:600;padding:0 24px;" data-bs-toggle="modal" data-bs-target="#detailKesenian<?= $row['id'] ?>">Detail</button>
                </div>
            </div>
        </div>
        <!-- Modal Detail -->
        <div class="modal fade" id="detailKesenian<?= $row['id'] ?>" tabindex="-1" aria-labelledby="detailKesenianLabel<?= $row['id'] ?>" aria-hidden="true">
          <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="detailKesenianLabel<?= $row['id'] ?>">Detail Kesenian: <?= htmlspecialchars($row['nama']) ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                <?php
                $galeri = mysqli_query($conn, "SELECT gambar FROM kesenian_galeri WHERE kesenian_id=".$row['id']);
                $galeriArr = [];
                while($g = mysqli_fetch_assoc($galeri)) {
                    $galeriArr[] = $g['gambar'];
                }
                ?>
                <?php if(count($galeriArr) > 0): ?>
                <div id="carouselKesenian<?= $row['id'] ?>" class="carousel slide mb-3" data-bs-ride="carousel">
                  <div class="carousel-inner">
                    <?php foreach($galeriArr as $i => $file):
                      $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION)); ?>
                      <div class="carousel-item<?= $i==0?' active':'' ?>">
                        <?php if(in_array($ext, ['mp4','webm','ogg'])): ?>
                          <video width="100%" style="max-height:320px;object-fit:cover;" controls class="rounded shadow"><source src="assets/images/<?= htmlspecialchars($file) ?>"></video>
                        <?php else: ?>
                          <img src="assets/images/<?= htmlspecialchars($file) ?>" class="d-block w-100 rounded shadow" style="max-height:320px;object-fit:contain;" alt="...">
                        <?php endif; ?>
                      </div>
                    <?php endforeach; ?>
                  </div>
                  <?php if(count($galeriArr) > 1): ?>
                  <button class="carousel-control-prev" type="button" data-bs-target="#carouselKesenian<?= $row['id'] ?>" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                  </button>
                  <button class="carousel-control-next" type="button" data-bs-target="#carouselKesenian<?= $row['id'] ?>" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                  </button>
                  <?php endif; ?>
                </div>
                <?php else: ?>
                  <img src="https://via.placeholder.com/120x90?text=No+Image" width="120" height="90" alt="No Image">
                <?php endif; ?>
                <div class="mt-3">
                    <h5><?= htmlspecialchars($row['nama']) ?></h5>
                    <div class="mb-2">Deskripsi:<br><?= nl2br(htmlspecialchars($row['deskripsi'])) ?></div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <?php $delay = $delay >= 3 ? 1 : $delay+1; endwhile; ?>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 