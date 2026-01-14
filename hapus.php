<?php
include 'database.php';

// Ambil ID dari parameter URL
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id > 0) {
    // Query untuk menghapus data
    $query = "DELETE FROM destinasi_wisata WHERE id = $id";
    
    if (mysqli_query($conn, $query)) {
        // Redirect ke halaman utama dengan pesan sukses
        header("Location: index.php?message=Data berhasil dihapus");
    } else {
        // Redirect ke halaman utama dengan pesan error
        header("Location: index.php?error=Gagal menghapus data");
    }
} else {
    // Redirect ke halaman utama jika ID tidak valid
    header("Location: index.php");
}

// Tutup koneksi database
mysqli_close($conn);
exit();
?>