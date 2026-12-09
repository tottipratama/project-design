<?php
/*
 * Template Name: Detail Pelatihan TKBT
 */

get_header();

$registration_success = isset($_GET['registration'])
  && is_string($_GET['registration'])
  && 'success' === sanitize_key(wp_unslash($_GET['registration']));
?>

<main class="beranda-page">
  <section class="training-hero">
    <div class="training-hero-inner">
      <div class="training-intro">
        <h1>Pembinaan dan Sertifikasi Tenaga Kerja Bangunan Tinggi (TKBT) Tingkat 2 by KEMNAKER RI</h1>

        <div class="certificate-note">
          <span class="check-circle" aria-hidden="true">✓</span>
          <span>Termasuk Sertifikat Kompetensi KEMNAKER RI (Lulus Ujian Evaluasi)</span>
        </div>

        <a href="#form-pendaftaran" class="primary-button">Daftar Pelatihan Sekarang</a>
      </div>

      <img
        class="training-hero-image"
        src="https://images.unsplash.com/photo-1581092160562-40aa08e78837?auto=format&fit=crop&w=1200&q=85"
        alt="Pekerja konstruksi sedang berdiskusi"
      >
    </div>
  </section>

  <section class="training-facts" aria-label="Informasi pelatihan">
    <div class="training-facts-inner">
      <div class="fact-item">
        <i class="fact-icon fa-regular fa-calendar" aria-hidden="true"></i>
        <span>2–4 September 2026</span>
      </div>
      <div class="fact-item">
        <i class="fact-icon fa-solid fa-book" aria-hidden="true"></i>
        <span>Tatap Muka (Offline)</span>
      </div>
      <div class="fact-item">
        <i class="fact-icon fa-solid fa-location-dot" aria-hidden="true"></i>
        <span>Yogyakarta</span>
      </div>
    </div>
  </section>

  <nav class="detail-tabs" aria-label="Navigasi detail pelatihan">
    <div class="detail-tabs-inner">
      <a class="detail-tab active" href="#overview">Overview</a>
      <a class="detail-tab" href="#kurikulum">Kurikulum</a>
      <a class="detail-tab" href="#persyaratan">Persyaratan</a>
      <a class="detail-tab" href="#fasilitas">Fasilitas</a>
      <a class="detail-tab" href="#training-method">Training Method</a>
      <a class="detail-tab" href="#jadwal">Jadwal</a>
    </div>
  </nav>

  <section class="course-detail">
    <div class="course-detail-layout">
      <div class="course-content">
        <section class="content-section" id="overview">
          <h2>Tentang Pelatihan</h2>
          <p class="overview-text">
            Terjatuh dari ketinggian adalah salah satu penyebab kematian paling umum di lokasi konstruksi, tetapi dalam setiap jenis usaha, bekerja di ketinggian adalah kegiatan berisiko tinggi. Bekerja dari tangga, perancah dan platform adalah contoh yang jelas, tetapi ada banyak kegiatan yang lebih di mana orang dituntut untuk bekerja di ketinggian. Contohnya termasuk bekerja pada atap dan di atas tangki, lubang dan struktur. Bahkan mengubah lampu langit-langit di kantor melibatkan bekerja di ketinggian. Pelatihan Kesadaran "Bekerja di Ketinggian" dirancang untuk menyediakan personil dengan kemampuan untuk mengenali potensi cedera serius saat bekerja di ketinggian dan menentukan metode yang aman yang tersedia untuk meminimalkan risiko. Mengurangi kecelakaan di tempat kerja adalah praktik manajemen yang baik. Bukan hanya tidak membuat tenaga kerja Anda bahagia, tetapi Anda akan menghemat uang melalui meningkatkan output dan mengurangi risiko denda dan klaim kompensasi. Aktivitas kerja banyak yang melibatkan bekerja di ketinggian. Pelatihan ini dirancang untuk membekali pekerja dengan pengetahuan dan keterampilan untuk bekerja dengan aman dalam setiap situasi ketinggian.
          </p>
        </section>

        <section class="content-section" id="kurikulum">
          <h2>Modul yang Dipelajari</h2>

          <?php
          $modules = [
            [
              'title' => 'Kelompok Dasar',
              'items' => [
                'Peraturan Perundang-Undangan K3 dalam Pekerjaan Pada Ketinggian (2JP)',
              ],
            ],
            [
              'title' => 'Kelompok Inti',
              'items' => [
                'Karakteristik Lantai Kerja Tetap dan Lantai Kerja Sementara (1JP)',
                'Alat Pencegah dan Penahan Jatuh Kolektif serta Alat Pembatas Gerak (1JP)',
                'Prinsip Penerapan Faktor Jatuh (1JP)',
                'Teori dan Praktik Bergerak Horizontal atau Vertikal Menggunakan Struktur Bangunan (4JP)',
                'Teknik Bekerja Aman pada Struktur Bangunan dan Posisi Miring (1JP)',
                'Teknik Menaikkan dan Menurunkan Barang dengan Sistem Katrol (1JP)',
              ],
            ],
            [
              'title' => 'Kelompok Penunjang',
              'items' => [
                'Teori dan Praktik Upaya Penyelamatan dalam Keadaan Darurat (2JP)',
              ],
            ],
          ];

          foreach ($modules as $index => $module) :
          ?>
            <div class="module-accordion">
              <button
                class="module-heading"
                type="button"
                aria-expanded="true"
                aria-controls="module-body-<?php echo esc_attr($index); ?>"
              >
                <span><?php echo esc_html($module['title']); ?></span>
                <span class="accordion-arrow" aria-hidden="true">⌃</span>
              </button>

              <div class="module-body" id="module-body-<?php echo esc_attr($index); ?>">
                <?php foreach ($module['items'] as $item) : ?>
                  <div class="module-row"><?php echo esc_html($item); ?></div>
                <?php endforeach; ?>
              </div>
            </div>
          <?php endforeach; ?>
        </section>

        <section class="content-section" id="persyaratan">
          <h2>Persyaratan Peserta</h2>
          <div class="checklist">
            <div class="checklist-row">Berpendidikan sekurang-kurangnya SD</div>
            <div class="checklist-row">Berbadan sehat</div>
            <div class="checklist-row">Berkelakuan baik</div>
            <div class="checklist-row">Bekerja penuh di instansi yang bersangkutan</div>
          </div>
        </section>

        <section class="content-section" id="fasilitas">
          <h2>Fasilitas</h2>
          <div class="checklist">
            <div class="checklist-row">Training kit dan handout</div>
            <div class="checklist-row">Sertifikat</div>
            <div class="checklist-row">1x makan siang dan 2x coffee break</div>
            <div class="checklist-row">Souvenir</div>
          </div>
        </section>

        <section class="content-section" id="training-method">
          <h2>Metode Pelatihan</h2>
          <div class="checklist">
            <div class="checklist-row">Pre-test</div>
            <div class="checklist-row">Presentasi dan diskusi</div>
            <div class="checklist-row">Studi kasus</div>
            <div class="checklist-row">Post-test dan evaluasi</div>
          </div>
        </section>

        <section class="content-section schedule-section" id="jadwal">
          <h2>Jadwal Pelatihan Tersedia</h2>
          <div class="schedule-table">
            <div class="schedule-row schedule-header">
              <span>Tanggal</span>
              <span>Tempat</span>
              <span>Kota</span>
            </div>
            <div class="schedule-row">
              <strong>2–4 September 2026</strong>
              <span>Tatap muka</span>
              <span>Yogyakarta</span>
            </div>
          </div>
        </section>
      </div>

      <aside class="registration-card" id="form-pendaftaran">
        <form id="registrationForm" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
          <input type="hidden" name="action" value="fresh_submit_training_registration">
          <input type="hidden" name="registration_source" value="beranda">
          <?php
          wp_nonce_field(
            'fc_training_registration',
            'fc_registration_nonce'
          );
          ?>

          <label>
            Nama Lengkap <span>*</span>
            <input type="text" name="nama_pemohon" autocomplete="name" required>
          </label>

          <label>
            Nama Perusahaan <span>*</span>
            <input type="text" name="nama_perusahaan" autocomplete="organization" required>
          </label>

          <label>
            Email <span>*</span>
            <input type="email" name="email_pemohon" autocomplete="email" required>
          </label>

          <label>
            No. HP <span>*</span>
            <input
              type="tel"
              name="telepon_pemohon"
              inputmode="numeric"
              pattern="[0-9]+"
              title="Masukkan angka saja."
              data-digits-only
              autocomplete="tel"
              required
            >
          </label>

          <label>
            Judul Pelatihan <span>*</span>
            <input
              type="text"
              name="judul_pelatihan"
              value="TKBT Tingkat 2 KEMNAKER RI"
              required
            >
          </label>

          <label>
            Pesan <span>*</span>
            <textarea name="pesan" rows="4" required></textarea>
          </label>

          <label class="registration-consent">
            <input type="checkbox" name="persetujuan" value="1" required>
            <span>Saya menyatakan data yang diisi benar dan menyetujui penggunaannya untuk administrasi pendaftaran.</span>
          </label>

          <button class="primary-button form-submit" type="submit">
            Daftar Pelatihan Sekarang
          </button>

          <?php if ($registration_success) : ?>
            <p class="form-message" id="formMessage" role="status" aria-live="polite">
              Terima kasih! Pendaftaran Anda berhasil dikirim.
            </p>
          <?php endif; ?>
        </form>
      </aside>
    </div>
  </section>

  <section class="recommended-section">
    <div class="recommended-inner">
      <h2>Pelatihan yang Mungkin Anda Butuhkan</h2>

      <div class="recommended-grid">
        <?php
        $recommendations = [
          ['title' => 'Pelatihan Ahli K3 Umum', 'method' => 'Online'],
          ['title' => 'Pelatihan Identifikasi Bahaya', 'method' => 'Offline'],
          ['title' => 'Pelatihan Tanggap Darurat', 'method' => 'Hybrid'],
        ];

        foreach ($recommendations as $recommendation) :
        ?>
          <a class="recommended-card" href="<?php echo esc_url(fresh_consultant_page_url('pelatihan')); ?>">
            <div class="recommended-image"></div>
            <div class="recommended-info">
              <h3><?php echo esc_html($recommendation['title']); ?></h3>
              <p>K3 &amp; Safety | Yogyakarta</p>
              <span>▦ &nbsp;12 September 2026</span>
            </div>
            <span class="online-badge"><?php echo esc_html($recommendation['method']); ?></span>
          </a>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
</main>

<script>
document.addEventListener("DOMContentLoaded", () => {
  document.querySelectorAll(".module-heading").forEach(button => {
    button.addEventListener("click", () => {
      const body = document.getElementById(button.getAttribute("aria-controls"));
      const expanded = button.getAttribute("aria-expanded") === "true";

      button.setAttribute("aria-expanded", String(!expanded));
      body.hidden = expanded;

      const arrow = button.querySelector(".accordion-arrow");
      if (arrow) arrow.textContent = expanded ? "⌄" : "⌃";
    });
  });

  document.querySelectorAll(".detail-tab").forEach(tab => {
    tab.addEventListener("click", () => {
      document.querySelectorAll(".detail-tab").forEach(item => {
        item.classList.remove("active");
      });
      tab.classList.add("active");
    });
  });
});
</script>

<?php get_footer(); ?>