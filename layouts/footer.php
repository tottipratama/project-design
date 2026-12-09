<footer class="footer" id="kontak">
  <div class="container">
    <div class="footer-main">
      <div class="footer-brand">
        <div class="footer-brand-heading">
          <a class="logo" href="<?php echo esc_url(home_url('/')); ?>">
            <img
              class="footer-logo"
              src="<?php echo esc_url(get_theme_file_uri('/assets/img/logo.png')); ?>"
              alt="<?php echo esc_attr(get_bloginfo('name')); ?>"
            >
          </a>
          <h3>PT FRESH GALANG MANDIRI</h3>
        </div>

        <p>
          No. 41/B1, Perum Nitikan Jaya Residence, Jl. Nitikan Baru,
          Sorosutan, Kec. Umbulharjo, Kota Yogyakarta, Daerah Istimewa
          Yogyakarta 55162
        </p>

        <div class="certificates">
          <div>
            <span class="certificate-label">Terdaftar di</span>
            <img class="cert-logo cert-logo-alpk"
                 src="<?php echo esc_url(get_theme_file_uri('/assets/img/logoalpk.png')); ?>"
                 alt="ALPK3 Indonesia">
          </div>
          <div>
            <span class="certificate-label">Tersertifikasi</span>
            <img class="cert-logo cert-logo-iso"
                 src="<?php echo esc_url(get_theme_file_uri('/assets/img/logoiso9001.png')); ?>"
                 alt="ISO 9001">
          </div>
          <div>
            <span class="certificate-label" aria-hidden="true">&nbsp;</span>
            <img class="cert-logo cert-logo-iso"
                 src="<?php echo esc_url(get_theme_file_uri('/assets/img/logoiso45001.jpg')); ?>"
                 alt="ISO 45001">
          </div>
        </div>
      </div>

      <nav class="footer-column" aria-label="Navigasi footer">
        <h4>Navigasi</h4>
        <a href="<?php echo esc_url(home_url('/')); ?>">Beranda</a>
        <a href="<?php echo esc_url(fresh_consultant_page_url('tentang-kami')); ?>">Tentang Kami</a>
        <a href="<?php echo esc_url(home_url('/#kontak')); ?>">Kontak</a>
        <a href="<?php echo esc_url(fresh_consultant_page_url('artikel')); ?>">Artikel</a>
        <a href="<?php echo esc_url(fresh_consultant_page_url('aktivitas')); ?>">Aktivitas</a>
      </nav>

      <div class="footer-column">
        <h4>Butuh bantuan?</h4>

        <div class="contact-item">
          <span class="contact-icon" aria-hidden="true">☎</span>
          <span>Kontak<br><a href="tel:+622744221986">(0274) 422-1986</a></span>
        </div>

        <div class="contact-item">
          <span class="contact-icon" aria-hidden="true">✉</span>
          <span>Email<br><a href="mailto:fresh_consultant@yahoo.com">fresh_consultant@yahoo.com</a></span>
        </div>
      </div>
    </div>

    <div class="footer-bottom">
      <span>Copyright <?php echo esc_html(wp_date('Y')); ?>. PT FRESH GALANG MANDIRI</span>

      <div class="socials" aria-label="Media sosial">
        <a href="https://linkedin.com/company/pt-fresh-galang-mandiri" aria-label="LinkedIn" target="_blank" rel="noopener noreferrer">
          <i class="fa-brands fa-linkedin" aria-hidden="true"></i>
        </a>
        <a href="https://www.instagram.com/fresh_consultant" aria-label="Instagram" target="_blank" rel="noopener noreferrer">
          <i class="fa-brands fa-instagram" aria-hidden="true"></i>
        </a>
        <a href="https://www.facebook.com/fresh.consultant.yogyakarta" aria-label="Facebook" target="_blank" rel="noopener noreferrer">
          <i class="fa-brands fa-square-facebook" aria-hidden="true"></i>
        </a>
        <a href="https://www.youtube.com/@FreshConsultant" aria-label="YouTube" target="_blank" rel="noopener noreferrer">
          <i class="fa-brands fa-youtube" aria-hidden="true"></i>
        </a>
        <a href="https://www.tiktok.com/@fresh_consultant" aria-label="TikTok" target="_blank" rel="noopener noreferrer">
          <i class="fa-brands fa-tiktok" aria-hidden="true"></i>
        </a>
      </div>
    </div>
  </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>