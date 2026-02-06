<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: ../login.php');
    exit;
}

// Include koneksi dengan error handling
if (!include '../../includes/koneksi.php') {
    die('Error: Tidak dapat memuat file koneksi');
}

// Cek koneksi database
if (!$conn) {
    die('Error: Koneksi database gagal');
}

if (!isset($_GET['id'])) {
    header('Location: index.php?error=ID tidak valid');
    exit;
}

$id = intval($_GET['id']);

try {
    // Cek apakah data fasilitas pendidikan ada
    $check_faspendidikan = mysqli_query($conn, "SELECT id, foto FROM fasilitas_pendidikan WHERE id=$id");
    if (!$check_faspendidikan || mysqli_num_rows($check_faspendidikan) == 0) {
        header('Location: index.php?error=Data tidak ditemukan');
        exit;
    }
    
    $row = mysqli_fetch_assoc($check_faspendidikan);
    
    // Hapus file foto jika ada
    if ($row['foto']) {
        // Coba beberapa path yang mungkin
        $paths = [
            '../../assets/images/' . $row['foto'],
            '../assets/images/' . $row['foto'],
            'assets/images/' . $row['foto'],
            $_SERVER['DOCUMENT_ROOT'] . '/assets/images/' . $row['foto'],
            dirname(__FILE__) . '/../../assets/images/' . $row['foto']
        ];
        
        $file_deleted = false;
        foreach($paths as $file_path) {
            if (file_exists($file_path)) {
                if (unlink($file_path)) {
                    error_log("Berhasil menghapus file: " . $file_path);
                    $file_deleted = true;
                    break;
                } else {
                    error_log("Gagal menghapus file: " . $file_path);
                }
            }
        }
        
        if (!$file_deleted) {
            error_log("File tidak ditemukan di semua path: " . $row['foto']);
        }
    }
    
    // Hapus data dari database
    $delete_faspendidikan = mysqli_query($conn, "DELETE FROM fasilitas_pendidikan WHERE id=$id");
    if (!$delete_faspendidikan) {
        error_log("Error menghapus data fasilitas pendidikan: " . mysqli_error($conn));
        header('Location: index.php?error=Gagal menghapus data');
        exit;
    }
    
    header('Location: index.php?success=Data berhasil dihapus');
    
} catch (Exception $e) {
    error_log("Error dalam hapus.php: " . $e->getMessage());
    header('Location: index.php?error=Terjadi kesalahan sistem');
}

exit; 