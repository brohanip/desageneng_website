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
        // Cek apakah data galeri ada
        $check_galeri = mysqli_query($conn, "SELECT id FROM galeri WHERE id=$id");
        if (!$check_galeri || mysqli_num_rows($check_galeri) == 0) {
            header('Location: index.php?error=Data tidak ditemukan');
            exit;
        }
        
        // Hapus semua file terkait di galeri_file
        $fileq = mysqli_query($conn, "SELECT file FROM galeri_file WHERE galeri_id=$id");
        if ($fileq) {
            while($f = mysqli_fetch_assoc($fileq)) {
                // Coba beberapa path yang mungkin
                $paths = [
                    '../../assets/images/' . $f['file'],
                    '../assets/images/' . $f['file'],
                    'assets/images/' . $f['file'],
                    $_SERVER['DOCUMENT_ROOT'] . '/assets/images/' . $f['file'],
                    dirname(__FILE__) . '/../../assets/images/' . $f['file']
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
                    error_log("File tidak ditemukan di semua path: " . $f['file']);
                }
            }
        }
        
        mysqli_query($conn, "DELETE FROM galeri_file WHERE galeri_id=$id");
        
        // Hapus data utama
        $delete_galeri = mysqli_query($conn, "DELETE FROM galeri WHERE id=$id");
        if (!$delete_galeri) {
            error_log("Error menghapus data galeri: " . mysqli_error($conn));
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