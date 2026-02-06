<?php
include_once __DIR__ . '/../includes/koneksi.php';
$sql = "SELECT * FROM berita ORDER BY tanggal DESC, id DESC";
$res = mysqli_query($conn, $sql);
?>
<div class="container">
    <h2 class="mb-4">Berita & Pengumuman Desa</h2>
    <div class="row g-4">
        <?php $delay=1; if(mysqli_num_rows($res) > 0): ?>
            <?php while($row = mysqli_fetch_assoc($res)): ?>
                <div class="col-md-4 mb-4">
                    <div class="card card-anim delay-<?= $delay ?> h-100 shadow-sm" style="transition:box-shadow 0.2s,transform 0.2s;">
                        <?php
                        $berita_id = $row['id'];
                        $gambarq = mysqli_query($conn, "SELECT gambar FROM berita_gambar WHERE berita_id='$berita_id' LIMIT 1");
                        $g = mysqli_fetch_assoc($gambarq);
                        if($g): ?>
                            <div style="overflow:hidden;border-radius:1.2rem 1.2rem 0 0;">
                              <img src="assets/images/<?= htmlspecialchars($g['gambar']) ?>" class="card-img-top" alt="<?= htmlspecialchars($row['judul']) ?>" style="height:180px;object-fit:cover;transition:transform 0.25s;">
                            </div>
                        <?php endif; ?>
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title" style="font-weight:700;color:#2563eb;min-height:48px;"><?= htmlspecialchars($row['judul']) ?></h5>
                            <div class="mb-2 text-muted" style="font-size:0.97em;"><i class="bi bi-calendar-event"></i> <?= htmlspecialchars($row['tanggal']) ?></div>
                            <p class="card-text mb-2" style="flex:1;min-height:60px;"><?= nl2br(htmlspecialchars(mb_strimwidth($row['isi'], 0, 120, '...'))) ?></p>
                            <button class="btn btn-primary btn-shine rounded-pill mt-auto" style="min-width:150px;height:44px;font-size:1.1rem;font-weight:600;padding:0 24px;" data-bs-toggle="modal" data-bs-target="#detailBerita<?= $row['id'] ?>">Detail</button>
                        </div>
                    </div>
                </div>
                <!-- Modal Detail Berita -->
                <div class="modal fade" id="detailBerita<?= $row['id'] ?>" tabindex="-1" aria-labelledby="detailBeritaLabel<?= $row['id'] ?>" aria-hidden="true">
                  <div class="modal-dialog modal-lg modal-dialog-centered">
                    <div class="modal-content">
                      <div class="modal-header">
                        <h5 class="modal-title" id="detailBeritaLabel<?= $row['id'] ?>">Detail Berita: <?= htmlspecialchars($row['judul']) ?></h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                      </div>
                      <div class="modal-body">
                        <div><strong>Tanggal:</strong> <?= htmlspecialchars($row['tanggal']) ?></div>
                        <?php
                        $gambarAll = mysqli_query($conn, "SELECT gambar FROM berita_gambar WHERE berita_id='$berita_id'");
                        $jumlah = mysqli_num_rows($gambarAll);
                        ?>
                        <?php if($jumlah > 0): ?>
                        <div id="carouselBerita<?= $row['id'] ?>" class="carousel slide mb-3" data-bs-ride="carousel">
                          <div class="carousel-inner">
                            <?php $i=0; while($g = mysqli_fetch_assoc($gambarAll)): ?>
                              <div class="carousel-item<?= $i==0?' active':'' ?>">
                                <img src="assets/images/<?= htmlspecialchars($g['gambar']) ?>" class="d-block w-100 rounded shadow" style="max-height:340px;object-fit:contain;" alt="...">
                              </div>
                            <?php $i++; endwhile; ?>
                          </div>
                          <?php if($jumlah > 1): ?>
                          <button class="carousel-control-prev" type="button" data-bs-target="#carouselBerita<?= $row['id'] ?>" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Previous</span>
                          </button>
                          <button class="carousel-control-next" type="button" data-bs-target="#carouselBerita<?= $row['id'] ?>" data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Next</span>
                          </button>
                          <?php endif; ?>
                        </div>
                        <?php else: ?>
                          <div class="text-muted mb-3">Belum ada gambar berita.</div>
                        <?php endif; ?>
                        <div>
                          <strong>Judul:</strong> <?= htmlspecialchars($row['judul']) ?><br>
                          <strong>Isi:</strong><br>
                          <?= nl2br(htmlspecialchars($row['isi'])) ?>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
            <?php $delay = $delay >= 3 ? 1 : $delay+1; endwhile; ?>
        <?php else: ?>
            <div class="col-12">
                <div class="alert alert-info">Belum ada berita.</div>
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