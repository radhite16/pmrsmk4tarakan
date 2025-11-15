    <?php
    include 'config/app.php';
    include 'config/controller_akun.php';
    include 'layout/header.php';

    // Cek role → hanya admin boleh tambah akun
    session_start();
    if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
        header("Location: index.php");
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


    $pesan = "";

    if (isset($_POST['submit'])) {
        $data = [
            'username'      => $_POST['username'],
            'password'      => $_POST['password'],
            'role'          => $_POST['role'],
            'nama_lengkap'  => $_POST['nama_lengkap']
        ];

        $result = create_user($data);

        if ($result > 0) {
            header("Location: index.php#dataakun");
            exit;
        } else {
            $pesan = "Gagal menambahkan akun!";
        }
    }
    ?>

    <!DOCTYPE html>
    <html lang="id">
    <head>
        <meta charset="UTF-8">
        <title>Tambah Akun</title>
        <link rel="stylesheet" href="assets/vendor/bootstrap/css/bootstrap.min.css">
    </head>
    <body class="bg-light" style="minheight: 100vh; padding-top: 80px;">

    <div class="container mt-5 mb-5">
        <div class="card shadow-lg">
            <div class="card-header bg-warning">
                <h4 class="text-white mb-0">Tambah Akun Pengguna</h4>
            </div>

            <div class="card-body">

                <?php if ($pesan != ""): ?>
                    <div class="alert alert-danger"><?= $pesan; ?></div>
                <?php endif; ?>

                <form action="" method="POST">

                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" name="username" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="text" name="password" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="nama_lengkap" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Role</label>
                        <select name="role" class="form-select" required>
                            <option value="admin">Admin</option>
                            <option value="petugas">Petugas</option>
                        </select>
                    </div>

                    <button type="submit" name="submit" class="btn btn-warning">
                        <i class="bi bi-person-plus"></i> Simpan Akun
                    </button>
                    <a href="index.php#dataakun" class="btn btn-secondary">Kembali</a>

                </form>

            </div>
        </div>
    </div>

    </body>
    </html>
    <?php
    include 'layout/footer.php';
    ?>