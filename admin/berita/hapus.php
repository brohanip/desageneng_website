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

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    
    try {
        // Cek apakah data berita ada
        $check_berita = mysqli_query($conn, "SELECT id FROM berita WHERE id=$id");
        if (!$check_berita || mysqli_num_rows($check_berita) == 0) {
            header('Location: index.php?error=Data tidak ditemukan');
            exit;
        }
        
        // Hapus semua gambar terkait di berita_gambar
        $gambarq = mysqli_query($conn, "SELECT gambar FROM berita_gambar WHERE berita_id=$id");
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
        
        mysqli_query($conn, "DELETE FROM berita_gambar WHERE berita_id=$id");
        
        // Hapus data utama
        $delete_berita = mysqli_query($conn, "DELETE FROM berita WHERE id=$id");
        if (!$delete_berita) {
            error_log("Error menghapus data berita: " . mysqli_error($conn));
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