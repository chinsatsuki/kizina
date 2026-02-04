<?php
// archive-craftsman.php
get_header(); ?>

<main id="main" class="site-main">

  <!-- 一、Banner -->
  <section class="page-banner">
    <div class="wrapper">
      <h1 class="page-title">作り手一覧</h1>
      <span class="page-sub">CRAFTMEN</span>
    </div>
  </section>

  <!-- 二、マップ -->
  <section class="page-map">
    <div class="wrapper">
      <img
        src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/svg/japanmap.svg' ); ?>"
        alt="日本地図"
      >
    </div>
  </section>

  <!-- 三、職人カード一覧 -->
  <section class="craftsmen-section">
    <div class="wrapper">
      <div class="craftsmen-grid">

        <?php

        $all_craftsmen = new WP_Query( array(
          'post_type'      => 'craftsman',
          'posts_per_page' => -1,
          'orderby'        => 'menu_order',
          'order'          => 'ASC',
        ) );

        if ( $all_craftsmen->have_posts() ) :
          while ( $all_craftsmen->have_posts() ) : $all_craftsmen->the_post(); ?>
            <div class="craftsman-card">
              <div class="card-image">
                <?php the_post_thumbnail( 'medium' ); ?>
                <div class="card-title"><?php the_title(); ?></div>
              </div>
              <div class="card-content">
                <p class="card-desc"><?php echo get_the_excerpt(); ?></p>
                <a href="<?php echo esc_url( get_permalink() ); ?>"
                   class="btn-detail">詳細を見る</a>
              </div>
            </div>
          <?php endwhile;
          wp_reset_postdata();
        else : ?>
          <p>現在、登録されている職人はいません。</p>
        <?php endif; ?>

      </div>
    </div>
  </section>

</main>

<?php get_footer(); ?>
