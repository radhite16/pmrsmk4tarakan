<?php
include 'config/app.php';
include 'config/controller_anggota.php';
include 'layout/header.php';


session_start();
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
// Ambil ID dari URL
$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: index.php#dataanggota");
    exit;
}

// Ambil data anggota berdasarkan ID
$anggota = get_anggota_by_id($id);
if (!$anggota) {
    header("Location: index.php#dataanggota");
    exit;
}

$pesan = "";

if (isset($_POST['submit'])) {
    $data = [
        'nama'          => $_POST['nama'],
        'jenis_kelamin' => $_POST['jenis_kelamin'],
        'kelas'         => $_POST['kelas'],
        'tanggal_lahir' => $_POST['tanggal_lahir'],
        'alamat_rumah'  => $_POST['alamat_rumah'],
        'nomor_telpon'  => $_POST['nomor_telpon']
    ];

    $result = update_anggota($id, $data);

    if ($result >= 0) {
        header("Location: index.php#dataanggota");
        exit;
    } else {
        $pesan = "Gagal mengupdate anggota!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Anggota PMR</title>
    <link rel="stylesheet" href="assets/vendor/bootstrap/css/bootstrap.min.css">
</head>
<body class="bg-light" style="min-height: 100vh; padding-top: 80px;">

<div class="container mt-5 mb-5">
    <div class="card shadow-lg">
        <div class="card-header bg-warning">
            <h4 class="text-white mb-0">Edit Anggota PMR</h4>
        </div>

        <div class="card-body">

            <?php if ($pesan != ""): ?>
                <div class="alert alert-danger"><?= $pesan; ?></div>
            <?php endif; ?>

            <form action="" method="POST">

                <div class="mb-3">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($anggota['nama']); ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jenis Kelamin</label>
                    <select name="jenis_kelamin" class="form-select" required>
                        <option value="">-- Pilih Jenis Kelamin --</option>
                        <option value="Laki-laki" <?= ($anggota['jenis_kelamin'] == 'Laki-laki') ? 'selected' : ''; ?>>Laki-laki</option>
                        <option value="Perempuan" <?= ($anggota['jenis_kelamin'] == 'Perempuan') ? 'selected' : ''; ?>>Perempuan</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Kelas</label>
                    <select name="kelas" class="form-select" required>
                        <option value="">-- Pilih Kelas --</option>
                        <option value="10" <?= ($anggota['kelas'] == 10) ? 'selected' : ''; ?>>10</option>
                        <option value="11" <?= ($anggota['kelas'] == 11) ? 'selected' : ''; ?>>11</option>
                        <option value="12" <?= ($anggota['kelas'] == 12) ? 'selected' : ''; ?>>12</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir" class="form-control" value="<?= htmlspecialchars($anggota['tanggal_lahir']); ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Alamat Rumah</label>
                    <textarea name="alamat_rumah" class="form-control" rows="3" required><?= htmlspecialchars($anggota['alamat_rumah']); ?></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nomor Telepon</label>
                    <input type="text" name="nomor_telpon" class="form-control" value="<?= htmlspecialchars($anggota['nomor_telpon']); ?>" placeholder="Contoh: 081234567890" required>
                </div>

                <button type="submit" name="submit" class="btn btn-warning">
                    <i class="bi bi-pencil-square"></i> Update Anggota
                </button>
                <a href="index.php#dataanggota" class="btn btn-secondary">Kembali</a>

            </form>

        </div>
    </div>
</div>

</body>
</html>
<?php
include 'layout/footer.php';
?>