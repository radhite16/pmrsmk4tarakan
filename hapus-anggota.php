<?php
session_start();
include 'config/app.php';
include 'config/controller_anggota.php';



// Ambil ID dari URL
$id = $_GET['id'] ?? null;

if (!$id) {
    header("Location: index.php#dataanggota");
    exit;
}

// Hapus anggota
$result = delete_anggota($id);

if ($result > 0) {
    // Berhasil dihapus
    header("Location: index.php#dataanggota");
    exit;
} else {
    // Gagal dihapus
    echo "<script>
            alert('Gagal menghapus anggota!');
            window.location.href = 'index.php#dataanggota';
          </script>";
    exit;
}
?>