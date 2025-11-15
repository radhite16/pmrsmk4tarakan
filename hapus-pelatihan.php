<?php
session_start();
include 'config/app.php';
include 'config/controller_pelatihan.php';



// Ambil ID dari URL
$id = $_GET['id'] ?? null;

if (!$id) {
    header("Location: index.php#datapelatihan");
    exit;
}

// Hapus pelatihan
$result = delete_pelatihan($id);

if ($result > 0) {
    // Berhasil dihapus
    header("Location: index.php#datapelatihan");
    exit;
} else {
    // Gagal dihapus
    echo "<script>
            alert('Gagal menghapus pelatihan!');
            window.location.href = 'index.php#datapelatihan';
          </script>";
    exit;
}
?>