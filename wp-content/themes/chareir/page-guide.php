<?php
/* Template Name: Guide */
get_header();
?>

<main class="guide-page">
  <!-- ページヒーロー -->
  <section class="page-hero page-hero-sub">
    <div class="wrapper">
      <h1 class="page-title">GUIDE</h1>
      <h2 class="page-subtitle">利用案内</h2>
    </div>
  </section>
  <section class="breadcrumb">
    <div class="wrapper">
         <?php the_breadcrumb(); ?>
    </div>
  </section>

  <!-- intro -->
  <section class="section-concept" data-aos="fade-up">
    <div class="wrapper">
      <div class="concept-inner">
        <div class="inner-slogan">
        <img class="left"src="<?php echo get_template_directory_uri(); ?>/assets/svg/leaf-left.svg" alt="">
        <h3 class="concept-description">ご予約からご帰宅までの流れをご紹介</h3>
        <img class="right" src="<?php echo get_template_directory_uri(); ?>/assets/svg/leaf-right.svg" alt="">
        </div>
      </div>
    </div>
  </section>

  <!-- GUIDE ステップ -->
<section class="guide-steps" >
  <div class="wrapper">
    <!-- 01 ご予約 -->
    <div class="flow-step" data-aos="fade-up">
      <div class="flow-text">
        <div class="flow-flex">
        <div class="flow-number">01</div>
        <h3>ご予約</h3>
        </div>
        <p>シャレールでは、施術前のご予約をおすすめしています。電話・ネット・店頭にて、お好きな日時をご指定ください。</p>
      </div>
      <div class="flow-image">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/01.png" alt="ご予約">
      </div>
    </div>


    <!-- 02 ご来店 -->
    <div class="flow-step" data-aos="fade-up">
      <div class="flow-text">
         <div class="flow-flex">
        <div class="flow-number">02</div>
        <h3>ご来店</h3>
        </div>
        <p>初めての方にはご来店時に館内・サロンルームをご案内します。リラックスできる空間でお迎えします。</p>
      </div>
      <div class="flow-image">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/02.png" alt="ご来店">
      </div>
    </div>


    <!-- 03 カウンセリング -->
    <div class="flow-step" data-aos="fade-up">
      <div class="flow-text">
         <div class="flow-flex">
        <div class="flow-number">03</div>
        <h3>カウンセリング</h3>
        </div>
        <p>お肌の状態やご希望を丁寧にヒアリングし、最適な施術プランをご提案します。</p>
      </div>
      <div class="flow-image">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/03.png" alt="カウンセリング">
      </div>
    </div>

    <!-- 04 準備 -->
    <div class="flow-step" data-aos="fade-up">
      <div class="flow-text">
        <div class="flow-flex">
        <div class="flow-number">04</div>
        <h3>準備</h3>
        </div>
        <p>施術前の準備として専用ガウンにお着替えいただきます。肌を清潔に整えます。</p>
      </div>
      <div class="flow-image">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/04.png" alt="準備">
      </div>
    </div>

    <!-- 05 トリートメント -->
    <div class="flow-step" data-aos="fade-up">
      <div class="flow-text">
         <div class="flow-flex">
        <div class="flow-number">05</div>
        <h3>トリートメント</h3>
        </div>
        <p>専門スタッフによる丁寧な施術で、肌本来の美しさを引き出します。</p>
      </div>
      <div class="flow-image">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/05.png" alt="トリートメント">
      </div>
    </div>

    <!-- 06 アフターカウンセリング -->
    <div class="flow-step" data-aos="fade-up">
      <div class="flow-text">
         <div class="flow-flex">
        <div class="flow-number">06</div>
        <h3>アフターカウンセリング</h3>
        </div>
        <p>施術後のお肌の状態を確認し、ホームケアや次回のご提案をいたします。</p>
      </div>
      <div class="flow-image">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/06.png" alt="アフターカウンセリング">
      </div>
    </div>

    <!-- 07 お会計 -->
    <div class="flow-step" data-aos="fade-up">
      <div class="flow-text">
        <div class="flow-flex">
        <div class="flow-number">07</div>
        <h3>お会計</h3>
        </div>
        <p>安心の明朗会計システムで、当日お支払いを承ります。カード決済も対応しています。</p>
      </div>
      <div class="flow-image">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/07.png" alt="お会計">
      </div>
    </div>

    <!-- 08 またのご来店 -->
    <div class="flow-step" data-aos="fade-up">
      <div class="flow-text">
        <div class="flow-flex">
        <div class="flow-number">08</div>
        <h3>またのご来店をお待ちしております</h3>
        </div>
        <p>次回のご予約もオンライン・お電話で承ります。お会いできるのを楽しみにしています。</p>
      </div>
      <div class="flow-image">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/08.png" alt="またのご来店をお待ちしております">
      </div>
    </div>
  </div>
</section>


<!-- 汎用 CTA バナー -->
<section class="generic-cta" data-aos="fade-up">
  <div class="wrapper">
    <div class="cta-inner">
      <a href="<?php echo esc_url( home_url( '/news-page/初めてご来店の方へ' ) ); ?>" class="campaign-link">
  <img
    src="<?php echo get_template_directory_uri(); ?>/assets/images/campaign-image.png"
    alt="キャンペーンイメージ"
  >
</a>
      <div class="cta-buttons">
        <a href="<?php echo esc_url( home_url( '/salon' ) ); ?>" class="cta-button">
          <img src="<?php echo get_template_directory_uri(); ?>/assets/svg/shop.svg" alt="" class="cta-icon">
          サロン一覧へ
        </a>
        <a href="<?php echo esc_url( home_url( '/contact' ) ); ?>" class="cta-button alt">
          <img src="<?php echo get_template_directory_uri(); ?>/assets/svg/form.svg" alt="" class="cta-icon">
          お問い合わせ
        </a>
      </div>
    </div>
  </div>
</section>

</main>
<?php get_footer(); ?>
