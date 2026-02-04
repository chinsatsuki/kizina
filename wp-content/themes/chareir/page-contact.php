<?php
/* Template Name: Contact */
get_header();
?>

<main class="contact-page">
    <!-- ページヒーロー -->
    <section class="page-hero page-hero-sub">
        <div class="wrapper">
            <h1 class="page-title">CONTACT</h1>
            <h2 class="page-subtitle">お知らせ</h2>
        </div>
    </section>
    <section class="breadcrumb">
        <div class="wrapper">
            <?php the_breadcrumb(); ?>
        </div>

    </section>

    <!-- ↓ ここから CONTACT FORM エリアを追加 ↓ -->
 <div class="wrapper">
    <section class="contact-form-section">

            <!-- ヘッダー -->
            <div class="contact-form-header">
                <h2 class="contact-form-title">女性の<span class="yellow">きれい</span>を<span class="yellow">トータル</span>応援</h2>
                <p class="contact-form-subtitle">お問い合わせをお待ちしております。</p>
            </div>

                 <?php
      if ( have_posts() ) :
        while ( have_posts() ) : the_post();
          the_content();
        endwhile;
      endif;
      ?>


    </section>
            </div>
    <!-- ↑ CONTACT FORM エリアここまで ↑ -->

    <!-- 汎用 CTA バナー -->
    <section class="generic-cta" data-aos="fade-up">
        <div class="wrapper">
            <div class="cta-inner">
                <a href="<?php echo esc_url(home_url('news-page/初めてご来店の方へ/')); ?>" class="campaign-link">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/campaign-image.png"
                        alt="キャンペーンイメージ">
                </a>
                <div class="cta-buttons">
                    <a href="<?php echo esc_url(home_url('/salon')); ?>" class="cta-button">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/svg/shop.svg" alt=""
                            class="cta-icon">
                        サロン一覧へ
                    </a>
                    <a href="<?php echo esc_url(home_url('/contact')); ?>" class="cta-button alt">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/svg/form.svg" alt=""
                            class="cta-icon">
                        お問い合わせ
                    </a>
                </div>
            </div>
        </div>
    </section>

</main>
<?php get_footer(); ?>