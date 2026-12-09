<?php
/*
 * Template Name: Artikel
 */

get_header();

$paged = max(1, get_query_var('paged'), get_query_var('page'));

$articles = new WP_Query([
  'post_type'      => 'post',
  'post_status'    => 'publish',
  'posts_per_page' => 6,
  'paged'          => $paged,
]);
?>

<main class="articles-page" id="artikel">
  <section class="articles-hero">
    <span class="eyebrow">WAWASAN &amp; INFORMASI</span>
    <h1>Artikel dan insight<br><span>untuk dunia kerja.</span></h1>
    <p>
      Temukan informasi, panduan, dan wawasan seputar K3,
      pelatihan, serta pengembangan kompetensi profesional.
    </p>
  </section>

  <section class="articles-section">
    <form class="articles-toolbar" method="get" action="<?php echo esc_url(get_permalink()); ?>">
      <div class="article-categories" aria-label="Kategori artikel">
        <a
          class="category-button <?php echo empty($_GET['kategori']) ? 'active' : ''; ?>"
          href="<?php echo esc_url(get_permalink()); ?>"
        >Semua</a>

        <?php
        $categories = get_categories([
          'hide_empty' => true,
        ]);

        foreach ($categories as $category) :
          $selected = isset($_GET['kategori'])
            && sanitize_title(wp_unslash($_GET['kategori'])) === $category->slug;
        ?>
          <a
            class="category-button <?php echo $selected ? 'active' : ''; ?>"
            href="<?php echo esc_url(add_query_arg('kategori', $category->slug, get_permalink())); ?>"
          >
            <?php echo esc_html($category->name); ?>
          </a>
        <?php endforeach; ?>
      </div>

      <label class="article-search">
        <span aria-hidden="true">⌕</span>
        <input
          type="search"
          name="s"
          placeholder="Cari artikel..."
          value="<?php echo isset($_GET['s']) ? esc_attr(sanitize_text_field(wp_unslash($_GET['s']))) : ''; ?>"
        >
        <button type="submit" class="screen-reader-text">Cari</button>
      </label>
    </form>

    <?php
    $query_args = [
      'post_type'      => 'post',
      'post_status'    => 'publish',
      'posts_per_page' => 6,
      'paged'          => $paged,
    ];

    if (!empty($_GET['s'])) {
      $query_args['s'] = sanitize_text_field(wp_unslash($_GET['s']));
    }

    if (!empty($_GET['kategori'])) {
      $query_args['category_name'] = sanitize_title(wp_unslash($_GET['kategori']));
    }

    $articles = new WP_Query($query_args);
    ?>

    <?php if ($articles->have_posts()) : ?>
      <div class="articles-grid">
        <?php
        $article_index = 0;

        while ($articles->have_posts()) :
          $articles->the_post();

          $article_categories = get_the_category();
          $category_name = !empty($article_categories)
            ? $article_categories[0]->name
            : 'Artikel';

          $reading_minutes = max(
            1,
            (int) ceil(str_word_count(wp_strip_all_tags(get_the_content())) / 200)
          );
        ?>
          <article class="article-card <?php echo $article_index === 0 ? 'featured-article' : ''; ?>">
            <a class="article-image" href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr('Baca: ' . get_the_title()); ?>">
              <?php if (has_post_thumbnail()) : ?>
                <?php the_post_thumbnail('large', ['alt' => esc_attr(get_the_title())]); ?>
              <?php else : ?>
                <span class="article-image-placeholder" aria-hidden="true"></span>
              <?php endif; ?>
              <span class="article-tag"><?php echo esc_html($category_name); ?></span>
            </a>

            <div class="article-info">
              <div class="article-meta">
                <span><?php echo esc_html(get_the_date('j F Y')); ?></span>
                <span aria-hidden="true">•</span>
                <span><?php echo esc_html($reading_minutes); ?> menit baca</span>
              </div>

              <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>

              <p><?php echo esc_html(wp_trim_words(get_the_excerpt(), 24)); ?></p>

              <a class="read-more" href="<?php the_permalink(); ?>">
                Baca selengkapnya <span aria-hidden="true">→</span>
              </a>
            </div>
          </article>
        <?php
          $article_index++;
        endwhile;
        ?>
      </div>

      <?php
      $pagination = paginate_links([
        'total'     => $articles->max_num_pages,
        'current'   => $paged,
        'type'      => 'list',
        'prev_text' => '‹',
        'next_text' => '›',
      ]);

      if ($pagination) :
      ?>
        <nav class="pagination" aria-label="Navigasi halaman artikel">
          <?php echo wp_kses_post($pagination); ?>
        </nav>
      <?php endif; ?>

    <?php else : ?>
      <p class="no-articles">Belum ada artikel yang cocok.</p>
    <?php endif; ?>

    <?php wp_reset_postdata(); ?>
  </section>
</main>

<?php get_footer(); ?>