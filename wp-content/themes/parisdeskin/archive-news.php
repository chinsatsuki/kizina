<?php
/* Template Name: News */
get_header();
?>

<main class="news-page">
  <!-- ページヒーロー -->
  <section class="page-hero page-hero-sub">
    <div class="wrapper">
      <h1 class="page-title">NEWS</h1>
      <h2 class="page-subtitle">お知らせ</h2>
    </div>
  </section>
  <section class="breadcrumb">
    <div class="wrapper">
      <?php the_breadcrumb(); ?>
    </div>

  </section>

  <!-- メイン + サイドバー -->
  <div class="wrapper news-content">
    <section class="news-list">
      <?php if (have_posts()): ?>
        <?php while (have_posts()):
          the_post(); ?>
          <article class="news-card">
            <a href="<?php the_permalink(); ?>" class="card-link">

              <?php if (has_post_thumbnail()): ?>
                <div class="card-thumb">
                  <?php the_post_thumbnail('medium'); ?>
                </div>
              <?php endif; ?>

              <div class="card-body">
                <div class="card-section">
                  <time class="card-date">
                    <?php echo get_the_date('Y年n月j日'); ?>
                  </time>
                  <?php
                  $cats = get_the_terms(get_the_ID(), 'category');
                  if ($cats && !is_wp_error($cats)) {
                    echo '<div class="card-cat">' . esc_html($cats[0]->name) . '</div>';
                  }
                  ?>
                </div>
                <h3 class="card-title"><?php the_title(); ?></h3>
              </div>
            </a>
          </article>
        <?php endwhile; ?>

      <?php else: ?>
        <p>まだお知らせがありません。</p>
      <?php endif; ?>
    </section>

    <!-- 右 -->
    <aside class="news-sidebar">
      <div class="widget widget_categories">
        <h4>CATEGORY</h4>
        <?php
        $cats = get_categories(array(
          'hide_empty' => true,
        ));

        if (!empty($cats)):
          ?>
          <ul>
            <?php foreach ($cats as $cat): ?>
              <li>
                <a href="<?php echo esc_url(get_post_type_archive_link('news') . '?category_name=' . $cat->slug); ?>">
                  <?php echo esc_html($cat->name); ?>
                </a>
              </li>
            <?php endforeach; ?>
          </ul>
          <?php
        endif;
        ?>
      </div>

      <!-- ARCHIVE -->
      <div class="widget widget_archive_years">
        <h4>ARCHIVE</h4>
        <ul>
          <?php
          global $wpdb;
          $years = $wpdb->get_col("
            SELECT DISTINCT YEAR(post_date)
            FROM {$wpdb->posts}
            WHERE post_type='news' AND post_status='publish'
            ORDER BY post_date DESC
          ");
          foreach ($years as $y) {
            printf(
              '<li><a href="%s?year=%d">%d年</a></li>',
              esc_url(get_post_type_archive_link('news')),
              intval($y),
              intval($y)
            );
          }
          ?>
        </ul>
      </div>
    </aside>

  </div><!-- /.news-content -->

  <!-- 汎用 CTA バナー -->
  <section class="generic-cta" data-aos="fade-up">
    <div class="wrapper">
      <div class="cta-inner">
        <a href="<?php echo esc_url(home_url('/campaign')); ?>" class="campaign-link">
          <img src="<?php echo get_template_directory_uri(); ?>/assets/images/campaign-image.jpg" alt="キャンペーンイメージ">
        </a>
        <div class="cta-buttons">
          <a href="<?php echo esc_url(home_url('/salon')); ?>" class="cta-button">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/svg/shop.svg" alt="" class="cta-icon">
            サロン一覧へ
          </a>
          <a href="<?php echo esc_url(home_url('/contact')); ?>" class="cta-button alt">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/svg/form.svg" alt="" class="cta-icon">
            お問い合わせ
          </a>
        </div>
      </div>
    </div>
  </section>

</main>
<?php get_footer(); ?>