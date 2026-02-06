<?php
include_once __DIR__ . '/../includes/koneksi.php';
$sql = "SELECT * FROM galeri ORDER BY tanggal DESC, id DESC";
$res = mysqli_query($conn, $sql);
?>
<div class="container">
    <h2 class="mb-4">Galeri Kegiatan Desa</h2>
    <div class="row g-4">
        <?php $delay=1; if(mysqli_num_rows($res) > 0): ?>
            <?php while($row = mysqli_fetch_assoc($res)): ?>
                <div class="col-md-3 mb-4">
                    <div class="card card-anim delay-<?= $delay ?> h-100 shadow-sm" style="transition:box-shadow 0.2s,transform 0.2s;">
                        <?php
                        $galeri_id = $row['id'];
                        $fileq = mysqli_query($conn, "SELECT * FROM galeri_file WHERE galeri_id='$galeri_id'");
                        $f = mysqli_fetch_assoc($fileq);
                        if($f && $f['tipe'] == 'foto'): ?>
                            <div style="overflow:hidden;border-radius:1.2rem 1.2rem 0 0;">
                              <img src="assets/images/<?= htmlspecialchars($f['file']) ?>" class="card-img-top" alt="<?= htmlspecialchars($row['judul']) ?>" style="height:180px;object-fit:cover;transition:transform 0.25s;">
                            </div>
                        <?php elseif($f): ?>
                            <div style="overflow:hidden;border-radius:1.2rem 1.2rem 0 0;">
                              <video width="100%" style="height:180px;object-fit:cover;" controls class="card-img-top"><source src="assets/images/<?= htmlspecialchars($f['file']) ?>"></video>
                            </div>
                        <?php endif; ?>
                        <div class="card-body d-flex flex-column">
                            <div class="mb-1" style="font-weight:700;color:#2563eb;font-size:1.1rem;"><?= htmlspecialchars($row['judul']) ?></div>
                            <div class="mb-2 text-muted" style="font-size:0.97em;"><i class="bi bi-calendar-event"></i> <?= htmlspecialchars($row['tanggal']) ?></div>
                            <button class="btn btn-primary btn-shine rounded-pill mt-auto" style="min-width:120px;height:44px;font-size:1.1rem;font-weight:600;padding:0 24px;" data-bs-toggle="modal" data-bs-target="#detailGaleri<?= $row['id'] ?>">Detail</button>
                        </div>
                    </div>
                </div>
                <!-- Modal Detail Galeri -->
                <div class="modal fade" id="detailGaleri<?= $row['id'] ?>" tabindex="-1" aria-labelledby="detailGaleriLabel<?= $row['id'] ?>" aria-hidden="true">
                  <div class="modal-dialog modal-lg modal-dialog-centered">
                    <div class="modal-content">
                      <div class="modal-header">
                        <h5 class="modal-title" id="detailGaleriLabel<?= $row['id'] ?>">Detail Galeri: <?= htmlspecialchars($row['judul']) ?></h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                      </div>
                      <div class="modal-body">
                        <div><strong>Tanggal:</strong> <?= htmlspecialchars($row['tanggal']) ?></div>
                        <?php
                        $fileAll = mysqli_query($conn, "SELECT * FROM galeri_file WHERE galeri_id='$galeri_id'");
                        $jumlah = mysqli_num_rows($fileAll);
                        ?>
                        <?php if($jumlah > 0): ?>
                        <div id="carouselGaleri<?= $row['id'] ?>" class="carousel slide mb-3" data-bs-ride="carousel">
                          <div class="carousel-inner">
                            <?php $i=0; while($f = mysqli_fetch_assoc($fileAll)): ?>
                              <div class="carousel-item<?= $i==0?' active':'' ?>">
                                <?php if($f['tipe']=='foto'): ?>
                                  <img src="assets/images/<?= htmlspecialchars($f['file']) ?>" class="d-block w-100 rounded shadow" style="max-height:340px;object-fit:contain;" alt="...">
                                <?php else: ?>
                                  <video class="d-block w-100 rounded shadow" style="max-height:340px;object-fit:contain;" controls><source src="assets/images/<?= htmlspecialchars($f['file']) ?>"></video>
                                <?php endif; ?>
                              </div>
                            <?php $i++; endwhile; ?>
                          </div>
                          <?php if($jumlah > 1): ?>
                          <button class="carousel-control-prev" type="button" data-bs-target="#carouselGaleri<?= $row['id'] ?>" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Previous</span>
                          </button>
                          <button class="carousel-control-next" type="button" data-bs-target="#carouselGaleri<?= $row['id'] ?>" data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Next</span>
                          </button>
                          <?php endif; ?>
                        </div>
                        <?php else: ?>
                          <div class="text-muted mb-3">Belum ada file galeri.</div>
                        <?php endif; ?>
                      </div>
                    </div>
                  </div>
                </div>
            <?php $delay = $delay >= 3 ? 1 : $delay+1; endwhile; ?>
        <?php else: ?>
            <div class="col-12">
                <div class="alert alert-info">Belum ada data galeri.</div>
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