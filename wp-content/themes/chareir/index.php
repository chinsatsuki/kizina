<?php get_header(); ?>

<main id="primary" class="site-main">
  <!-- HERO セクション -->
  <section class="hero">
    <div class="hero-inner">
      <!-- 左側：テキスト＋CTA -->
      <div class="hero-text">
        <h4>「外見が変わる」、「内面が変わる」、「人生が変わる」</h4>
        <h1>
          すべての女性に<br>
輝きを届けるサロン
        </h1>
        <a href="<?php echo esc_url(home_url('/salon')); ?>" class="cta-button">
          サロンを予約
        </a>
      </div>
      <!-- 右側：画像 -->
      <div class="hero-image">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/header-image.png" width="705" height="705" alt="パリスデスキン" loading="eager" fetchpriority="high" decoding="async" >
      </div>
    </div>

    <!-- 下部バナー：最新投稿 -->
    <div class="wrapper">
      <div class="hero-news-banner">
        <?php
        $news_query = new WP_Query(array(
          'post_type' => 'news',
          'posts_per_page' => 1,
          'orderby' => 'date',
          'order' => 'DESC',
        ));
        if ($news_query->have_posts()):
          $news_query->the_post();
          ?>
          <div class="news-header">
            <div class="news-left">
              <h2>News</h2>
              <a href="<?php the_permalink(); ?>" class="news-more">MORE</a>
            </div>
            <div class="news-right">
              <span class="news-label"><?php echo post_type_archive_title('', false); // 动态输出 “NEWS” ?></span>
              <span class="news-date"><?php echo get_the_date('Y年m月d日'); ?></span>
              <h3 class="news-title"><?php the_title(); ?></h3>
              <p class="news-excerpt"><?php echo wp_trim_words(get_the_excerpt(), 30, '…'); ?></p>
            </div>

          </div>
        </div>
        <?php
        endif;
        wp_reset_postdata();
        ?>
    </div>

  </section>

  <!-- SERVICES セクション -->
  <section class="services-section" data-aos="fade-up">
    <div class="wrapper services-inner">
      <div class="section-tittle left">
        <h2>SERVICES</h2>
        <h4>トータルメニューをご用意</h4>
      </div>
      <div class="services-cards">
        <a href="<?php echo esc_url(home_url('/services/hairremoval')); ?>" class="service-card" onclick="gtag('event', 'click_service_card', {
  'event_category': 'service',
  'event_label': 'hair removal',
  'value': 1
});">
          <img src="<?php echo get_template_directory_uri(); ?>/assets/svg/脱毛.svg" alt="脱毛">
          <h3>脱毛</h3>
        </a>

        <a href="<?php echo esc_url(home_url('/services/facial')); ?>" class="service-card" onclick="gtag('event', 'click_service_card', {
  'event_category': 'service',
  'event_label': 'facial',
  'value': 1
});">
          <img src="<?php echo get_template_directory_uri(); ?>/assets/svg/フェイシャル.svg" alt="フェイシャル">
          <h3>フェイシャル</h3>
        </a>

        <a href="<?php echo esc_url(home_url('/services/slimming')); ?>" class="service-card" onclick="gtag('event', 'click_service_card', {
  'event_category': 'service',
  'event_label': 'slimming',
  'value': 1
});">
          <img src="<?php echo get_template_directory_uri(); ?>/assets/svg/瘦身.svg" alt="瘦身">
          <h3>瘦身</h3>
        </a>

        <a href="<?php echo esc_url(home_url('/services/eyelash')); ?>" class="service-card" onclick="gtag('event', 'click_service_card', {
  'event_category': 'service',
  'event_label': 'eyelash',
  'value': 1
});">
          <img src="<?php echo get_template_directory_uri(); ?>/assets/svg/アイラッシュ.svg" alt="アイラッシュ">
          <h3>アイラッシュ</h3>
        </a>

      </div>
    </div>
  </section>

  <!-- SALON セクション -->
  <section class="salon-section" data-aos="fade-up">
    <div class="wrapper salon-inner">
      <!-- 左側：画像＋テキスト -->
      <div class="salon-box">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/about-space.jpg" alt="サロン内観">
        <div class="salon-text">
          <p>
            シャレール（Chareir）は、先端の美肌マシンとプロの技術で、内側から外側まで女性の美をトータルサポート。肌質やライフスタイルに合わせた最適なケアを、くつろぎの空間でご提供します。
          </p>
        </div>
      </div>
      <!-- 右側：タイトル＋ボタン -->
      <div class="section-tittle right">
        <h2>SALON</h2>
        <h4>サロンのこだわり</h4>
        <a href="<?php echo esc_url(home_url('/about')); ?>" class="more-button">シャレールを知る</a>
      </div>
    </div>
  </section>

  <!-- CAMPAIGN セクション -->
  <section class="campaign-section" data-aos="fade-up">
    <div class="wrapper campaign-inner">
      <div class="section-tittle left">
        <h2>CAMPAIGN</h2>
        <h4>お得なキャンペーン</h4>
        <a href="<?php echo esc_url(home_url('/?category_name=キャンペーン')); ?>" class="more-button">最新キャンペーンはこちら</a>
      </div>
      <div class="campaign-box">
        <div class="banner-label"><span>★</span>初回限定<span>★</span></div>
        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/campaign-image.png" alt="キャンペーンイメージ"
          class="campaign-img">
        <a href="<?php echo esc_url(home_url('/campaign/details')); ?>" class="cta-button">詳細はこちら</a>
      </div>
    </div>
  </section>

  <!-- SALON セクション -->
  <section class="salon-section" data-aos="fade-up">
    <div class="wrapper">
      <div class="section-tittle center">
        <h2>SALON</h2>
        <h4>店舗一覧</h4>
      </div>

      <!-- カード群 -->
      <div class="salon-cards">
        <div class="salon-card">
          <div class="salon-image-container">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/masa21.jpg" alt="岐阜マーサ21店">
            <div class="salon-icons">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/svg/datsumo.svg" alt="脱毛">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/svg/facial.svg" alt="フェイシャル">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/svg/slimming.svg" alt="瘦身">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/svg/eyelash.svg" alt="アイラッシュ">
            </div>
          </div>
          <div class="salon-info">
            <h3>新潟青山店</h3>
            <div class="salon-address">
              <span class="mini-tittle">住所</span><br>
              〒950-2022
