<?php
/*
 * Template Name: Pendaftaran Pelatihan
 */

get_header();

$registration_success = isset($_GET['registration']) &&
    is_string($_GET['registration']) &&
    sanitize_key(wp_unslash($_GET['registration'])) === 'success';
?>

<main class="registration-page">
  <section class="registration-panel">
    <aside class="registration-aside">
      <div class="aside-copy">
        <h1>Pendaftaran<br>Pelatihan</h1>
        <p>Lengkapi data secara bertahap</p>
      </div>

      <img
        src="<?php echo esc_url(get_theme_file_uri('/assets/img/orang.png')); ?>"
        alt="Tenaga kerja menggunakan helm keselamatan"
        class="worker-image"
      >
    </aside>

    <div class="registration-content">
      <?php if ($registration_success) : ?>
        <p class="registration-success" role="status">
          Pendaftaran Anda berhasil disimpan.
        </p>
      <?php endif; ?>

      <h2>Daftarkan kebutuhan pelatihan Anda</h2>

      <div class="progress-bars" aria-label="Langkah 1 dari 3">
        <span class="progress-bar current" aria-current="step"></span>
        <span class="progress-bar"></span>
        <span class="progress-bar"></span>
      </div>

      <div class="progress-labels" aria-live="polite">
        <span data-progress-count>Langkah 1 dari 3</span>
        <span data-progress-label>Kebutuhan Pelatihan</span>
      </div>

      <form
        class="training-form"
        id="trainingRegistrationForm"
        data-registration-wizard
        action="<?php echo esc_url(admin_url('admin-post.php')); ?>"
        method="post"
      >
        <input type="hidden" name="action" value="fresh_submit_training_registration">
        <input type="hidden" name="registration_source" value="pendaftaran">
        <?php wp_nonce_field('fresh_training_registration', 'fresh_training_nonce'); ?>

        <section class="form-step" data-form-step data-step-label="Kebutuhan Pelatihan">
          <h3>Informasi Pelatihan</h3>
          <div class="form-fields">
            <label class="field">
              <span>Judul Pelatihan</span>
              <input
                type="text"
                name="judul_pelatihan"
                placeholder="Masukkan judul pelatihan"
              >
            </label>

            <label class="field">
              <span>Jumlah Peserta</span>
              <input
                type="number"
                name="jumlah_peserta"
                min="1"
                placeholder="Contoh: 10 peserta"
              >
            </label>

            <label class="field full-width">
              <span>Nama Perusahaan <b>*</b></span>
              <input
                type="text"
                name="nama_perusahaan"
                placeholder="Masukkan nama perusahaan"
                autocomplete="organization"
                required
              >
            </label>
          </div>
        </section>

        <section
          class="form-step"
          data-form-step
          data-step-label="Data Pemohon"
          hidden
        >
          <h3>Informasi Pemohon</h3>
          <div class="form-fields">
            <label class="field">
              <span>Nama Lengkap <b>*</b></span>
              <input
                type="text"
                name="nama_pemohon"
                placeholder="Masukkan nama lengkap"
                autocomplete="name"
                required
              >
            </label>

            <label class="field">
              <span>Jabatan</span>
              <input
                type="text"
                name="jabatan"
                placeholder="Masukkan jabatan"
                autocomplete="organization-title"
              >
            </label>

            <label class="field">
              <span>Email <b>*</b></span>
              <input
                type="email"
                name="email_pemohon"
                placeholder="nama@perusahaan.com"
                autocomplete="email"
                required
              >
            </label>

            <label class="field">
              <span>Nomor Telepon <b>*</b></span>
              <input
                type="tel"
                name="telepon_pemohon"
                inputmode="numeric"
                pattern="[0-9]+"
                title="Masukkan angka saja."
                data-digits-only
                placeholder="Contoh: 081234567890"
                autocomplete="tel"
                required
              >
            </label>
          </div>
        </section>

        <section
          class="form-step"
          data-form-step
          data-step-label="Konfirmasi"
          hidden
        >
          <h3>Tinjau dan Konfirmasi</h3>
          <dl class="registration-summary">
            <div>
              <dt>Judul Pelatihan</dt>
              <dd data-summary-value="judul_pelatihan">-</dd>
            </div>
            <div>
              <dt>Jumlah Peserta</dt>
              <dd data-summary-value="jumlah_peserta">-</dd>
            </div>
            <div>
              <dt>Nama Perusahaan</dt>
              <dd data-summary-value="nama_perusahaan">-</dd>
            </div>
            <div>
              <dt>Nama Lengkap</dt>
              <dd data-summary-value="nama_pemohon">-</dd>
            </div>
            <div>
              <dt>Jabatan</dt>
              <dd data-summary-value="jabatan">-</dd>
            </div>
            <div>
              <dt>Email</dt>
              <dd data-summary-value="email_pemohon">-</dd>
            </div>
            <div>
              <dt>Nomor Telepon</dt>
              <dd data-summary-value="telepon_pemohon">-</dd>
            </div>
          </dl>

          <label class="registration-consent">
            <input type="checkbox" name="persetujuan" value="1" required>
            <span>Saya telah memeriksa dan mengonfirmasi kebenaran data pendaftaran ini.</span>
          </label>
        </section>

        <div class="form-actions">
          <button type="button" class="previous-button" data-previous hidden>
            Sebelumnya
          </button>
          <button type="button" class="next-button" data-next>
            Selanjutnya <span aria-hidden="true">›</span>
          </button>
          <button type="submit" class="next-button submit-button" data-submit hidden>
            Kirim Pendaftaran <span aria-hidden="true">›</span>
          </button>
        </div>
      </form>
    </div>
  </section>
</main>

<?php get_footer(); ?>