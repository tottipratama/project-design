<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="hero" id="beranda">
  <nav class="navbar" aria-label="Navigasi utama">
    <div class="container nav-inner">
      <a class="logo" href="<?php echo esc_url(home_url('/')); ?>" aria-label="Fresh Consultant">
        <img
          class="navbar-logo"
          src="<?php echo esc_url(get_theme_file_uri('/assets/img/logo.png')); ?>"
          alt="Fresh Consultant"
        >
      </a>

      <button
        class="menu-button"
        id="menuButton"
        type="button"
        aria-label="Buka menu"
        aria-expanded="false"
        aria-controls="navLinks"
      >
        ☰
      </button>

      <div class="nav-links" id="navLinks">
        <a href="<?php echo esc_url(fresh_consultant_page_url('beranda')); ?>">Beranda</a>
        <a href="<?php echo esc_url(fresh_consultant_page_url('tentang-kami')); ?>">Tentang Kami</a>

        <details class="nav-dropdown">
          <summary>
            Pelatihan <span class="nav-dropdown-arrow" aria-hidden="true"></span>
          </summary>
          <div class="nav-dropdown-menu">
            <a href="<?php echo esc_url(fresh_consultant_page_url('pelatihan')); ?>">Lihat Pelatihan</a>
            <a href="<?php echo esc_url(fresh_consultant_page_url('pendaftaran')); ?>">Pendaftaran</a>
          </div>
        </details>

        <a href="<?php echo esc_url(fresh_consultant_page_url('artikel')); ?>">Artikel</a>
        <a href="<?php echo esc_url(fresh_consultant_page_url('aktivitas')); ?>">Aktivitas</a>
        <a href="#kontak">Kontak</a>
      </div>

      <div class="nav-actions">
        <button
          class="search-icon"
          id="searchButton"
          type="button"
          aria-label="Cari"
          aria-expanded="false"
          aria-controls="navbarSearch"
        >⌕</button>
        <a class="contact-button" href="#kontak">
          Hubungi Kami
        </a>
      </div>

      <form
        class="navbar-search"
        id="navbarSearch"
        role="search"
        method="get"
        action="<?php echo esc_url(home_url('/')); ?>"
        data-search-endpoint="<?php echo esc_url(rest_url('wp/v2/search')); ?>"
        hidden
      >
        <label for="navbarSearchInput">Cari di situs</label>
        <div class="navbar-search-controls">
          <input
            id="navbarSearchInput"
            type="search"
            name="s"
            placeholder="Masukkan kata kunci"
            required
          >
          <button type="submit">Cari</button>
        </div>
        <div
          class="navbar-search-results"
          id="navbarSearchResults"
          role="status"
          aria-live="polite"
          hidden
        ></div>
      </form>
    </div>
  </nav>

  <?php if (is_front_page() || is_page_template('pelatihan.php')) : ?>
    <div class="hero-copy">
      <p class="hero-kicker">Program Pelatihan</p>
      <h1 class="hero-title">
        Kembangkan Kompetensi, Siapkan<br class="desktop-break">
        Diri untuk Tantangan Profesional
      </h1>
    </div>
  <?php endif; ?>
</header>