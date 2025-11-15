<?php
include 'config/database.php';
include 'config/controller_akun.php';

// Pastikan ID tersedia
if (!isset($_GET['id'])) {
    echo "<script>
            alert('ID akun tidak ditemukan!');
            window.location='index.php#dataakun';
          </script>";
    exit;
}

$id = $_GET['id'];

// Proses hapus akun
$delete = delete_user($id);

if ($delete > 0) {
    echo "<script>
            alert('Akun berhasil dihapus!');
            window.location='index.php#dataakun';
          </script>";
} else {
    echo "<script>
            alert('Akun gagal dihapus atau ID tidak ditemukan!');
            window.location='index.php#dataakun';
          </script>";
}
exit;
?>
