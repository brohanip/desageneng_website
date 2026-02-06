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
        // Cek apakah data struktur ada
        $check_struktur = mysqli_query($conn, "SELECT id, foto FROM struktur_desa WHERE id=$id");
        if (!$check_struktur || mysqli_num_rows($check_struktur) == 0) {
            header('Location: index.php?error=Data tidak ditemukan');
            exit;
        }
        
        $row = mysqli_fetch_assoc($check_struktur);
        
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
        $delete_struktur = mysqli_query($conn, "DELETE FROM struktur_desa WHERE id=$id");
        if (!$delete_struktur) {
            error_log("Error menghapus data struktur: " . mysqli_error($conn));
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