<?php
include_once __DIR__ . '/../includes/koneksi.php';
$profil = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM profil LIMIT 1"));
$alamat = $email = $telepon = '';
if (!empty($profil['kontak'])) {
    $lines = explode("\n", $profil['kontak']);
    $alamat = isset($lines[0]) ? trim(str_replace('Alamat:', '', $lines[0])) : '';
    $email = isset($lines[1]) ? trim(str_replace('Email:', '', $lines[1])) : '';
    $telepon = isset($lines[2]) ? trim(str_replace('Telepon:', '', $lines[2])) : '';
}
?>
<div class="container py-4">
    <h2 class="mb-4">Kontak Desa Geneng</h2>
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="bg-white rounded shadow p-4 mb-4">
                <div class="mb-2"><strong>Alamat:</strong> <?= htmlspecialchars($alamat) ?></div>
                <div class="mb-2"><strong>Email:</strong> <?= htmlspecialchars($email) ?></div>
                <div class="mb-2"><strong>Telepon:</strong> <?= htmlspecialchars($telepon) ?></div>
                <?php if($telepon): ?>
                <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', $telepon) ?>" target="_blank" class="btn btn-success mt-3">WhatsApp</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div> 