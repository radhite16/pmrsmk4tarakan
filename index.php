<?php
session_start();
include 'layout/header.php';
include 'config/app.php';
include 'config/controller_anggota.php';
include 'config/controller_pelatihan.php';
include 'config/controller_kompetisi.php';
include 'config/controller_akun.php';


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


// Ambil role dari session
$role = isset($_SESSION['role']) ? $_SESSION['role'] : 'petugas';
?>

  <main class="main">

    <!-- Hero Section -->
    <section id="hero" class="hero section">
      <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="row align-items-center">
          <div class="col-lg-6">
            <div class="hero-content">
              <h1 data-aos="fade-right" data-aos-delay="300">
                PALANG MERAH REMAJA TARAKAN <br><span class="highlight">Melalui kemanusiaan menuju perdamaian</span>
              </h1>
              <div class="hero-actions" data-aos="fade-right" data-aos-delay="600">
                <a href="https://www.youtube.com/@pmikotatarakan5551" class="btn btn-outline glightbox">
                  <i class="bi bi-play-circle me-2"></i>
                  Watch Our Story
                </a>
              </div>
              <div class="emergency-contact" data-aos="fade-right" data-aos-delay="700">
                <div class="emergency-icon">
                  <i class="bi bi-telephone-fill"></i>
                </div>
                <div class="emergency-info">
                  <small>Emergency Hotline</small>
                  <strong>+62 812-2706-1717</strong>
                </div>
              </div>
            </div>
          </div>
          <div class="col-lg-6">
            <div class="hero-visual" data-aos="fade-left" data-aos-delay="400">
              <div class="main-image">
                <img src="assets-img/mainLogo.png" alt="Modern Healthcare Facility" class="img-fluid">
              </div>
              <div class="background-elements">
                <div class="element element-1"></div>
                <div class="element element-2"></div>
                <div class="element element-3"></div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section><!-- /Hero Section -->

<!-- =========================== -->
<!-- SECTION: DATA ANGGOTA -->
<!-- =========================== -->
<section id="dataanggota" class="values section" style="min-height: 50vh;">
  <div class="container section-title mt-5" data-aos="fade-up">
    <h2>Data Anggota PMR</h2>
    <p>Daftar Anggota Palang Merah Remaja</p>
  </div>

  <div class="container" data-aos="fade-up">
    <?php
    // Pagination
    $limit = 5;
    $total_data = count_anggota();
    $total_page = ($total_data > 0) ? ceil($total_data / $limit) : 1;
    $page = isset($_GET['page_anggota']) ? (int)$_GET['page_anggota'] : 1;
    if ($page < 1) $page = 1;
    if ($page > $total_page) $page = $total_page;
    $offset = ($page - 1) * $limit;

    // Query data
    $query = "SELECT * FROM anggota ORDER BY id DESC LIMIT $limit OFFSET $offset";
    $result = mysqli_query($conn, $query);
    ?>

      <a href="tambah-anggota.php" class="btn btn-primary mb-3">
        <i class="bi bi-person-plus"></i> Tambah Anggota
      </a>

    <div class="table-responsive">
      <table class="table table-bordered table-hover align-middle text-center">
        <thead class="table-danger">
          <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Jenis Kelamin</th>
            <th>Kelas</th>
            <th>Tanggal Lahir</th>
            <th>Alamat</th>
            <th>No. Telpon</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php
          if (mysqli_num_rows($result) > 0):
            $no = $offset + 1;
            while ($row = mysqli_fetch_assoc($result)):
          ?>
              <tr>
                <td><?= $no++; ?></td>
                <td><?= htmlspecialchars($row['nama']); ?></td>
                <td><?= $row['jenis_kelamin'] == 'L' ? 'Laki-laki' : 'Perempuan'; ?></td>
                <td><?= $row['kelas']; ?></td>
                <td><?= date('d/m/Y', strtotime($row['tanggal_lahir'])); ?></td>
                <td><?= htmlspecialchars($row['alamat_rumah']); ?></td>
                <td><?= htmlspecialchars($row['nomor_telpon']); ?></td>
                <td>
                  <a href="edit-anggota.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i></a>
                  <a href="hapus-anggota.php?id=<?= $row['id']; ?>" 
                    class="btn btn-danger btn-sm" 
                    onclick="return confirm('Yakin ingin menghapus anggota <?= htmlspecialchars($row['nama']); ?>?')">
                      <i class="bi bi-trash"></i>
                  </a>
                </td>
              </tr>
          <?php
            endwhile;
          else:
          ?>
            <tr><td colspan="8" class="text-center text-muted">Belum ada data anggota</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

    <!-- Pagination -->
    <nav aria-label="Page navigation">
      <ul class="pagination justify-content-center">
        <li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">
          <a class="page-link" href="?page_anggota=<?= $page - 1 ?>#dataanggota">Sebelumnya</a>
        </li>
        <?php for ($i = 1; $i <= $total_page; $i++): ?>
          <li class="page-item <?= ($page == $i) ? 'active' : '' ?>">
            <a class="page-link" href="?page_anggota=<?= $i ?>#dataanggota"><?= $i ?></a>
          </li>
        <?php endfor; ?>
        <li class="page-item <?= ($page >= $total_page) ? 'disabled' : '' ?>">
          <a class="page-link" href="?page_anggota=<?= $page + 1 ?>#dataanggota">Selanjutnya</a>
        </li>
      </ul>
    </nav>
  </div>
