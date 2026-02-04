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
        <!-- 1.イオン岐阜マーサ21店 -->
        <h2 class="salon-store-title">イオン岐阜マーサ21店</h2>
        <div class="salon-card">
          <div class="salon-card-inner">

            <!-- 左側：画像＋サービスアイコン（一列） -->
            <div class="image-wrap">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/images/masa21.jpg" alt="イオン岐阜マーサ21店">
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
                <a href="https://maps.app.goo.gl/R5EdYZpmP9gK4huV7" class="map-link" target="_blank">GOOGLEMAP</a>
              </div>
              <div class="info-item">
                <h4>所在地</h4>
                <p>〒502-8521 岐阜県岐阜市正木中1-2-1 イオン岐阜マーサ21店 3F</p>
              </div>
              <div class="info-item">
                <h4>電話番号</h4>
                <p>0120-71-6388</p>
              </div>
              <div class="info-item">
                <h4>営業時間</h4>
                <p>10:00–21:00</p>
              </div>
              <div class="info-item">
                <h4>お問い合わせ</h4>
                <p><a href="mailto:pds.masa@outlook.jp">pds.masa@outlook.jp</a></p>
              </div>
              <!-- 图标链接 -->
              <div class="info-item info-links">
                <a href="https://beauty.hotpepper.jp/kr/slnH000289450/" target="_blank">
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
        <!-- 2. イオン鎌取店 -->
        <h2 class="salon-store-title">イオン鎌取店</h2>
        <div class="salon-card">
          <div class="salon-card-inner">
            <div class="image-wrap">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/images/kamatori.jpg" alt="イオン鎌取店">
              <div class="salon-icons">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/svg/datsumo.svg" alt="脱毛">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/svg/facial.svg" alt="フェイシャル">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/svg/slimming.svg" alt="瘦身">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/svg/eyelash.svg" alt="アイラッシュ">
              </div>
            </div>
            <div class="info-wrap">
              <div class="info-map">
                <a href="https://maps.app.goo.gl/xRPTVTS4637Y7M9Z7" class="map-link" target="_blank">GOOGLEMAP</a>
              </div>
              <div class="info-item">
                <h4>所在地</h4>
                <p>〒266-0031 千葉県千葉市緑区おゆみ野3-1 イオン鎌取SC 1F</p>
              </div>
              <div class="info-item">
                <h4>電話番号</h4>
                <p>0120-30-6321</p>
              </div>
              <div class="info-item">
                <h4>営業時間</h4>
                <p>9:00–21:00</p>
              </div>
              <div class="info-item">
                <h4>お問い合わせ</h4>
                <p><a href="mailto:pds.kamatori@ioion.ne.jp">pds.kamatori@ioion.ne.jp</a></p>
              </div>
              <div class="info-item info-links">
                <a href="https://beauty.hotpepper.jp/kr/slnH000318977/" target="_blank">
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
        <!-- 3. イオン柏店 -->
        <h2 class="salon-store-title">イオン柏店</h2>
        <div class="salon-card">
          <div class="salon-card-inner">
            <div class="image-wrap">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/images/kashi.jpg" alt="イオン柏店">
              <div class="salon-icons">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/svg/datsumo.svg" alt="脱毛">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/svg/facial.svg" alt="フェイシャル">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/svg/slimming.svg" alt="瘦身">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/svg/eyelash.svg" alt="アイラッシュ">
              </div>
            </div>
            <div class="info-wrap">
              <div class="info-map">
                <a href="https://maps.app.goo.gl/5d7nEDStYgQaPtEp6" class="map-link" target="_blank">GOOGLEMAP</a>
              </div>
              <div class="info-item">
                <h4>所在地</h4>
                <p>〒277-0854 千葉県柏市柏2-5-25 イオンモール柏 1F</p>
              </div>
              <div class="info-item">
                <h4>電話番号</h4>
                <p>04-7196-6365</p>
              </div>
              <div class="info-item">
                <h4>営業時間</h4>
                <p>9:00–19:00</p>
              </div>
              <div class="info-item">
                <h4>お問い合わせ</h4>
                <p><a href="mailto:paris.kashi@gmail.com">paris.kashi@gmail.com</a></p>
              </div>
              <div class="info-item info-links">
                <a href="https://beauty.hotpepper.jp/kr/slnH000375935/" target="_blank">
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
        <!-- 4. イオン高の原店 -->
        <h2 class="salon-store-title">イオン高の原店</h2>
        <div class="salon-card">
          <div class="salon-card-inner">
            <div class="image-wrap">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/images/takanohara.jpg" alt="イオン高の原店">
              <div class="salon-icons">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/svg/datsumo.svg" alt="脱毛">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/svg/facial.svg" alt="フェイシャル">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/svg/slimming.svg" alt="瘦身">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/svg/eyelash.svg" alt="アイラッシュ">
              </div>
            </div>
            <div class="info-wrap">
              <div class="info-map">
                <a href="https://maps.app.goo.gl/Efkrhp6TQC3Nx3MZ7" class="map-link" target="_blank">GOOGLEMAP</a>
              </div>
              <div class="info-item">
                <h4>所在地</h4>
                <p>〒619-0223 京都府木津川市相楽台1-11 イオンモール高の原 2F</p>
              </div>
              <div class="info-item">
                <h4>電話番号</h4>
                <p>0120-126-123</p>
              </div>
              <div class="info-item">
                <h4>営業時間</h4>
                <p>9:00–20:00</p>
              </div>
              <div class="info-item">
                <h4>お問い合わせ</h4>
                <p><a href="mailto:pds.takanohara@city.kyoto.jp">pds.takanohara@city.kyoto.jp</a></p>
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
        <!-- 5. アリオ札幌店 -->
        <h2 class="salon-store-title">アリオ札幌店</h2>
        <div class="salon-card">
          <div class="salon-card-inner">
            <div class="image-wrap">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/images/sapo.jpg" alt="アリオ札幌店">
              <div class="salon-icons">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/svg/datsumo.svg" alt="脱毛">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/svg/facial.svg" alt="フェイシャル">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/svg/slimming.svg" alt="瘦身">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/svg/eyelash.svg" alt="アイラッシュ">
              </div>
            </div>
            <div class="info-wrap">
              <div class="info-map">
                <a href="https://maps.app.goo.gl/vge62zShvL1uEmALA" class="map-link" target="_blank">GOOGLEMAP</a>
              </div>
              <div class="info-item">
                <h4>所在地</h4>
                <p>〒065-8518 札幌市東区北7条東9-2-20 アリオ札幌 1F</p>
              </div>
              <div class="info-item">
                <h4>電話番号</h4>
                <p>0120-406-577</p>
              </div>
              <div class="info-item">
                <h4>営業時間</h4>
                <p>10:00–21:00</p>
              </div>
              <div class="info-item">
                <h4>お問い合わせ</h4>
                <p><a href="mailto:paris.deskin.sapporo@gmail.com">paris.deskin.sapporo@gmail.com</a></p>
              </div>
              <div class="info-item info-links">
                <a href="https://beauty.hotpepper.jp/kr/slnH000289551/" target="_blank">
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
        <!-- 6. 宮古店 -->
        <h2 class="salon-store-title">宮古店</h2>
        <div class="salon-card">
          <div class="salon-card-inner">
            <div class="image-wrap">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/images/miyako.jpg" alt="宮古店">
              <div class="salon-icons">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/svg/datsumo.svg" alt="脱毛">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/svg/facial.svg" alt="フェイシャル">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/svg/slimming.svg" alt="瘦身">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/svg/eyelash.svg" alt="アイラッシュ">
              </div>
            </div>
            <div class="info-wrap">
              <div class="info-map">
                <a href="https://maps.app.goo.gl/b8beAjJiSmWTLvDLA" class="map-link" target="_blank">GOOGLEMAP</a>
              </div>
              <div class="info-item">
                <h4>所在地</h4>
                <p>〒906-0015 沖縄県宮古島市平良字下里419-4 平良ショッピングセンター 1F</p>
              </div>
              <div class="info-item">
                <h4>電話番号</h4>
                <p>0800-800-3854</p>
              </div>
              <div class="info-item">
                <h4>営業時間</h4>
                <p>9:00–18:00</p>
              </div>
              <div class="info-item">
                <h4>お問い合わせ</h4>
                <p><a href="mailto:paris.hihy.palaceor.jp">paris.hihy.palaceor.jp</a></p>
              </div>
              <div class="info-item info-links">
                <a href="https://beauty.hotpepper.jp/kr/slnH000442760/" target="_blank">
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