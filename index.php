<?php
get_header();
?>

<main id="primary" class="site-main">
  <?php if (have_posts()) : ?>
    <?php while (have_posts()) : the_post(); ?>
      <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
        <header class="entry-header">
          <h1 class="entry-title"><?php the_title(); ?></h1>
        </header>

        <div class="entry-content">
          <?php
          the_content();

          wp_link_pages([
            'before' => '<nav class="page-links">' . esc_html__('Pages:', 'project-design'),
            'after'  => '</nav>',
          ]);
          ?>
        </div>
      </article>
    <?php endwhile; ?>
  <?php else : ?>
    <p><?php esc_html_e('Belum ada konten untuk ditampilkan.', 'project-design'); ?></p>
  <?php endif; ?>
</main>

<?php get_footer(); ?>
