<?php
include_once __DIR__ . '/../includes/koneksi.php';
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$where = $search ? "WHERE nama LIKE '%".mysqli_real_escape_string($conn,$search)."%' OR deskripsi LIKE '%".mysqli_real_escape_string($conn,$search)."%'" : '';
$sql = "SELECT * FROM umkm $where ORDER BY id DESC";
$res = mysqli_query($conn, $sql);
?>
<div class="container">
    <h2 class="mb-4">Katalog UMKM Desa Geneng</h2>
    <form class="mb-4 d-flex" method="get" action="">
        <input type="hidden" name="page" value="umkm">
        <input type="text" name="search" class="form-control me-2" placeholder="Cari UMKM..." value="<?= htmlspecialchars($search) ?>">
        <button class="btn btn-outline-primary" type="submit">Cari</button>
        <?php if($search): ?><a href="?page=umkm" class="btn btn-outline-secondary ms-2">Reset</a><?php endif; ?>
    </form>
    <div class="row">
        <?php if(mysqli_num_rows($res) > 0): ?>
            <?php $delay=1; while($row = mysqli_fetch_assoc($res)): ?>
                <div class="col-md-4 mb-4">
                    <div class="card card-anim delay-<?= $delay ?> h-100 shadow-sm" style="transition:box-shadow 0.2s,transform 0.2s;">
                        <?php
                        $umkm_id = $row['id'];
                        $gambarq = mysqli_query($conn, "SELECT gambar FROM umkm_gambar WHERE umkm_id='$umkm_id' LIMIT 1");
                        $g = mysqli_fetch_assoc($gambarq);
                        if($g): ?>
                            <div style="overflow:hidden;border-radius:1.2rem 1.2rem 0 0;">
                              <img src="assets/images/<?= htmlspecialchars($g['gambar']) ?>" class="card-img-top" alt="<?= htmlspecialchars($row['nama']) ?>" style="height:200px;object-fit:cover;transition:transform 0.25s;">
                            </div>
                        <?php endif; ?>
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title" style="font-weight:700;color:#2563eb;"><?= htmlspecialchars($row['nama']) ?></h5>
                            <p class="card-text" style="flex:1;min-height:60px;"><?= nl2br(htmlspecialchars($row['deskripsi'])) ?></p>
                            <p class="mb-0"><small class="text-muted">Kontak: <?= htmlspecialchars($row['kontak']) ?></small></p>
                            <button class="btn btn-primary btn-shine btn-sm mt-3 align-self-start" data-bs-toggle="modal" data-bs-target="#detailUMKM<?= $row['id'] ?>">Detail</button>
                        </div>
                    </div>
                </div>
                <!-- Modal Detail UMKM -->
                <div class="modal fade" id="detailUMKM<?= $row['id'] ?>" tabindex="-1" aria-labelledby="detailUMKMLabel<?= $row['id'] ?>" aria-hidden="true">
                  <div class="modal-dialog modal-lg modal-dialog-centered">
                    <div class="modal-content">
                      <div class="modal-header">
                        <h5 class="modal-title" id="detailUMKMLabel<?= $row['id'] ?>">Detail UMKM: <?= htmlspecialchars($row['nama']) ?></h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                      </div>
                      <div class="modal-body">
                        <?php
                        $gambarAll = mysqli_query($conn, "SELECT gambar FROM umkm_gambar WHERE umkm_id='$umkm_id'");
                        $jumlah = mysqli_num_rows($gambarAll);
                        ?>
                        <?php if($jumlah > 0): ?>
                        <div id="carouselUMKM<?= $row['id'] ?>" class="carousel slide mb-3" data-bs-ride="carousel">
                          <div class="carousel-inner">
                            <?php $i=0; while($g = mysqli_fetch_assoc($gambarAll)): ?>
                              <div class="carousel-item<?= $i==0?' active':'' ?>">
                                <img src="assets/images/<?= htmlspecialchars($g['gambar']) ?>" class="d-block w-100 rounded shadow" style="max-height:340px;object-fit:contain;" alt="...">
                              </div>
                            <?php $i++; endwhile; ?>
                          </div>
                          <?php if($jumlah > 1): ?>
                          <button class="carousel-control-prev" type="button" data-bs-target="#carouselUMKM<?= $row['id'] ?>" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Previous</span>
                          </button>
                          <button class="carousel-control-next" type="button" data-bs-target="#carouselUMKM<?= $row['id'] ?>" data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Next</span>
                          </button>
                          <?php endif; ?>
                        </div>
                        <?php else: ?>
                          <div class="text-muted mb-3">Belum ada gambar UMKM.</div>
                        <?php endif; ?>
                        <div>
                          <strong>Nama:</strong> <?= htmlspecialchars($row['nama']) ?><br>
                          <strong>Deskripsi:</strong><br>
                          <?= nl2br(htmlspecialchars($row['deskripsi'])) ?><br>
                          <strong>Kontak:</strong> <?= htmlspecialchars($row['kontak']) ?>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
            <?php $delay = $delay >= 3 ? 1 : $delay+1; endwhile; ?>
        <?php else: ?>
            <div class="col-12">
                <div class="alert alert-info">Data UMKM tidak ditemukan.</div>
            </div>
        <?php endif; ?>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<style>
.carousel-control-prev-icon, .carousel-control-next-icon {
    background-color: rgba(0,0,0,0.7);
    border-radius: 50%;
    width: 2.5rem;
    height: 2.5rem;
    background-size: 60% 60%;
}
.carousel-control-prev, .carousel-control-next {
    width: 5%;
}
</style> 