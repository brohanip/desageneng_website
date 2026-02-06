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
    // Cek apakah data fasilitas ada
    $check_fasilitas = mysqli_query($conn, "SELECT id, gambar FROM fasilitas WHERE id=$id");
    if (!$check_fasilitas || mysqli_num_rows($check_fasilitas) == 0) {
        header('Location: index.php?error=Data tidak ditemukan');
        exit;
    }
    
    $row = mysqli_fetch_assoc($check_fasilitas);
    
    // Hapus file gambar jika ada
    if ($row['gambar']) {
        // Coba beberapa path yang mungkin
        $paths = [
            '../../assets/images/' . $row['gambar'],
            '../assets/images/' . $row['gambar'],
            'assets/images/' . $row['gambar'],
            $_SERVER['DOCUMENT_ROOT'] . '/assets/images/' . $row['gambar'],
            dirname(__FILE__) . '/../../assets/images/' . $row['gambar']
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
            error_log("File tidak ditemukan di semua path: " . $row['gambar']);
        }
    }
    
    // Hapus data dari database
    $delete_fasilitas = mysqli_query($conn, "DELETE FROM fasilitas WHERE id=$id");
    if (!$delete_fasilitas) {
        error_log("Error menghapus data fasilitas: " . mysqli_error($conn));
        header('Location: index.php?error=Gagal menghapus data');
        exit;
    }
    
    header('Location: index.php?success=Data berhasil dihapus');
    
} catch (Exception $e) {
    error_log("Error dalam hapus.php: " . $e->getMessage());
    header('Location: index.php?error=Terjadi kesalahan sistem');
}

exit; 