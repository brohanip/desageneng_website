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

// Enable error reporting untuk debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    
    try {
        // Cek apakah data UMKM ada
        $check_umkm = mysqli_query($conn, "SELECT id FROM umkm WHERE id=$id");
        if (!$check_umkm || mysqli_num_rows($check_umkm) == 0) {
            header('Location: index.php?error=Data tidak ditemukan');
            exit;
        }
        
        // Hapus semua gambar terkait di umkm_gambar
        $gambarq = mysqli_query($conn, "SELECT gambar FROM umkm_gambar WHERE umkm_id=$id");
        if ($gambarq) {
            while($g = mysqli_fetch_assoc($gambarq)) {
                // Coba beberapa path yang mungkin
                $paths = [
                    '../../assets/images/' . $g['gambar'],
                    '../assets/images/' . $g['gambar'],
                    'assets/images/' . $g['gambar'],
                    $_SERVER['DOCUMENT_ROOT'] . '/assets/images/' . $g['gambar'],
                    dirname(__FILE__) . '/../../assets/images/' . $g['gambar']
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
                    error_log("File tidak ditemukan di semua path: " . $g['gambar']);
                }
            }
        }
        
        // Hapus data dari tabel umkm_gambar
        $delete_gambar = mysqli_query($conn, "DELETE FROM umkm_gambar WHERE umkm_id=$id");
        if (!$delete_gambar) {
            error_log("Error menghapus data umkm_gambar: " . mysqli_error($conn));
        }
        
        // Hapus data utama dari tabel umkm
        $delete_umkm = mysqli_query($conn, "DELETE FROM umkm WHERE id=$id");
        if (!$delete_umkm) {
            error_log("Error menghapus data umkm: " . mysqli_error($conn));
            header('Location: index.php?error=Gagal menghapus data');
            exit;
        }
        
        header('Location: index.php?success=Data berhasil dihapus');
        
    } catch (Exception $e) {
        error_log("Error dalam hapus.php: " . $e->getMessage());
        header('Location: index.php?error=Terjadi kesalahan sistem');
    }
} else {
    header('Location: index.php?error=ID tidak valid');
}

exit; 