新潟県新潟市西区青山１丁目１－１７<br>　
ヤマトビル２Ｆ　3号室
            </div>
            <div class="salon-phone">
              <span class="mini-tittle">電話番号</span><br>025-378-1380
            </div>
            <div class="salon-hours">
              <span class="mini-tittle">営業時間</span><br>平日 10:00 - 20:00
            </div>
            <a href="https://beauty.hotpepper.jp/kr/slnH000249313/" class="reserve-button" target="_blank"
              rel="noopener noreferrer">
              この店を予約</a>
          </div>
        </div>


        <div class="salon-card">
          <div class="salon-image-container">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/washinomiya.jpg" alt="アリオ鷲宮">
            <div class="salon-icons">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/svg/datsumo.svg" alt="脱毛">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/svg/facial.svg" alt="フェイシャル">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/svg/slimming.svg" alt="瘦身">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/svg/eyelash.svg" alt="アイラッシュ">
            </div>
          </div>
          <div class="salon-info">
            <h3>アリオ鷲宮店</h3>
            <div class="salon-address">
              <span class="mini-tittle">住所</span><br>
              〒340-0212
埼玉県久喜市久本寺谷田７−１<br> アリオ鷲宮1F
            </div>
            <div class="salon-phone">
              <span class="mini-tittle">電話番号</span><br>0480-53-5907
            </div>
            <div class="salon-hours">
              <span class="mini-tittle">営業時間</span><br>平日 10:00 - 21:00
            </div>
            <a href="https://beauty.hotpepper.jp/kr/slnH000358057/" class="reserve-button" target="_blank"
              rel="noopener noreferrer">
              この店を予約</a>
          </div>
        </div>


        <div class="salon-card">
          <div class="salon-image-container">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/shibada.jpg" alt="新発田店">
            <div class="salon-icons">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/svg/datsumo.svg" alt="脱毛">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/svg/facial.svg" alt="フェイシャル">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/svg/slimming.svg" alt="瘦身">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/svg/eyelash.svg" alt="アイラッシュ">
            </div>
          </div>
          <div class="salon-info">
            <h3>新発田店</h3>
            <div class="salon-address">
              <span class="mini-tittle">住所</span><br>
              〒957-0062  新潟県新発田市富塚町１丁目５−１７
            </div>
            <div class="salon-phone">
              <span class="mini-tittle">電話番号</span><br>0254-20-7768
            </div>
            <div class="salon-hours">
              <span class="mini-tittle">営業時間</span><br>10:00–20:00
            </div>
            <a href="https://beauty.hotpepper.jp/kr/slnH000762273/" class="reserve-button" target="_blank"
              rel="noopener noreferrer">
              この店を予約</a>
          </div>
        </div>


        <div class="salon-card">
          <div class="salon-image-container">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/washinomiya.jpg" alt="Homme鷲宮店(For MEN)">
            <div class="salon-icons">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/svg/datsumo.svg" alt="脱毛">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/svg/facial.svg" alt="フェイシャル">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/svg/slimming.svg" alt="瘦身">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/svg/eyelash.svg" alt="アイラッシュ">
            </div>
          </div>
          <div class="salon-info">
            <h3>Homme鷲宮店(For MEN)</h3>
            <div class="salon-address">
              <span class="mini-tittle">住所</span><br>
              〒340-0212
埼玉県久喜市久本寺谷田７−１<br> アリオ鷲宮1F
            </div>
            <div class="salon-phone">
              <span class="mini-tittle">電話番号</span><br>0480-53-5907
            </div>
            <div class="salon-hours">
              <span class="mini-tittle">営業時間</span><br>平日 10:00 - 21:00
            </div>
            <a href="https://beauty.hotpepper.jp/kr/slnH000358057/" class="reserve-button" target="_blank"
              rel="noopener noreferrer">
              この店を予約</a>
          </div>
        </div>
      </div>

      <!-- MORE ボタン -->
      <div class="more-wrapper">
        <a href="<?php echo esc_url(home_url('/salon')); ?>" class="more-button">すべてのサロンを見る</a>
      </div>
    </div>
  </section>






</main>


<?php get_footer(); ?>