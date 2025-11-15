<?php
session_start();

// Hapus semua session
session_unset();
session_destroy();

// Arahkan ke halaman login
echo "<script>
        alert('Anda berhasil logout!');
        window.location = 'login.php';
      </script>";
exit;
