<?php
/*
 * Template Name: Aktivitas
 */

get_header();

$paged = max(1, get_query_var('paged'), get_query_var('page'));

$search_query = isset($_GET['s'])
  ? sanitize_text_field(wp_unslash($_GET['s']))
  : '';

$category_slug = isset($_GET['kategori'])
  ? sanitize_title(wp_unslash($_GET['kategori']))
  : '';

$query_args = [
  'post_type'      => 'post',
  'post_status'    => 'publish',
  'posts_per_page' => 6,
  'paged'          => $paged,
];

if ($search_query !== '') {
  $query_args['s'] = $search_query;
}

if ($category_slug !== '') {
  $query_args['category_name'] = $category_slug;
}

$activities = new WP_Query($query_args);
?>

<main class="activities-page" id="aktivitas">
  <section class="activities-hero">
    <span class="eyebrow">AKTIVITAS KAMI</span>
    <h1>Belajar, berkolaborasi,<br><span>dan bertumbuh bersama.</span></h1>
    <p>
      Ikuti berbagai kegiatan Fresh Consultant dalam mendukung peningkatan
      kompetensi, keselamatan kerja, dan pengembangan profesional.
    </p>
  </section>

  <section class="activities-content">
    <form class="activities-toolbar" method="get" action="<?php echo esc_url(get_permalink()); ?>">
      <div class="activity-filters" aria-label="Filter aktivitas">
        <a
          class="activity-filter <?php echo $category_slug === '' ? 'active' : ''; ?>"
          href="<?php echo esc_url(get_permalink()); ?>"
        >Semua Aktivitas</a>

        <?php
        $categories = get_categories([
          'hide_empty' => true,
        ]);

        foreach ($categories as $category) :
          $is_active = $category_slug === $category->slug;
        ?>
          <a
            class="activity-filter <?php echo $is_active ? 'active' : ''; ?>"
            href="<?php echo esc_url(add_query_arg('kategori', $category->slug, get_permalink())); ?>"
          ><?php echo esc_html($category->name); ?></a>
        <?php endforeach; ?>
      </div>

      <label class="activity-search">
        <span aria-hidden="true">⌕</span>
        <input
          type="search"
          name="s"
          placeholder="Cari aktivitas..."
          value="<?php echo esc_attr($search_query); ?>"
        >
        <button type="submit" class="screen-reader-text">Cari aktivitas</button>
      </label>
    </form>

    <?php if ($activities->have_posts()) : ?>
      <div class="activities-grid">
        <?php
        $activity_index = 0;

        while ($activities->have_posts()) :
          $activities->the_post();

          $post_categories = get_the_category();
          $category_name = !empty($post_categories)
            ? $post_categories[0]->name
            : 'Aktivitas';

          $status = get_post_meta(get_the_ID(), 'activity_status', true);
          $status = $status ?: 'Selesai';

          $location = get_post_meta(get_the_ID(), 'activity_location', true);
        ?>
          <article class="activity-card <?php echo $activity_index === 0 ? 'activity-featured' : ''; ?>">
            <a
              href="<?php the_permalink(); ?>"
              class="activity-image"
              aria-label="<?php echo esc_attr('Lihat aktivitas: ' . get_the_title()); ?>"
            >
              <?php if (has_post_thumbnail()) : ?>
                <?php the_post_thumbnail('large', ['alt' => esc_attr(get_the_title())]); ?>
              <?php else : ?>
                <span class="activity-image-placeholder" aria-hidden="true"></span>
              <?php endif; ?>

              <span class="activity-status <?php echo strtolower($status) === 'akan datang' ? 'status-upcoming' : ''; ?>">
                <?php echo esc_html($status); ?>
              </span>
            </a>

            <div class="activity-info">
              <div class="activity-meta">
                <span><?php echo esc_html(get_the_date('j F Y')); ?></span>
                <span aria-hidden="true">•</span>
                <span><?php echo esc_html($location ?: 'Indonesia'); ?></span>
              </div>

              <span class="activity-category"><?php echo esc_html($category_name); ?></span>

              <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>

              <p><?php echo esc_html(wp_trim_words(get_the_excerpt(), 24)); ?></p>

              <a class="activity-link" href="<?php the_permalink(); ?>">
                Lihat detail <span aria-hidden="true">→</span>
              </a>
            </div>
          </article>
        <?php
          $activity_index++;
        endwhile;
        ?>
      </div>

      <?php
      $pagination = paginate_links([
        'total'     => $activities->max_num_pages,
        'current'   => $paged,
        'type'      => 'list',
        'prev_text' => '‹',
        'next_text' => '›',
        'add_args'  => array_filter([
          's'        => $search_query,
          'kategori' => $category_slug,
        ]),
      ]);

      if ($pagination) :
      ?>
        <nav class="activities-pagination" aria-label="Navigasi halaman aktivitas">
          <?php echo wp_kses_post($pagination); ?>
        </nav>
      <?php endif; ?>

    <?php else : ?>
      <p class="no-activities">Belum ada aktivitas yang cocok.</p>
    <?php endif; ?>

    <?php wp_reset_postdata(); ?>
  </section>

  <section class="activities-cta">
    <div>
      <span class="eyebrow">IKUT BERKOLABORASI</span>
      <h2>Rencanakan kegiatan pelatihan bersama kami.</h2>
      <p>Kami siap membantu menyesuaikan program dengan kebutuhan tim Anda.</p>
    </div>
    <a href="#kontak" class="activities-button">
      Hubungi Kami <span aria-hidden="true">→</span>
    </a>
  </section>
</main>

<?php get_footer(); ?>