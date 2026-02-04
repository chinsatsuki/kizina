<?php get_header(); ?>

<main id="primary" class="site-main">
	<!-- HERO セクション -->
<section class="hero">
  <div class="wrapper hero-inner">
    <!-- 左側：テキスト＋CTA -->
    <div class="hero-text">
      <h1>
        女性<span class="accent-text">の</span>きれい<span class="accent-text">を</span><br>
        トータル応援
      </h1>
      <a href="<?php echo esc_url( home_url( '/salon' ) ); ?>" class="cta-button">
        サロンを予約
      </a>
    </div>
    <!-- 右側：画像 -->
    <div class="hero-image">
      <img src="<?php echo get_template_directory_uri(); ?>/assets/images/header-image.png" alt="">
    </div>
  </div>

  <!-- 下部バナー：最新投稿 -->
   <div class="wrapper">
  <div class="hero-news-banner">
  <?php
    $news_query = new WP_Query( array(
      'post_type'      => 'news',
      'posts_per_page' => 1,
      'orderby'        => 'date',
      'order'          => 'DESC',
    ) );
    if ( $news_query->have_posts() ) :
      $news_query->the_post();
  ?>
    <div class="news-header">
       <div class="news-left">
      <h2>News</h2>
      <a href="<?php the_permalink(); ?>" class="news-more">MORE</a></div>
      <div class="news-right">
        <span class="news-label"><?php echo post_type_archive_title( '', false ); // 动态输出 “NEWS” ?></span>
      <span class="news-date"><?php echo get_the_date( 'Y年m月d日' ); ?></span>
      <h3 class="news-title"><?php the_title(); ?></h3>
    <p class="news-excerpt"><?php echo wp_trim_words( get_the_excerpt(), 30, '…' ); ?></p>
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
      <a href="<?php echo esc_url( home_url( '/services/hair-removal' ) ); ?>" class="service-card">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/svg/脱毛.svg" alt="脱毛">
        <h3>脱毛</h3>
      </a>
      <a href="<?php echo esc_url( home_url( '/services/facial' ) ); ?>" class="service-card">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/svg/フェイシャル.svg" alt="フェイシャル">
        <h3>フェイシャル</h3>
      </a>
      <a href="<?php echo esc_url( home_url( '/services/slimming' ) ); ?>" class="service-card">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/svg/瘦身.svg" alt="瘦身">
        <h3>瘦身</h3>
      </a>
      <a href="<?php echo esc_url( home_url( '/services/eyelash' ) ); ?>" class="service-card">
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
          Paris de Skinは、先端の美肌マシンとプロの技術で、内側から外側まで女性の美をトータルサポート。肌質やライフスタイルに合わせた最適なケアを、くつろぎの空間でご提供します。
        </p>
      </div>
    </div>
    <!-- 右側：タイトル＋ボタン -->
    <div class="section-tittle right">
      <h2>SALON</h2>
      <h4>サロンのこだわり</h4>
      <a href="<?php echo esc_url( home_url( '/about' ) ); ?>" class="more-button">MORE</a>
    </div>
  </div>
</section>