</section>

<!-- =========================== -->
<!-- SECTION: DATA PELATIHAN -->
<!-- =========================== -->
<section id="datapelatihan" class="values section" style="min-height: 50vh; background: #f8f9fa;">
  <div class="container section-title mt-5" data-aos="fade-up">
    <h2>Data Pelatihan & Sertifikasi</h2>
    <p>Daftar Pelatihan dan Sertifikasi Anggota PMR</p>
  </div>

  <div class="container" data-aos="fade-up">
    <?php
    // Pagination
    $limit = 5;
    $total_data = count_pelatihan();
    $total_page = ($total_data > 0) ? ceil($total_data / $limit) : 1;
    $page = isset($_GET['page_pelatihan']) ? (int)$_GET['page_pelatihan'] : 1;
    if ($page < 1) $page = 1;
    if ($page > $total_page) $page = $total_page;
    $offset = ($page - 1) * $limit;

    // Query data
    $query = "SELECT * FROM pelatihan_sertifikasi ORDER BY id DESC LIMIT $limit OFFSET $offset";
    $result = mysqli_query($conn, $query);
    ?>

      <a href="tambah-pelatihan.php" class="btn btn-success mb-3">
        <i class="bi bi-award"></i> Tambah Pelatihan
      </a>

    <div class="table-responsive">
      <table class="table table-bordered table-hover align-middle text-center">
        <thead class="table-success">
          <tr>
            <th>No</th>
            <th>Nama Anggota</th>
            <th>Jenis Pelatihan</th>
            <th>Tahun Pelatihan</th>
            <th>Jenis Sertifikasi</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php
          if (mysqli_num_rows($result) > 0):
            $no = $offset + 1;
            while ($row = mysqli_fetch_assoc($result)):
          ?>
              <tr>
                <td><?= $no++; ?></td>
                <td><?= htmlspecialchars($row['nama_anggota']); ?></td>
                <td><?= htmlspecialchars($row['jenis_pelatihan']); ?></td>
                <td><?= $row['tahun_pelatihan']; ?></td>
                <td><?= htmlspecialchars($row['jenis_sertifikasi']); ?></td>
                <td>
                  <a href="edit-pelatihan.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i></a>
                  <a href="hapus-pelatihan.php?id=<?= $row['id']; ?>" 
                    class="btn btn-danger btn-sm" 
                    onclick="return confirm('Yakin ingin menghapus pelatihan ini?')">
                      <i class="bi bi-trash"></i>
                  </a>
                </td>
              </tr>
          <?php
            endwhile;
          else:
          ?>
            <tr><td colspan="6" class="text-center text-muted">Belum ada data pelatihan</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

    <!-- Pagination -->
    <nav aria-label="Page navigation">
      <ul class="pagination justify-content-center">
        <li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">
          <a class="page-link" href="?page_pelatihan=<?= $page - 1 ?>#datapelatihan">Sebelumnya</a>
        </li>
        <?php for ($i = 1; $i <= $total_page; $i++): ?>
          <li class="page-item <?= ($page == $i) ? 'active' : '' ?>">
            <a class="page-link" href="?page_pelatihan=<?= $i ?>#datapelatihan"><?= $i ?></a>
          </li>
        <?php endfor; ?>
        <li class="page-item <?= ($page >= $total_page) ? 'disabled' : '' ?>">
          <a class="page-link" href="?page_pelatihan=<?= $page + 1 ?>#datapelatihan">Selanjutnya</a>
        </li>
      </ul>
    </nav>
  </div>
