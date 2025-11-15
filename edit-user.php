<?php
include 'config/database.php';
include 'config/controller_akun.php';
include 'layout/header.php';


// Pastikan ada ID
if (!isset($_GET['id'])) {
    echo "<script>alert('ID akun tidak ditemukan!'); window.location='index.php#dataakun';</script>";
    exit;
}
// Cek apakah sudah login
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {

    echo '
    <!DOCTYPE html>
    <html lang="id">
    <head>
        <meta charset="UTF-8">
        <title>Akses Ditolak</title>

        <!-- Bootstrap -->
        <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">

        <!-- Auto redirect ke login setelah 2.8 detik -->
        <meta http-equiv="refresh" content="2.8;url=login.php">

        <style>
            body {
                height: 100vh;
                display: flex;
                justify-content: center;
                align-items: center;
                font-family: "Segoe UI", sans-serif;
                color: #fff;
            }
            header {
                display: none;
            }
            .alert-card {
                background: #ffffff;
                padding: 25px 30px;
                border-radius: 15px;
                box-shadow: 0 10px 25px rgba(0,0,0,0.2);
                max-width: 420px;
                width: 90%;
                text-align: center;
                animation: fadeIn 0.7s ease-out;
            }
            @keyframes fadeIn {
                from { opacity: 0; transform: translateY(20px); }
                to { opacity: 1; transform: translateY(0); }
            }
            .alert-title {
                font-size: 24px;
                font-weight: bold;
                color: #d9534f;
            }
            .alert-text {
                font-size: 16px;
                color: #555;
                margin-top: 8px;
            }
            .redirect-text {
                font-size: 14px;
                margin-top: 12px;
                color: #777;
            }
        </style>

    </head>
    <body>

        <div class="alert-card">
            <div class="alert-title">Akses Ditolak</div>
            <div class="alert-text">Anda wajib login untuk membuka halaman ini.</div>
            <div class="redirect-text">Mengalihkan ke halaman login...</div>
        </div>

    </body>
    </html>
    ';

    exit;
}
$id = $_GET['id'];

// Ambil data user melalui controller
$user = get_user_by_id($id);

if (!$user) {
    echo "<script>alert('Data akun tidak ditemukan!'); window.location='index.php#dataakun';</script>";
    exit;
}

// Jika tombol Update ditekan
if (isset($_POST['update'])) {

    $data = [
        'nama_lengkap' => $_POST['nama_lengkap'],
        'username'     => $_POST['username'],
        'password'     => $_POST['password'], // boleh kosong
        'role'         => $_POST['role']
    ];

    $update = update_user($id, $data);

    if ($update > 0) {
        echo "<script>alert('Akun berhasil diperbarui!'); window.location='index.php#dataakun';</script>";
    } else {
        echo "<script>alert('Tidak ada perubahan atau terjadi kesalahan!');</script>";
    }
}
?>
<body style="min-height: 100vh; background-color: #f8f9fa; padding-top: 80px;">
    <div class="container mt-5 mb-5" style="max-width: auto;">
    <div class="card shadow mt-5">
        <div class="card-header bg-primary text-white">
            <h4>Edit Akun</h4>
        </div>

        <div class="card-body">

            <form method="POST">

                <div class="mb-3">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" class="form-control"
                           value="<?= $user['nama_lengkap']; ?>" required>
                </div>

                <div class="mb-3">
                    <label>Username</label>
                    <input type="text" name="username" class="form-control"
                           value="<?= $user['username']; ?>" required>
                </div>

                <div class="mb-3">
                    <label>Password Baru (Opsional)</label>
                    <input type="password" name="password" class="form-control"
                           placeholder="Kosongkan jika tidak diganti">
                </div>

                <div class="mb-3">
                    <label>Role</label>
                    <select name="role" class="form-select" required>
                        <option value="admin"   <?= ($user['role'] == 'admin') ? 'selected' : '' ?>>Admin</option>
                        <option value="petugas" <?= ($user['role'] == 'petugas') ? 'selected' : '' ?>>Petugas</option>
                    </select>
                </div>

                <button type="submit" name="update" class="btn btn-success">Update Akun</button>
                <a href="index.php#dataakun" class="btn btn-secondary">Kembali</a>

            </form>

        </div>
    </div>
</div>
</body>


<?php include 'layout/footer.php'; ?>
