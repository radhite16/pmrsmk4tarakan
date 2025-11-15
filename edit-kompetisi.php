<?php
include 'config/app.php';
include 'config/controller_kompetisi.php';
include 'config/controller_anggota.php'; // untuk dropdown anggota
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
    header("Location: index.php#datakompetisi");
    exit;
}

// Ambil data kompetisi berdasarkan ID
$kompetisi = get_kompetisi_by_id($id);
if (!$kompetisi) {
    header("Location: index.php#datakompetisi");
    exit;
}

// Ambil semua anggota untuk dropdown
$list_anggota = get_all_anggota();

$pesan = "";

if (isset($_POST['submit'])) {
    $data = [
        'nama_anggota'          => $_POST['nama_anggota'],
        'nama_kompetisi'        => $_POST['nama_kompetisi'],
        'tahun_kompetisi'       => $_POST['tahun_kompetisi'],
        'prestasi_yang_digapai' => $_POST['prestasi_yang_digapai']
    ];

    $result = update_kompetisi($id, $data);

    if ($result >= 0) {
        header("Location: index.php#datakompetisi");
        exit;
    } else {
        $pesan = "Gagal mengupdate kompetisi!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Kompetisi & Prestasi</title>
    <link rel="stylesheet" href="assets/vendor/bootstrap/css/bootstrap.min.css">
</head>
<body class="bg-light" style="min-height: 100vh; padding-top: 80px;">

<div class="container mt-5 mb-5">
    <div class="card shadow-lg">
        <div class="card-header bg-warning">
            <h4 class="text-white mb-0">Edit Kompetisi & Prestasi</h4>
        </div>

        <div class="card-body">

            <?php if ($pesan != ""): ?>
                <div class="alert alert-danger"><?= $pesan; ?></div>
            <?php endif; ?>

            <form action="" method="POST">

                <div class="mb-3">
                    <label class="form-label">Nama Anggota</label>
                    <select name="nama_anggota" class="form-select" required>
                        <option value="">-- Pilih Anggota --</option>
                        <?php foreach ($list_anggota as $anggota): ?>
                            <option value="<?= htmlspecialchars($anggota['nama']); ?>" 
                                <?= ($kompetisi['nama_anggota'] == $anggota['nama']) ? 'selected' : ''; ?>>
                                <?= htmlspecialchars($anggota['nama']); ?> - Kelas <?= $anggota['kelas']; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama Kompetisi</label>
                    <input type="text" name="nama_kompetisi" class="form-control" 
                           value="<?= htmlspecialchars($kompetisi['nama_kompetisi']); ?>"
                           placeholder="Contoh: Lomba PMR Tingkat Nasional" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tahun Kompetisi</label>
                    <input type="number" name="tahun_kompetisi" class="form-control" 
                           value="<?= htmlspecialchars($kompetisi['tahun_kompetisi']); ?>"
                           min="2000" max="2100" placeholder="Contoh: 2024" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Prestasi yang Digapai</label>
                    <input type="text" name="prestasi_yang_digapai" class="form-control" 
                           value="<?= htmlspecialchars($kompetisi['prestasi_yang_digapai']); ?>"
                           placeholder="Contoh: Juara 1, Juara 2, Juara Harapan, dll" required>
                </div>

                <button type="submit" name="submit" class="btn btn-warning">
                    <i class="bi bi-pencil-square"></i> Update Kompetisi
                </button>
                <a href="index.php#datakompetisi" class="btn btn-secondary">Kembali</a>

            </form>

        </div>
    </div>
</div>

</body>
</html>
<?php
include 'layout/footer.php';
?>