</section>

<!-- =========================== -->
<!-- SECTION: DATA KOMPETISI -->
<!-- =========================== -->
<section id="datakompetisi" class="values section" style="min-height: 50vh;">
  <div class="container section-title mt-5" data-aos="fade-up">
    <h2>Data Kompetisi</h2>
    <p>Daftar Keikutsertaan Kompetisi Anggota PMR</p>
  </div>

  <div class="container" data-aos="fade-up">
    <?php
    // Pagination
    $limit = 5;
    $total_data = count_kompetisi();
    $total_page = ($total_data > 0) ? ceil($total_data / $limit) : 1;
    $page = isset($_GET['page_kompetisi']) ? (int)$_GET['page_kompetisi'] : 1;
    if ($page < 1) $page = 1;
    if ($page > $total_page) $page = $total_page;
    $offset = ($page - 1) * $limit;

    // Query data
    $query = "SELECT * FROM kompetisi ORDER BY id DESC LIMIT $limit OFFSET $offset";
    $result = mysqli_query($conn, $query);
    ?>

      <a href="tambah-kompetisi.php" class="btn btn-warning mb-3">
        <i class="bi bi-trophy"></i> Tambah Kompetisi
      </a>

    <div class="table-responsive">
      <table class="table table-bordered table-hover align-middle text-center">
        <thead class="table-warning">
          <tr>
            <th>No</th>
            <th>Nama Anggota</th>
            <th>Nama Kompetisi</th>
            <th>Tahun</th>
            <th>Prestasi</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php
          if (mysqli_num_rows($result) > 0):
            $no = $offset + 1;
            while ($row = mysqli_fetch_assoc($result)):
          ?>
              <tr>
                <td><?= $no++; ?></td>
                <td><?= htmlspecialchars($row['nama_anggota']); ?></td>
                <td><?= htmlspecialchars($row['nama_kompetisi']); ?></td>
                <td><?= $row['tahun_kompetisi']; ?></td>
                <td><?= htmlspecialchars($row['prestasi_yang_digapai']); ?></td>
                <td>
                  <a href="edit-kompetisi.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i></a>
                  <a href="hapus-kompetisi.php?id=<?= $row['id']; ?>" 
                    class="btn btn-danger btn-sm" 
                    onclick="return confirm('Yakin ingin menghapus data kompetisi ini?')">
                      <i class="bi bi-trash"></i>
                  </a>
                </td>
              </tr>
          <?php
            endwhile;
          else:
          ?>
            <tr><td colspan="6" class="text-center text-muted">Belum ada data kompetisi</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

    <!-- Pagination -->
    <nav aria-label="Page navigation">
      <ul class="pagination justify-content-center">
        <li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">
          <a class="page-link" href="?page_kompetisi=<?= $page - 1 ?>#datakompetisi">Sebelumnya</a>
        </li>
        <?php for ($i = 1; $i <= $total_page; $i++): ?>
          <li class="page-item <?= ($page == $i) ? 'active' : '' ?>">
            <a class="page-link" href="?page_kompetisi=<?= $i ?>#datakompetisi"><?= $i ?></a>
          </li>
        <?php endfor; ?>
        <li class="page-item <?= ($page >= $total_page) ? 'disabled' : '' ?>">
          <a class="page-link" href="?page_kompetisi=<?= $page + 1 ?>#datakompetisi">Selanjutnya</a>
        </li>
      </ul>
    </nav>
  </div>
