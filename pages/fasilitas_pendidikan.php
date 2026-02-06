<?php
include dirname(__DIR__) . '/includes/koneksi.php';
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$where = $search ? "WHERE f.nama LIKE '%".mysqli_real_escape_string($conn,$search)."%' OR f.deskripsi LIKE '%".mysqli_real_escape_string($conn,$search)."%' OR k.nama LIKE '%".mysqli_real_escape_string($conn,$search)."%'" : '';
$res = mysqli_query($conn, "SELECT f.*, k.nama AS kategori FROM fasilitas_pendidikan f LEFT JOIN fasilitas_pendidikan_kategori k ON f.kategori_id = k.id $where ORDER BY f.id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fasilitas Pendidikan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-4">
    <h2 class="mb-4">Fasilitas Pendidikan</h2>
    <form class="mb-4 d-flex" method="get" action="">
        <input type="hidden" name="page" value="fasilitas_pendidikan">
        <input type="text" name="search" class="form-control me-2" placeholder="Cari fasilitas pendidikan..." value="<?= htmlspecialchars($search) ?>">
        <button class="btn btn-outline-primary" type="submit">Cari</button>
        <?php if($search): ?><a href="?page=fasilitas_pendidikan" class="btn btn-outline-secondary ms-2">Reset</a><?php endif; ?>
    </form>
    <div class="row g-4">
        <?php $delay=1; while($row = mysqli_fetch_assoc($res)): ?>
        <div class="col-md-6 col-lg-4">
            <div class="card card-anim delay-<?= $delay ?> h-100 shadow-sm" style="transition:box-shadow 0.2s,transform 0.2s;">
                <?php if($row['foto'] && file_exists(dirname(__DIR__) . '/assets/images/' . $row['foto'])): ?>
                <div style="overflow:hidden;border-radius:1.2rem 1.2rem 0 0;">
                  <img src="assets/images/<?= htmlspecialchars($row['foto']) ?>" class="card-img-top" alt="<?= htmlspecialchars($row['nama']) ?>" style="height:200px;object-fit:cover;transition:transform 0.25s;">
                </div>
                <?php else: ?>
                <div style="overflow:hidden;border-radius:1.2rem 1.2rem 0 0;">
                  <img src="https://via.placeholder.com/400x220?text=No+Image" class="card-img-top" alt="No Image" style="height:200px;object-fit:cover;">
                </div>
                <?php endif; ?>
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title" style="font-weight:700;color:#2563eb;"><?= htmlspecialchars($row['nama']) ?></h5>
                    <div class="mb-2"><span class="badge-new">Kategori: <?= htmlspecialchars($row['kategori']) ?></span></div>
                    <div class="mb-2 card-text" style="font-size:0.97em; white-space:pre-line;flex:1;min-height:60px;"><?= nl2br(htmlspecialchars($row['deskripsi'])) ?></div>
                    <?php if($row['peta']): ?>
                        <div class="mb-2"><div class="ratio ratio-16x9"><iframe src="<?= htmlspecialchars($row['peta']) ?>" style="border:0;" allowfullscreen loading="lazy"></iframe></div></div>
                    <?php endif; ?>
                    <?php if($row['lat'] && $row['lng']): ?>
                        <div class="mb-2">
                            <a href="https://maps.google.com/?q=<?= $row['lat'] ?>,<?= $row['lng'] ?>" target="_blank" class="btn btn-outline-primary rounded-pill" style="min-width:150px;height:44px;line-height:44px;font-size:1.1rem;font-weight:600;padding:0 24px;">Lihat di Google Maps</a>
                        </div>
                    <?php endif; ?>
                    <button class="btn btn-primary btn-shine rounded-pill mt-auto" style="min-width:150px;height:56px;font-size:1.25rem;font-weight:600;padding:0 32px;" data-bs-toggle="modal" data-bs-target="#detailFasp<?= $row['id'] ?>">Detail</button>
                </div>
            </div>
        </div>
        <!-- Modal Detail -->
        <div class="modal fade" id="detailFasp<?= $row['id'] ?>" tabindex="-1" aria-labelledby="detailFaspLabel<?= $row['id'] ?>" aria-hidden="true">
          <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="detailFaspLabel<?= $row['id'] ?>">Detail Fasilitas Pendidikan: <?= htmlspecialchars($row['nama']) ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                <div class="row">
                  <div class="col-md-5 mb-3 mb-md-0">
                    <?php if($row['foto'] && file_exists(dirname(__DIR__) . '/assets/images/' . $row['foto'])): ?>
                    <div style="overflow:hidden;border-radius:1.2rem;">
                      <img src="assets/images/<?= htmlspecialchars($row['foto']) ?>" style="object-fit:cover;width:100%;height:220px;" alt="<?= htmlspecialchars($row['nama']) ?>">
                    </div>
                    <?php else: ?>
                    <div style="overflow:hidden;border-radius:1.2rem;">
                      <img src="https://via.placeholder.com/400x220?text=No+Image" style="object-fit:cover;width:100%;height:220px;" alt="No Image">
                    </div>
                    <?php endif; ?>
                  </div>
                  <div class="col-md-7">
                    <h5><?= htmlspecialchars($row['nama']) ?></h5>
                    <div class="mb-2"><span class="badge-new">Kategori: <?= htmlspecialchars($row['kategori']) ?></span></div>
                    <div class="mb-2">Deskripsi:<br><?= nl2br(htmlspecialchars($row['deskripsi'])) ?></div>
                    <?php if($row['peta']): ?>
                        <div class="mb-2"><div class="ratio ratio-16x9"><iframe src="<?= htmlspecialchars($row['peta']) ?>" style="border:0;" allowfullscreen loading="lazy"></iframe></div></div>
                    <?php endif; ?>
                    <?php if($row['lat'] && $row['lng']): ?>
                        <div class="mb-2">
                            <a href="https://maps.google.com/?q=<?= $row['lat'] ?>,<?= $row['lng'] ?>" target="_blank" class="btn btn-outline-primary rounded-pill" style="min-width:150px;height:44px;font-size:1.1rem;font-weight:600;padding:0 24px;">Lihat di Google Maps</a>
                        </div>
                    <?php endif; ?>
                  </div>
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