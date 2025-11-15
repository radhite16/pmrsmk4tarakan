<?php
session_start();
include 'config/app.php';
include 'config/controller_kompetisi.php';



// Ambil ID dari URL
$id = $_GET['id'] ?? null;

if (!$id) {
    header("Location: index.php#datakompetisi");
    exit;
}

// Hapus kompetisi
$result = delete_kompetisi($id);

if ($result > 0) {
    // Berhasil dihapus
    header("Location: index.php#datakompetisi");
    exit;
} else {
    // Gagal dihapus
    echo "<script>
            alert('Gagal menghapus kompetisi!');
            window.location.href = 'index.php#datakompetisi';
          </script>";
    exit;
}
?>