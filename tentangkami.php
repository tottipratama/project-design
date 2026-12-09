<?php
/*
 * Template Name: Tentang Kami
 */

get_header();
?>

<main class="about-page">
  <section class="about-hero">
    <div class="about-hero-copy">
      <span class="eyebrow">TENTANG FRESH CONSULTANT</span>
      <h1>Membangun kompetensi,<br><span>meningkatkan keselamatan.</span></h1>
      <p>
        Kami membantu perusahaan dan tenaga kerja mengembangkan kompetensi
        melalui pelatihan profesional di bidang K3, keselamatan kerja, dan
        pengembangan sumber daya manusia.
      </p>
      <a class="about-button" href="#tentang-kami">Kenali Kami <span>→</span></a>
    </div>

    <div class="about-hero-visual">
      <img
        src="<?php echo esc_url(get_theme_file_uri('/assets/img/orangrame.jpg')); ?>"
        alt="Tim profesional keselamatan kerja"
      >
    </div>
  </section>

  <section class="about-stats" aria-label="Ringkasan Fresh Consultant">
    <div class="stat-item"><strong>10+</strong><span>Tahun pengalaman</span></div>
    <div class="stat-item"><strong>5.000+</strong><span>Peserta pelatihan</span></div>
    <div class="stat-item"><strong>100+</strong><span>Perusahaan mitra</span></div>
    <div class="stat-item"><strong>50+</strong><span>Program pelatihan</span></div>
  </section>

  <section class="about-story" id="tentang-kami">
    <div class="story-image">
      <img
        src="<?php echo esc_url(get_theme_file_uri('/assets/img/pelatihanorang.jpg')); ?>"
        alt="Pelatihan keselamatan dan kesehatan kerja"
      >
    </div>

    <div class="story-copy">
      <span class="eyebrow">SIAPA KAMI</span>
      <h2>Mitra pengembangan kompetensi dan keselamatan kerja</h2>
      <p>
        Fresh Consultant adalah penyedia layanan pelatihan dan konsultasi
        profesional yang berfokus pada peningkatan kompetensi tenaga kerja.
        Kami menghadirkan program yang relevan dengan kebutuhan industri,
        disampaikan oleh instruktur berpengalaman.
      </p>
      <p>
        Dengan pembelajaran yang praktis dan terarah, kami mendukung organisasi
        dalam membangun budaya kerja yang kompeten, produktif, dan aman.
      </p>
    </div>
  </section>

  <section class="vision-mission">
    <div class="vision-card">
      <span class="card-number">01</span>
      <span class="eyebrow">ARAH KAMI</span>
      <h2>Visi</h2>
      <p>
        Menjadi mitra terpercaya dalam pengembangan kompetensi dan budaya
        keselamatan kerja di Indonesia.
      </p>
    </div>

    <div class="mission-card">
      <span class="card-number">02</span>
      <span class="eyebrow">LANGKAH KAMI</span>
      <h2>Misi</h2>
      <ul>
        <li>Menyelenggarakan pelatihan yang berkualitas dan relevan.</li>
        <li>Menghadirkan instruktur serta praktisi yang kompeten.</li>
        <li>Mendukung peningkatan budaya K3 di lingkungan kerja.</li>
        <li>Memberikan layanan yang profesional dan berorientasi pada peserta.</li>
      </ul>
    </div>
  </section>

  <section class="about-values">
    <div class="section-heading">
      <span class="eyebrow">NILAI YANG KAMI PEGANG</span>
      <h2>Belajar dengan tujuan,<br>bertumbuh dengan integritas.</h2>
    </div>

    <div class="values-grid">
      <article class="value-card">
        <span class="value-icon">✦</span>
        <h3>Profesional</h3>
        <p>Memberikan layanan dengan standar dan tanggung jawab yang tinggi.</p>
      </article>

      <article class="value-card">
        <span class="value-icon">◎</span>
        <h3>Terpercaya</h3>
        <p>Membangun hubungan jangka panjang melalui komunikasi yang terbuka.</p>
      </article>

      <article class="value-card">
        <span class="value-icon">↗</span>
        <h3>Terus Berkembang</h3>
        <p>Mengadaptasi materi dan metode sesuai kebutuhan dunia kerja.</p>
      </article>

      <article class="value-card">
        <span class="value-icon">♡</span>
        <h3>Peduli Keselamatan</h3>
        <p>Mendorong setiap orang untuk bekerja dengan aman dan bertanggung jawab.</p>
      </article>
    </div>
  </section>

  <section class="about-cta">
    <div>
      <span class="eyebrow">BERKOLABORASI DENGAN KAMI</span>
      <h2>Siap mengembangkan kompetensi tim Anda?</h2>
      <p>Temukan program pelatihan yang sesuai dengan kebutuhan perusahaan.</p>
    </div>
    <a class="about-button light-button" href="#kontak">
      Hubungi Kami <span>→</span>
    </a>
  </section>
</main>

<?php get_footer(); ?>