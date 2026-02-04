<?php
/* Template Name: Salon*/
get_header();
?>

<main class="salon-page">
  <!-- ページヒーロー -->
  <section class="page-hero page-hero-sub">
    <div class="wrapper">
      <h1 class="page-title">SALON</h1>
      <h2 class="page-subtitle">サロン一覧</h2>
    </div>
  </section>
  <section class="breadcrumb">
    <div class="wrapper">
      <?php the_breadcrumb(); ?>
    </div>

  </section>

  <!-- サロン一覧 -->
  <section class="salon-list">
    <div class="wrapper">
      <div data-aos="fade-up">
        <!-- 1.新潟青山店 -->
        <h2 class="salon-store-title">新潟青山店</h2>
        <div class="salon-card">
          <div class="salon-card-inner">

            <!-- 左側：画像＋サービスアイコン（一列） -->
            <div class="image-wrap">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/images/masa21.jpg" alt="新潟青山店">
              <div class="salon-icons">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/svg/datsumo.svg" alt="脱毛">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/svg/facial.svg" alt="フェイシャル">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/svg/slimming.svg" alt="瘦身">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/svg/eyelash.svg" alt="アイラッシュ">
              </div>
            </div>
            <!-- 右側：情報 -->
            <div class="info-wrap">
              <div class="info-map">
                <a href="https://maps.app.goo.gl/wszKtuztRCBKWAWy7" class="map-link" target="_blank">GOOGLEMAP</a>
              </div>
              <div class="info-item">
                <h4>所在地</h4>
                <p>〒950-2022 新潟県新潟市西区青山１丁目１－１７ ヤマトビル２Ｆ　3号室</p>
              </div>
              <div class="info-item">
                <h4>電話番号</h4>
                <p>025-378-1380</p>
              </div>
              <div class="info-item">
                <h4>営業時間</h4>
                <p>10:00–20:00</p>
              </div>

              <!-- 图标链接 -->
              <div class="info-item info-links">
                <a href="https://beauty.hotpepper.jp/kr/slnH000249313/" target="_blank">
                  <img src="<?php echo get_template_directory_uri(); ?>/assets/images/hotpepper.png" alt="HotPepper">
                </a>
                <a href="https://line.me/" target="_blank">
                  <img src="<?php echo get_template_directory_uri(); ?>/assets/images/line.png" alt="LINE">
                </a>
              </div>
            </div>

          </div>
        </div>
      </div>

      <div data-aos="fade-up">
        <!-- 2. アリオ鷲宮店 -->
        <h2 class="salon-store-title">アリオ鷲宮店</h2>
        <div class="salon-card">
          <div class="salon-card-inner">
            <div class="image-wrap">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/images/washinomiya.jpg" alt="アリオ鷲宮店">
              <div class="salon-icons">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/svg/datsumo.svg" alt="脱毛">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/svg/facial.svg" alt="フェイシャル">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/svg/slimming.svg" alt="瘦身">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/svg/eyelash.svg" alt="アイラッシュ">
              </div>
            </div>
            <div class="info-wrap">
              <div class="info-map">
                <a href="https://maps.app.goo.gl/VEZxAG2Lf9QC6sFRA" class="map-link" target="_blank">GOOGLEMAP</a>
              </div>
              <div class="info-item">
                <h4>所在地</h4>
                <p>〒340-0212　埼玉県久喜市久本寺谷田７−１　アリオ鷲宮1F</p>
              </div>
              <div class="info-item">
                <h4>電話番号</h4>
                <p>0480-53-5907</p>
              </div>
              <div class="info-item">
                <h4>営業時間</h4>
                <p>10:00–21:00</p>
              </div>

              <div class="info-item info-links">
                <a href="https://beauty.hotpepper.jp/kr/slnH000358057/" target="_blank">
                  <img src="<?php echo get_template_directory_uri(); ?>/assets/images/hotpepper.png" alt="HotPepper">
                </a>
                <a href="https://line.me/" target="_blank">
                  <img src="<?php echo get_template_directory_uri(); ?>/assets/images/line.png" alt="LINE">
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div data-aos="fade-up">
        <!-- 3. 新発田店 -->
        <h2 class="salon-store-title">新発田店</h2>
        <div class="salon-card">
          <div class="salon-card-inner">
            <div class="image-wrap">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/images/shibada.jpg" alt="新発田店">
              <div class="salon-icons">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/svg/datsumo.svg" alt="脱毛">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/svg/facial.svg" alt="フェイシャル">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/svg/slimming.svg" alt="瘦身">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/svg/eyelash.svg" alt="アイラッシュ">
              </div>
            </div>
            <div class="info-wrap">
              <div class="info-map">
                <a href="https://maps.app.goo.gl/oBTWhaPy2iTg4gb38" class="map-link" target="_blank">GOOGLEMAP</a>
              </div>
              <div class="info-item">
                <h4>所在地</h4>
                <p> 〒957-0062  新潟県新発田市富塚町１丁目５−１７</p>
              </div>
              <div class="info-item">
                <h4>電話番号</h4>
                <p>0254-20-7768</p>
              </div>
              <div class="info-item">
                <h4>営業時間</h4>
                <p>10:00–20:00</p>
              </div>

              <div class="info-item info-links">
                <a href="https://beauty.hotpepper.jp/kr/slnH000269265/?cstt=2" target="_blank">
                  <img src="<?php echo get_template_directory_uri(); ?>/assets/images/hotpepper.png" alt="HotPepper">
                </a>
                <a href="https://line.me/" target="_blank">
                  <img src="<?php echo get_template_directory_uri(); ?>/assets/images/line.png" alt="LINE">
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div data-aos="fade-up">
        <!-- 4. Homme鷲宮店 -->
        <h2 class="salon-store-title">Homme鷲宮店</h2>
        <div class="salon-card">
          <div class="salon-card-inner">
            <div class="image-wrap">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/images/washinomiya.jpg" alt="Homme鷲宮店">
              <div class="salon-icons">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/svg/datsumo.svg" alt="脱毛">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/svg/facial.svg" alt="フェイシャル">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/svg/slimming.svg" alt="瘦身">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/svg/eyelash.svg" alt="アイラッシュ">
              </div>
            </div>
            <div class="info-wrap">
              <div class="info-map">
                <a href="https://maps.app.goo.gl/VEZxAG2Lf9QC6sFRA" class="map-link" target="_blank">GOOGLEMAP</a>
              </div>
              <div class="info-item">
                <h4>所在地</h4>
                <p>〒340-0212　埼玉県久喜市久本寺谷田７−１　アリオ鷲宮1F</p>
              </div>
              <div class="info-item">
                <h4>電話番号</h4>
                <p>0480-53-5907</p>
              </div>
              <div class="info-item">
                <h4>営業時間</h4>
                <p>10:00–21:00</p>
              </div>

              <div class="info-item info-links">
                <a href="https://beauty.hotpepper.jp/kr/slnH000358057/" target="_blank">
                  <img src="<?php echo get_template_directory_uri(); ?>/assets/images/hotpepper.png" alt="HotPepper">
                </a>
                <a href="https://line.me/" target="_blank">
                  <img src="<?php echo get_template_directory_uri(); ?>/assets/images/line.png" alt="LINE">
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>



    </div>
  </section>


  </div>
  </section>



  <!-- 汎用 CTA バナー -->
  <section class="generic-cta" data-aos="fade-up">
    <div class="wrapper">
      <div class="cta-inner">
        <a href="<?php echo esc_url(home_url('/news-page/初めてご来店の方へ')); ?>" class="campaign-link">
          <img src="<?php echo get_template_directory_uri(); ?>/assets/images/campaign-image.png" alt="キャンペーンイメージ">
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