<?php
/**
 * The main template file
 *
 * @package Mister’s Market
 */

get_header();
?>

<main id="main" class="site-main">
  <div class="wrapper">
    <!-- HERO -->
    <section class="hero">
      <h1 class="hero-title">MAKER MARKET</h1>
      <h2 class="hero-sub">作り手の音</h2>
      <img src="<?php echo get_template_directory_uri(); ?>/assets/images/hero.png" alt="マーケットのイラスト">
      <div class="hero-text">
        <p>ここは、全国各地の作り手の技や製品が集まるマーケット。<br>
           作り手たちは全国各地、なかなか行けないあの地で、今日も腕を磨いています。<br>
           どんな人が、どんなところで、どんなものを作っているのか…<br>
           ぜひ覗いてみてください。</p>
      </div>
    </section>
      <!-- 職人一覧セクション ===== -->
  <section class="section-craftsmen">
    <div class="wrapper">
       <div class="section-header">
      <img
        src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/pic1.png' ); ?>"
        alt="<?php esc_attr_e( '職人一覧アイコン', 'mytheme' ); ?>"
        class="section-icon"
      >
      <div class="section-header-text">
  <h2 class="section-title">作り手一覧</h2>
  <p class="section-sub">CRAFTERS</p>
</div>
    </div>

<div class="wrapper">
    <div class="craftsmen-grid">

      <!-- カード 1 -->
      <div class="craftsman-card">
        <div class="card-image">
          <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/craftsman1.png"
               alt="職人1の写真">
          <h3 class="card-title">早川謙作</h3>
        </div>
        <div class="card-content">
          <p class="card-desc">
            木が大好き早川木工所
          </p>
          <a href="#" class="btn-detail">詳細を見る</a>
        </div>
      </div>

      <!-- カード 2 -->
      <div class="craftsman-card">
        <div class="card-image">
          <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/craftsman2.jpg"
               alt="職人2の写真">
          <h3 class="card-title">職人2</h3>
        </div>
        <div class="card-content">
          <p class="card-desc">
            自然の息吹を感じさせるデザインに仕上げました。
          </p>
          <a href="#" class="btn-detail">詳細を見る</a>
        </div>
      </div>

      <!-- カード 3 -->
      <div class="craftsman-card">
        <div class="card-image">
          <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/craftsman3.jpg"
               alt="職人3の写真">
          <h3 class="card-title">職人3</h3>
        </div>
        <div class="card-content">
          <p class="card-desc">
            伝統技法を現代風にアレンジした逸品です。
          </p>
          <a href="#" class="btn-detail">詳細を見る</a>
        </div>
      </div>

      <!-- カード 4 -->
      <div class="craftsman-card">
        <div class="card-image">
          <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/craftsman4.jpg"
               alt="職人4の写真">
          <h3 class="card-title">職人4</h3>
        </div>
        <div class="card-content">
          <p class="card-desc">
            耐久性と美しさを兼ね備えたハイクオリティ品。
          </p>
          <a href="#" class="btn-detail">詳細を見る</a>
        </div>
      </div>

    </div>
  </div>

      <!-- セクションボタン -->
      <div class="section-footer">
        <a
          href="<?php echo esc_url( home_url( '/craftsmen' ) ); ?>"
          class="btn-section"
        >
          <h3><?php esc_html_e( '職人一覧へ', 'mytheme' ); ?> →</h3>
        </a>
      </div>
    </div>
  </section>
  <!-- ===== End 職人一覧セクション ===== -->

<!-- ===== 職人厳選 PICK-UPS セクション ===== -->
<section class="section-pickups">
  <div class="wrapper">

    <div class="section-header">
      <img
        src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/pic2.png' ); ?>"
        alt="<?php esc_attr_e( '職人厳選アイコン', 'mytheme' ); ?>"
        class="section-icon"
      >
      <div class="section-header-text">
        <h2 class="section-title">作り手厳選</h2>
        <p class="section-sub">PICK-UPS</p>
      </div>
    </div>


    <!-- slider -->
    <div class="slider-container">
       <div class="slider-container">
      <div class="slider-track">
        <div class="pickup-item">
          <img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/mono1.jpg' ); ?>" alt="商品1">
          <p class="pickup-name">サークルプレート<br><span>Circle Plate</span></p>
          <p class="pickup-price">¥980</p>
        </div>
        <div class="pickup-item">
          <img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/mono2.png' ); ?>" alt="商品2">
          <p class="pickup-name">落し蓋<br><span>Drop Lid</span></p>
          <p class="pickup-price">¥980</p>
        </div>
        <div class="pickup-item">
          <img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/mono3.png' ); ?>" alt="商品3">
          <p class="pickup-name">カッティングボード<br><span>Cutting Board</span></p>
          <p class="pickup-price">¥980</p>
        </div>
        <div class="pickup-item">
          <img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/mono4.png' ); ?>" alt="商品4">
          <p class="pickup-name">陶器のカップ<br><span>Ceramic Cup</span></p>
          <p class="pickup-price">¥1,280</p>
        </div>
        <div class="pickup-item">
          <img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/mono5.png' ); ?>" alt="商品5">
          <p class="pickup-name">竹の箸<br><span>Bamboo Chopsticks</span></p>
          <p class="pickup-price">¥780</p>
        </div>
        <div class="pickup-item">
          <img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/mono6.png' ); ?>" alt="商品6">
          <p class="pickup-name">革のコースター<br><span>Leather Coaster</span></p>
          <p class="pickup-price">¥1,080</p>
        </div>
      </div>

    </div>
      <button class="slider-next" aria-label="次のアイテム">→</button>

  </div>

</section>

</main>

<?php
get_footer();
