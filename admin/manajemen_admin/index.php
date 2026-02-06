<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: ../login.php');
    exit;
}
include '../../includes/koneksi.php';
$msg = '';
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
// Tambah admin
if (isset($_POST['tambah'])) {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    if ($username && $password) {
        $cek = mysqli_query($conn, "SELECT * FROM admin WHERE username='".mysqli_real_escape_string($conn,$username)."'");
        if (mysqli_num_rows($cek) == 0) {
            $q = mysqli_query($conn, "INSERT INTO admin (username, password) VALUES ('".mysqli_real_escape_string($conn,$username)."', MD5('".mysqli_real_escape_string($conn,$password)."'))");
            $msg = $q ? 'Admin berhasil ditambah.' : 'Gagal menambah admin!';
        } else {
            $msg = 'Username sudah digunakan!';
        }
    } else {
        $msg = 'Username dan password wajib diisi!';
    }
}
// Edit admin
if (isset($_POST['edit'])) {
    $id = intval($_POST['id']);
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $set = "username='".mysqli_real_escape_string($conn,$username)."'";
    if ($password) {
        $set .= ", password=MD5('".mysqli_real_escape_string($conn,$password)."')";
    }
    $q = mysqli_query($conn, "UPDATE admin SET $set WHERE id=$id");
    $msg = $q ? 'Admin berhasil diupdate.' : 'Gagal update admin!';
    if ($_SESSION['admin'] == $_POST['old_username'] && $username != $_POST['old_username']) {
        $_SESSION['admin'] = $username;
    }
}
// Hapus admin
if (isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']);
    $cek = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM admin WHERE id=$id"));
    if ($cek && $cek['username'] != $_SESSION['admin']) {
        mysqli_query($conn, "DELETE FROM admin WHERE id=$id");
        $msg = 'Admin berhasil dihapus.';
    } else {
        $msg = 'Tidak bisa menghapus akun sendiri!';
    }
}
$where = $search ? "WHERE username LIKE '%".mysqli_real_escape_string($conn,$search)."%'" : '';
$admins = mysqli_query($conn, "SELECT * FROM admin $where ORDER BY id");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4" style="max-width:700px;">
    <h2 class="mb-4">Manajemen Admin</h2>
    <?php if($msg): ?><div class="alert alert-info"><?= $msg ?></div><?php endif; ?>
    <form class="mb-3 d-flex" method="get" action="">
        <input type="text" name="search" class="form-control me-2" placeholder="Cari username admin..." value="<?= htmlspecialchars($search) ?>">
        <button class="btn btn-outline-primary" type="submit">Cari</button>
        <?php if($search): ?><a href="index.php" class="btn btn-outline-secondary ms-2">Reset</a><?php endif; ?>
    </form>
    <button class="btn btn-success mb-3" data-bs-toggle="modal" data-bs-target="#modalTambah">+ Tambah Admin</button>
    <div class="table-responsive">
        <table class="table table-bordered">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Username</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php $no=1; while($a = mysqli_fetch_assoc($admins)): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($a['username']) ?></td>
                    <td>
                        <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#modalEdit<?= $a['id'] ?>">Edit</button>
                        <?php if($a['username'] != $_SESSION['admin']): ?>
                        <a href="?hapus=<?= $a['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus admin ini?')">Hapus</a>
                        <?php endif; ?>
                    </td>
                </tr>
                <!-- Modal Edit Admin -->
                <div class="modal fade" id="modalEdit<?= $a['id'] ?>" tabindex="-1" aria-labelledby="modalEditLabel<?= $a['id'] ?>" aria-hidden="true">
                  <div class="modal-dialog">
                    <div class="modal-content">
                      <form method="post">
                        <div class="modal-header">
                          <h5 class="modal-title" id="modalEditLabel<?= $a['id'] ?>">Edit Admin</h5>
                          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                          <input type="hidden" name="id" value="<?= $a['id'] ?>">
                          <input type="hidden" name="old_username" value="<?= htmlspecialchars($a['username']) ?>">
                          <div class="mb-3">
                            <label>Username</label>
                            <input type="text" name="username" class="form-control" value="<?= htmlspecialchars($a['username']) ?>" required>
                          </div>
                          <div class="mb-3">
                            <label>Password Baru (kosongkan jika tidak ingin ganti)</label>
                            <input type="password" name="password" class="form-control">
                          </div>
                        </div>
                        <div class="modal-footer">
                          <button type="submit" name="edit" class="btn btn-primary">Simpan</button>
                        </div>
                      </form>
                    </div>
                  </div>
                </div>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
    <!-- Modal Tambah Admin -->
    <div class="modal fade" id="modalTambah" tabindex="-1" aria-labelledby="modalTambahLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <form method="post">
            <div class="modal-header">
              <h5 class="modal-title" id="modalTambahLabel">Tambah Admin</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <div class="mb-3">
                <label>Username</label>
                <input type="text" name="username" class="form-control" required>
              </div>
              <div class="mb-3">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
              </div>
            </div>
            <div class="modal-footer">
              <button type="submit" name="tambah" class="btn btn-success">Tambah</button>
            </div>
          </form>
        </div>
      </div>
    </div>
    <a href="../dashboard.php" class="btn btn-secondary mt-3">Kembali ke Dashboard</a>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 