  <footer id="footer" class="footer-16 footer position-relative">

    <div class="container">

      <div class="footer-main" data-aos="fade-up" data-aos-delay="100">
        <div class="row align-items-start">

          <div class="col-lg-5">
            <div class="brand-section">
              <a href="index.html" class="logo d-flex align-items-center mb-4">
                <span class="sitename">PMR SMKN 4 TARAKAN</span>
              </a>
              <p class="brand-description">PALANG MERAH REMAJA TARAKAN <br>Melalui kemanusiaan menuju perdamaian</p>

              <div class="contact-info mt-5">
                <div class="contact-item">
                  <i class="bi bi-geo-alt"></i>
                  <span>8J35+FH7, Jl. Kusuma Bangsa, RT.31/RW.No.41, <br>Pamusian, Kec. Tarakan Tim., Kota Tarakan, Kalimantan Utara</span>
                </div>
                <div class="contact-item">
                  <i class="bi bi-telephone"></i>
                  <span>+62 812-2706-1717</span>
                </div>
                <div class="contact-item">
                  <i class="bi bi-instagram"></i>
                  <span>officialsmkn4tarakan</span>
                </div>
              </div>
            </div>
          </div>

          <div class="col-lg-7">
            <div class="footer-nav-wrapper">
              <div class="row">


                <div class="col-6 col-lg-3">
                  <div class="nav-column">
                    <h6>Connect</h6>
                    <nav class="footer-nav">
                      <a href="index.php#hero" class="active" style="text-decoration:none;">Dashboard</a>
                      <a href="index.php#dataanggota" style="text-decoration:none;">Data Anggota</a>
                      <a href="index.php#datapelatihan" style="text-decoration:none;">Data Pelatihan</a>
                      <a href="index.php#datakompetisi" style="text-decoration:none;">Data Kompetisi</a>
                      <?php if ($role == 'admin'): ?>
                      <a href="index.php#dataakun" style="text-decoration:none;">Data Akun</a>
                      <?php endif; ?>
                    </nav>
                  </div>
                </div>

              </div>
            </div>
          </div>

        </div>
      </div>

    </div>

    <div class="footer-bottom">
      <div class="container">
        <div class="bottom-content" data-aos="fade-up" data-aos-delay="300">
          <div class="row align-items-center">

            <div class="col-lg-6">
              <div class="copyright">
                <p>© <span class="sitename">Reski Radhite Alfian Putra</span>. All rights reserved.</p>
              </div>
            </div>

            <div class="col-lg-6">
              <div class="legal-links">
                  Designed by <a href="https://www.instagram.com/rditt.alfiann/">Reski Radhite Alfian Putra</a>
                </div>
              </div>
            </div>

          </div>
        </div>
      </div>
    </div>

  </footer>

  <!-- Scroll Top -->
  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Preloader -->
  <div id="preloader"></div>

  <!-- Vendor JS Files -->
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/php-email-form/validate.js"></script>
  <script src="assets/vendor/aos/aos.js"></script>
  <script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
  <script src="assets/vendor/purecounter/purecounter_vanilla.js"></script>
  <script src="assets/vendor/swiper/swiper-bundle.min.js"></script>

  <!-- Main JS File -->
  <script src="assets/js/main.js"></script>

</body>

</html>