</section>





<!-- =========================== -->
<!-- SECTION: DATA AKUN -->
<!-- =========================== -->
<section id="dataakun" class="values section" style="min-height: 50vh;">
  <div class="container section-title mt-5" data-aos="fade-up">
    <h2>Data Akun Pengguna</h2>
    <p>Daftar Akun Admin & Petugas PMR</p>
  </div>

  <div class="container" data-aos="fade-up">
    <?php
    // ============================================
    // PAGINATION
    // ============================================
    $limit = 5;
    $total_data = count_users();
    $total_page = ($total_data > 0) ? ceil($total_data / $limit) : 1;

    $page = isset($_GET['page_user']) ? (int)$_GET['page_user'] : 1;
    if ($page < 1) $page = 1;
    if ($page > $total_page) $page = $total_page;

    $offset = ($page - 1) * $limit;

    // AMBIL DATA USER SESUAI PAGINATION
    $query = "SELECT * FROM users ORDER BY id DESC LIMIT $limit OFFSET $offset";
    $result = mysqli_query($conn, $query);
    ?>

    <?php if ($role == 'admin'): ?>
      <a href="tambah-user.php" class="btn btn-warning mb-3">
        <i class="bi bi-person-plus"></i> Tambah Akun
      </a>
    <?php endif; ?>

    <div class="table-responsive">
      <table class="table table-bordered table-hover align-middle text-center">
        <thead class="table-warning">
          <tr>
            <th>No</th>
            <th>Username</th>
            <th>Role</th>
            <th>Nama Lengkap</th>
            <th>Dibuat Pada</th>
            <?php if ($role == 'admin'): ?>
            <th>Aksi</th>
            <?php endif; ?>
          </tr>
        </thead>
        <tbody>
          <?php if (mysqli_num_rows($result) > 0): ?>
            <?php
            $no = $offset + 1;
            while ($row = mysqli_fetch_assoc($result)):
            ?>
              <tr>
                <td><?= $no++; ?></td>
                <td><?= htmlspecialchars($row['username']); ?></td>
                <td><?= htmlspecialchars($row['role']); ?></td>
                <td><?= htmlspecialchars($row['nama_lengkap']); ?></td>
                <td><?= htmlspecialchars($row['created_at']); ?></td>

                <?php if ($role == 'admin'): ?>
                <td>
                  <a href="edit-user.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-warning">
                    <i class="bi bi-pencil"></i>
                  </a>
                  <a href="delete-user.php?id=<?= $row['id']; ?>" 
                    class="btn btn-danger"
                    onclick="return confirm('Yakin ingin menghapus akun ini?');">
                    <i class="bi bi-trash"></i>
                  </a>
                </td>
                <?php endif; ?>
              </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr><td colspan="6" class="text-center text-muted">Belum ada data akun</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

    <!-- Pagination -->
    <nav aria-label="Page navigation">
      <ul class="pagination justify-content-center">
        <li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">
          <a class="page-link" href="?page_user=<?= $page - 1 ?>#dataakun">Sebelumnya</a>
        </li>

        <?php for ($i = 1; $i <= $total_page; $i++): ?>
          <li class="page-item <?= ($page == $i) ? 'active' : '' ?>">
            <a class="page-link" href="?page_user=<?= $i ?>#dataakun"><?= $i ?></a>
          </li>
        <?php endfor; ?>

        <li class="page-item <?= ($page >= $total_page) ? 'disabled' : '' ?>">
          <a class="page-link" href="?page_user=<?= $page + 1 ?>#dataakun">Selanjutnya</a>
        </li>
      </ul>
    </nav>

  </div>
</section>




  </main>
<?php
include 'layout/footer.php';
?>