<?php
include dirname(__DIR__) . '/includes/koneksi.php';
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$where = $search ? "WHERE nama LIKE '%".mysqli_real_escape_string($conn,$search)."%' OR deskripsi LIKE '%".mysqli_real_escape_string($conn,$search)."%'" : '';
$res = mysqli_query($conn, "SELECT * FROM fasilitas $where ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fasilitas Desa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-4">
    <h2 class="mb-4">Fasilitas Desa</h2>
    <form class="mb-4 d-flex" method="get" action="">
        <input type="hidden" name="page" value="fasilitas">
        <input type="text" name="search" class="form-control me-2" placeholder="Cari fasilitas..." value="<?= htmlspecialchars($search) ?>">
        <button class="btn btn-outline-primary" type="submit">Cari</button>
        <?php if($search): ?><a href="?page=fasilitas" class="btn btn-outline-secondary ms-2">Reset</a><?php endif; ?>
    </form>
    <div class="row g-4">
        <?php while($row = mysqli_fetch_assoc($res)): ?>
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 shadow-sm">
                <?php if($row['gambar'] && file_exists(dirname(__DIR__) . '/assets/images/' . $row['gambar'])): ?>
                <img src="assets/images/<?= htmlspecialchars($row['gambar']) ?>" class="card-img-top" alt="<?= htmlspecialchars($row['nama']) ?>">
                <?php else: ?>
                <img src="https://via.placeholder.com/400x220?text=No+Image" class="card-img-top" alt="No Image">
                <?php endif; ?>
                <div class="card-body">
                    <h5 class="card-title mb-1"><?= htmlspecialchars($row['nama']) ?></h5>
                    <div class="mb-2" style="font-size:0.97em; white-space:pre-line;"><?= nl2br(htmlspecialchars($row['deskripsi'])) ?></div>
                    <?php
                    $galeri = mysqli_query($conn, "SELECT * FROM fasilitas_galeri WHERE fasilitas_id=".$row['id']);
                    if(mysqli_num_rows($galeri) > 0): ?>
                        <div class="mb-2">
                            <div class="d-flex flex-wrap gap-2">
                                <?php while($g = mysqli_fetch_assoc($galeri)): ?>
                                    <img src="assets/images/<?= htmlspecialchars($g['gambar']) ?>" width="60" class="rounded border">
                                <?php endwhile; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                    <?php if($row['lat'] && $row['lng']): ?>
                        <div class="mb-2">
                            <a href="https://maps.google.com/?q=<?= $row['lat'] ?>,<?= $row['lng'] ?>" target="_blank" class="btn btn-sm btn-outline-primary rounded-pill">Lihat di Google Maps</a>
                        </div>
                    <?php endif; ?>
                    <button class="btn btn-primary btn-shine rounded-pill" style="min-width:150px;height:56px;font-size:1.25rem;font-weight:600;padding:0 32px;" data-bs-toggle="modal" data-bs-target="#detailFasilitas<?= $row['id'] ?>">Detail</button>
                </div>
            </div>
        </div>
        <!-- Modal Detail -->
        <div class="modal fade" id="detailFasilitas<?= $row['id'] ?>" tabindex="-1" aria-labelledby="detailFasilitasLabel<?= $row['id'] ?>" aria-hidden="true">
          <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="detailFasilitasLabel<?= $row['id'] ?>">Detail Fasilitas: <?= htmlspecialchars($row['nama']) ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                <div class="row">
                  <div class="col-md-5 mb-3 mb-md-0">
                    <?php if($row['gambar'] && file_exists(dirname(__DIR__) . '/assets/images/' . $row['gambar'])): ?>
                    <img src="assets/images/<?= htmlspecialchars($row['gambar']) ?>" class="img-fluid rounded shadow" alt="<?= htmlspecialchars($row['nama']) ?>">
                    <?php else: ?>
                    <img src="https://via.placeholder.com/400x220?text=No+Image" class="img-fluid rounded shadow" alt="No Image">
                    <?php endif; ?>
                    <?php
                    $galeri = mysqli_query($conn, "SELECT * FROM fasilitas_galeri WHERE fasilitas_id=".$row['id']);
                    if(mysqli_num_rows($galeri) > 0): ?>
                        <div class="mb-2 mt-2">
                            <div class="d-flex flex-wrap gap-2">
                                <?php while($g = mysqli_fetch_assoc($galeri)): ?>
                                    <img src="assets/images/<?= htmlspecialchars($g['gambar']) ?>" width="70" class="rounded border">
                                <?php endwhile; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                  </div>
                  <div class="col-md-7">
                    <h5><?= htmlspecialchars($row['nama']) ?></h5>
                    <div class="mb-2">Deskripsi:<br><?= nl2br(htmlspecialchars($row['deskripsi'])) ?></div>
                    <?php if($row['lat'] && $row['lng']): ?>
                        <div class="mb-2">
                            <a href="https://maps.google.com/?q=<?= $row['lat'] ?>,<?= $row['lng'] ?>" target="_blank" class="btn btn-sm btn-outline-primary rounded-pill">Lihat di Google Maps</a>
                        </div>
                    <?php endif; ?>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <?php endwhile; ?>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 