<!-- CAMPAIGN セクション -->
<section class="campaign-section" data-aos="fade-up">
  <div class="wrapper campaign-inner">
    <div class="section-tittle left">
      <h2>CAMPAIGN</h2>
      <h4>お得なキャンペーン</h4>
      <a href="<?php echo esc_url( home_url( '/?category_name=キャンペーン' ) ); ?>" class="more-button">MORE</a>
    </div>
    <div class="campaign-box">
      <div class="banner-label">★初回限定★</div>
      <img src="<?php echo get_template_directory_uri(); ?>/assets/images/campaign-image.jpg" alt="キャンペーンイメージ" class="campaign-img">
      <a href="<?php echo esc_url( home_url( '/campaign/details' ) ); ?>" class="cta-button">詳細はこちら</a>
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
          <h3>岐阜マーサ21店</h3>
          <div class="salon-address">
            <span class="mini-tittle">住所</span><br>
            〒502-8521 岐阜県岐阜市正木中1丁目2-1<br>
            イオン岐阜マーサ21店 3F
          </div>
          <div class="salon-phone">
            <span class="mini-tittle">電話番号</span><br>058-214-6388
          </div>
          <div class="salon-hours">
            <span class="mini-tittle">営業時間</span><br>平日 9:00 - 20:00
          </div>
          <a href="https://beauty.hotpepper.jp/kr/slnH000289450/" class="reserve-button" target="_blank" rel="noopener noreferrer">
  この店を予約</a>
        </div>
      </div>


      <div class="salon-card">
        <div class="salon-image-container">
          <img src="<?php echo get_template_directory_uri(); ?>/assets/images/kashi.jpg" alt="柏店">
          <div class="salon-icons">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/svg/datsumo.svg" alt="脱毛">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/svg/facial.svg" alt="フェイシャル">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/svg/slimming.svg" alt="瘦身">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/svg/eyelash.svg" alt="アイラッシュ">
          </div>
        </div>
        <div class="salon-info">
          <h3>イオン柏店</h3>
          <div class="salon-address">
            <span class="mini-tittle">住所</span><br>
            〒277-0854　千葉県柏市豊町2-5-25<br>
            イオンモール柏3F
          </div>
          <div class="salon-phone">
            <span class="mini-tittle">電話番号</span><br>04-7196-6365
          </div>
          <div class="salon-hours">
            <span class="mini-tittle">営業時間</span><br>平日 09:00 - 19:00
          </div>
          <a href="https://beauty.hotpepper.jp/kr/slnH000375935/" class="reserve-button" target="_blank" rel="noopener noreferrer">
  この店を予約</a>
        </div>
      </div>


      <div class="salon-card">
        <div class="salon-image-container">
          <img src="<?php echo get_template_directory_uri(); ?>/assets/images/kamatori.jpg" alt="鎌取店">
          <div class="salon-icons">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/svg/datsumo.svg" alt="脱毛">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/svg/facial.svg" alt="フェイシャル">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/svg/slimming.svg" alt="瘦身">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/svg/eyelash.svg" alt="アイラッシュ">
          </div>
        </div>
        <div class="salon-info">
          <h3>イオン鎌取店</h3>
          <div class="salon-address">
            <span class="mini-tittle">住所</span><br>
            〒266-0031　千葉県千葉市緑区おゆみ野3-16-1<br>
            イオンゆみ～る鎌取2F
          </div>
          <div class="salon-phone">
            <span class="mini-tittle">電話番号</span><br>01-2030-6321
          </div>
          <div class="salon-hours">
            <span class="mini-tittle">営業時間</span><br>9:00～21:00
          </div>
          <a href="https://beauty.hotpepper.jp/kr/slnH000318977/" class="reserve-button" target="_blank" rel="noopener noreferrer">
  この店を予約</a>
        </div>
      </div>


      <div class="salon-card">
        <div class="salon-image-container">
          <img src="<?php echo get_template_directory_uri(); ?>/assets/images/miyako.jpg" alt="宫古店">
          <div class="salon-icons">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/svg/datsumo.svg" alt="脱毛">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/svg/facial.svg" alt="フェイシャル">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/svg/slimming.svg" alt="瘦身">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/svg/eyelash.svg" alt="アイラッシュ">
          </div>
        </div>
        <div class="salon-info">
          <h3>宮古店</h3>
          <div class="salon-address">
            <span class="mini-tittle">住所</span><br>
            〒027-0076　岩手県宮古市栄町1番41-1号
          </div>
          <div class="salon-phone">
            <span class="mini-tittle">電話番号</span><br>0800-800-3854
          </div>
          <div class="salon-hours">
            <span class="mini-tittle">営業時間</span><br>平日 09:00 - 18:00
          </div>
          <a href="https://beauty.hotpepper.jp/kr/slnH000442760/" class="reserve-button" target="_blank" rel="noopener noreferrer">
  この店を予約</a>
        </div>
      </div>
    </div>

    <!-- MORE ボタン -->
    <div class="more-wrapper">
      <a href="<?php echo esc_url( home_url( '/salon' ) ); ?>" class="more-button">MORE</a>
    </div>
  </div>
</section>






</main>


<?php get_footer(); ?>
