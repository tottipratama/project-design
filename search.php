<?php
get_header();

$search_term = get_search_query();
?>

<main class="site-search-page">
  <div class="site-search-inner">
    <header class="site-search-header">
      <p class="site-search-eyebrow">Fresh Consultant</p>
      <h1>Hasil pencarian</h1>

      <form
        class="site-search-form"
        role="search"
        method="get"
        action="<?php echo esc_url(home_url('/')); ?>"
      >
        <label for="siteSearchInput">Cari di situs</label>
        <div class="site-search-controls">
          <input
            id="siteSearchInput"
            type="search"
            name="s"
            value="<?php echo esc_attr($search_term); ?>"
            placeholder="Masukkan kata kunci"
            required
          >
          <button type="submit">Cari</button>
        </div>
      </form>

      <?php if ($search_term !== '') : ?>
        <p class="site-search-summary">
          Menampilkan hasil untuk <strong><?php echo esc_html($search_term); ?></strong>
        </p>
      <?php endif; ?>
    </header>

    <?php if (have_posts()) : ?>
      <section class="site-search-results" aria-label="Hasil pencarian">
        <?php while (have_posts()) : the_post(); ?>
          <?php
          $post_type_object = get_post_type_object(get_post_type());
          $excerpt = get_the_excerpt();
          ?>
          <article class="site-search-result">
            <div class="site-search-result-meta">
              <span>
                <?php echo esc_html($post_type_object ? $post_type_object->labels->singular_name : 'Konten'); ?>
              </span>
              <time datetime="<?php echo esc_attr(get_the_date(DATE_W3C)); ?>">
                <?php echo esc_html(get_the_date()); ?>
              </time>
            </div>

            <h2>
              <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
            </h2>

            <?php if ($excerpt !== '') : ?>
              <p><?php echo esc_html(wp_trim_words(wp_strip_all_tags($excerpt), 32)); ?></p>
            <?php endif; ?>

            <a class="site-search-result-link" href="<?php the_permalink(); ?>">Buka halaman</a>
          </article>
        <?php endwhile; ?>
      </section>

      <?php
      the_posts_pagination(
        array(
          'mid_size'  => 1,
          'prev_text' => 'Sebelumnya',
          'next_text' => 'Berikutnya',
        )
      );
      ?>
    <?php else : ?>
      <p class="site-search-empty" role="status">
        Tidak ada hasil yang cocok. Coba kata kunci lain.
      </p>
    <?php endif; ?>
  </div>
</main>

<?php get_footer(); ?>
