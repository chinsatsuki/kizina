<?php
/**
 * Template Name: Front Page
 */

get_header(); ?>


<!-- ================= SLIDESHOW ================= -->
<section class="slideshow">

  <div class="slide-text">
    <h1><?php echo esc_html(get_theme_mod('slide_main_title', '肌に、自信とやさしさを。')); ?></h1>
    <p><?php echo esc_html(get_theme_mod('slide_sub_title', 'あなたの美しさを引き出す高品質なスキンケア')); ?></p>
    <a href="<?php echo esc_url(get_theme_mod('slide_button_link', '#')); ?>" class="btn-main">お問い合わせ・見積請求</a>
  </div>

  <div class="slide-container">

    <div class="slide">
      <img src="<?php echo wp_get_attachment_url(get_theme_mod('slide_image_1')); ?>" alt="">
    </div>

    <div class="slide">
      <img src="<?php echo wp_get_attachment_url(get_theme_mod('slide_image_2')); ?>" alt="">
    </div>

    <div class="slide">
      <img src="<?php echo wp_get_attachment_url(get_theme_mod('slide_image_3')); ?>" alt="">
    </div>

  </div>

  <div class="slide-arrow left">&#10094;</div>
  <div class="slide-arrow right">&#10095;</div>

</section>


<!-- ================= CAMPAIGN ================= -->
<section class="campaign">
  <div class="wrapper campaign-inner">

    <div class="campaign-icon">
      <svg xmlns="http://www.w3.org/2000/svg" width="76" height="80" viewBox="0 0 76 80" fill="none">
        <path
          d="M66.4005 11.8249H44.5553L51.6624 4.87524C52.7843 3.77828 52.8065 1.97733 51.7068 0.853997C50.6126 -0.263786 48.8103 -0.290169 47.6856 0.809563L37.47 10.7988L27.2545 0.809563C26.1325 -0.290169 24.3302 -0.263786 23.2332 0.853997C22.1335 1.97733 22.1557 3.77828 23.2776 4.87524L30.3848 11.8249H8.75897C3.9296 11.8249 0 15.7545 0 20.5839V39.9347C0 41.5052 1.27191 42.7785 2.84375 42.7785H5.70694V70.8647C5.70694 75.6941 9.63654 79.6236 14.4659 79.6236H60.6935C65.5229 79.6236 69.4525 75.6941 69.4525 70.8647V42.7785H72.3157C73.8875 42.7785 75.1594 41.5052 75.1594 39.9347V20.5839C75.1594 15.7545 71.2298 11.8249 66.4005 11.8249ZM60.6935 73.9361H40.2041V42.7785H63.765V70.8647C63.765 72.5587 62.3875 73.9361 60.6935 73.9361ZM11.3944 70.8647V42.7785H34.5166V73.9361H14.4659C12.7719 73.9361 11.3944 72.5587 11.3944 70.8647ZM5.6875 20.5839C5.6875 18.8899 7.06494 17.5124 8.75897 17.5124H34.5166V37.091H5.6875V20.5839ZM40.2041 37.091V17.5124H66.4005C68.0945 17.5124 69.4719 18.8899 69.4719 20.5839V37.091H40.2041Z"
          fill="var(--maincolor)" />
      </svg>
    </div>

    <div class="campaign-text">
      <h2><?php echo esc_html(get_theme_mod('campaign_title', '冬の特別キャンペーン開催中')); ?></h2>
      <p><?php echo esc_html(get_theme_mod('campaign_desc', '期間限定： ご来店の方へ、対象製品を2点以上ご購入で15%OFF ｜ 2025年12月31日まで')); ?>
      </p>
    </div>

  </div>
</section>

<!-- ================= ABOUT ================= -->
<section id="brand" class="about">
  <div class="wrapper about-inner">

    <!-- 左 -->
    <div class="about-image">
      <img src="<?php echo wp_get_attachment_url(get_theme_mod('about_image')); ?>" alt="about image">
    </div>

    <!-- 右 -->
    <div class="about-text">
      <h2 class="about-title">
        <?php echo esc_html(get_theme_mod('about_title', 'MIYABI')); ?>
      </h2>

      <p class="about-desc">
        <?php echo nl2br(esc_html(get_theme_mod('about_desc_1'))); ?>
      </p>

      <p class="about-desc">
        <?php echo nl2br(esc_html(get_theme_mod('about_desc_2'))); ?>
      </p>


      <!-- icon row -->
      <div class="about-icons">

        <div class="icon-item">
          <div class="icon-circle">
            <svg xmlns="http://www.w3.org/2000/svg" width="45" height="45" viewBox="0 0 45 45" fill="none">
              <path
                d="M22.5 45C19.875 45 17.4028 44.5894 15.0834 43.7681C12.7622 42.9487 10.6406 41.7891 8.71875 40.2891L4.78125 44.1563C4.26562 44.6719 3.60938 44.9297 2.8125 44.9297C2.01562 44.9297 1.35938 44.6719 0.843751 44.1563C0.328126 43.6406 0.0703128 42.9844 0.0703128 42.1875C0.0703128 41.3906 0.328126 40.7344 0.843751 40.2188L4.71094 36.3516C3.21094 34.4297 2.05125 32.2969 1.23188 29.9531C0.410626 27.6094 0 25.125 0 22.5C0 16.2187 2.17969 10.8984 6.53906 6.53906C10.8984 2.17969 16.2188 0 22.5 0H45V22.5C45 28.7812 42.8203 34.1016 38.4609 38.4609C34.1016 42.8203 28.7812 45 22.5 45ZM22.5 39.375C27.1875 39.375 31.1719 37.7344 34.4531 34.4531C37.7344 31.1719 39.375 27.1875 39.375 22.5V5.625H22.5C17.8125 5.625 13.8281 7.26562 10.5469 10.5469C7.26562 13.8281 5.625 17.8125 5.625 22.5C5.625 24.3281 5.90625 26.0737 6.46875 27.7369C7.03125 29.4019 7.80469 30.9141 8.78906 32.2734L23.3438 17.7188C23.8594 17.2031 24.5156 16.9453 25.3125 16.9453C26.1094 16.9453 26.7656 17.2031 27.2812 17.7188C27.8438 18.2812 28.125 18.9487 28.125 19.7212C28.125 20.4956 27.8438 21.1641 27.2812 21.7266L12.7266 36.2812C14.0859 37.2656 15.5972 38.0269 17.2603 38.565C18.9253 39.105 20.6719 39.375 22.5 39.375Z"
                fill="var(--maincolor)" />
            </svg>
          </div>
          <span><?php echo esc_html(get_theme_mod('about_icon_1', '品質保証')); ?></span>
        </div>

        <div class="icon-item">
          <div class="icon-circle">
            <svg xmlns="http://www.w3.org/2000/svg" width="45" height="45" viewBox="0 0 45 45" fill="none">
              <path
                d="M22.5 45C19.875 45 17.4028 44.5894 15.0834 43.7681C12.7622 42.9487 10.6406 41.7891 8.71875 40.2891L4.78125 44.1563C4.26562 44.6719 3.60938 44.9297 2.8125 44.9297C2.01562 44.9297 1.35938 44.6719 0.843751 44.1563C0.328126 43.6406 0.0703128 42.9844 0.0703128 42.1875C0.0703128 41.3906 0.328126 40.7344 0.843751 40.2188L4.71094 36.3516C3.21094 34.4297 2.05125 32.2969 1.23188 29.9531C0.410626 27.6094 0 25.125 0 22.5C0 16.2187 2.17969 10.8984 6.53906 6.53906C10.8984 2.17969 16.2188 0 22.5 0H45V22.5C45 28.7812 42.8203 34.1016 38.4609 38.4609C34.1016 42.8203 28.7812 45 22.5 45ZM22.5 39.375C27.1875 39.375 31.1719 37.7344 34.4531 34.4531C37.7344 31.1719 39.375 27.1875 39.375 22.5V5.625H22.5C17.8125 5.625 13.8281 7.26562 10.5469 10.5469C7.26562 13.8281 5.625 17.8125 5.625 22.5C5.625 24.3281 5.90625 26.0737 6.46875 27.7369C7.03125 29.4019 7.80469 30.9141 8.78906 32.2734L23.3438 17.7188C23.8594 17.2031 24.5156 16.9453 25.3125 16.9453C26.1094 16.9453 26.7656 17.2031 27.2812 17.7188C27.8438 18.2812 28.125 18.9487 28.125 19.7212C28.125 20.4956 27.8438 21.1641 27.2812 21.7266L12.7266 36.2812C14.0859 37.2656 15.5972 38.0269 17.2603 38.565C18.9253 39.105 20.6719 39.375 22.5 39.375Z"
                fill="var(--maincolor)" />
            </svg>
          </div>
          <span><?php echo esc_html(get_theme_mod('about_icon_2', '品質保証')); ?></span>
        </div>

        <div class="icon-item">
          <div class="icon-circle">
            <svg xmlns="http://www.w3.org/2000/svg" width="45" height="45" viewBox="0 0 45 45" fill="none">
              <path
                d="M22.5 45C19.875 45 17.4028 44.5894 15.0834 43.7681C12.7622 42.9487 10.6406 41.7891 8.71875 40.2891L4.78125 44.1563C4.26562 44.6719 3.60938 44.9297 2.8125 44.9297C2.01562 44.9297 1.35938 44.6719 0.843751 44.1563C0.328126 43.6406 0.0703128 42.9844 0.0703128 42.1875C0.0703128 41.3906 0.328126 40.7344 0.843751 40.2188L4.71094 36.3516C3.21094 34.4297 2.05125 32.2969 1.23188 29.9531C0.410626 27.6094 0 25.125 0 22.5C0 16.2187 2.17969 10.8984 6.53906 6.53906C10.8984 2.17969 16.2188 0 22.5 0H45V22.5C45 28.7812 42.8203 34.1016 38.4609 38.4609C34.1016 42.8203 28.7812 45 22.5 45ZM22.5 39.375C27.1875 39.375 31.1719 37.7344 34.4531 34.4531C37.7344 31.1719 39.375 27.1875 39.375 22.5V5.625H22.5C17.8125 5.625 13.8281 7.26562 10.5469 10.5469C7.26562 13.8281 5.625 17.8125 5.625 22.5C5.625 24.3281 5.90625 26.0737 6.46875 27.7369C7.03125 29.4019 7.80469 30.9141 8.78906 32.2734L23.3438 17.7188C23.8594 17.2031 24.5156 16.9453 25.3125 16.9453C26.1094 16.9453 26.7656 17.2031 27.2812 17.7188C27.8438 18.2812 28.125 18.9487 28.125 19.7212C28.125 20.4956 27.8438 21.1641 27.2812 21.7266L12.7266 36.2812C14.0859 37.2656 15.5972 38.0269 17.2603 38.565C18.9253 39.105 20.6719 39.375 22.5 39.375Z"
                fill="var(--maincolor)" />
            </svg>
          </div>
          <span><?php echo esc_html(get_theme_mod('about_icon_3', '品質保証')); ?></span>
        </div>

      </div>


    </div>
  </div>
</section>

<!-- ================= PRODUCTS ================= -->
<section id="product" class="products">
  <div class="wrapper">

    <h2 class="products-title">
      <?php echo esc_html(get_theme_mod('products_title', 'プロダクト')); ?>
    </h2>

    <p class="products-subtitle">
      <?php echo esc_html(get_theme_mod('products_subtitle', 'あなたの肌に合わせた、こだわりの製品をご用意しています')); ?>
    </p>

    <div class="product-grid">

      <?php for ($i = 1; $i <= 6; $i++): ?>
        <div class="product-card">
          <div class="product-image">
            <img src="<?php echo wp_get_attachment_url(get_theme_mod("product_image_$i")); ?>" alt="">
          </div>

          <div class="product-info">
            <h3 class="product-name">
              <?php echo esc_html(get_theme_mod("product_name_$i", '製品名')); ?>
            </h3>

            <p class="product-desc">
              <?php echo esc_html(get_theme_mod("product_desc_$i", '肌の奥深くまで潤いを届ける美容液')); ?>
            </p>
          </div>
        </div>
      <?php endfor; ?>

    </div>

    <!-- bottom button -->
    <div class="product-btn-wrap">
      <a href="<?php echo esc_url(get_theme_mod('product_button_link', '#')); ?>" class="btn-main product-btn">
        <?php echo esc_html(get_theme_mod('product_button_text', '購入はこちらへ')); ?>
      </a>
    </div>

  </div>
</section>

<!-- ================= NEWS ================= -->
<section id="news" class="news">
  <div class="wrapper">

    <h2 class="news-title">ニュース</h2>
    <p class="news-subtitle">
      新商品情報やキャンペーンをいち早くお届けします
    </p>

    <?php
    $args = array(
      'post_type' => 'news',
      'posts_per_page' => 1
    );
    $news_query = new WP_Query($args);
    if ($news_query->have_posts()):
      while ($news_query->have_posts()):
        $news_query->the_post();
        $news_date = get_the_date('n月j日');
        ?>
        <div class="news-card">
          <div class="news-image">
            <?php the_post_thumbnail('medium'); ?>
          </div>
          <div class="news-content">
            <div class="news-meta">
              <span class="news-calendar">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="20" viewBox="0 0 18 20" fill="none">
                  <path
                    d="M2 20C1.45 20 0.979 19.8043 0.587 19.413C0.195667 19.021 0 18.55 0 18V4C0 3.45 0.195667 2.97933 0.587 2.588C0.979 2.196 1.45 2 2 2H3V0.975C3 0.691667 3.09567 0.458333 3.287 0.275C3.479 0.0916668 3.71667 0 4 0C4.28333 0 4.521 0.0956666 4.713 0.287C4.90433 0.479 5 0.716667 5 1V2H13V0.975C13 0.691667 13.096 0.458333 13.288 0.275C13.4793 0.0916668 13.7167 0 14 0C14.2833 0 14.5207 0.0956666 14.712 0.287C14.904 0.479 15 0.716667 15 1V2H16C16.55 2 17.021 2.196 17.413 2.588C17.8043 2.97933 18 3.45 18 4V18C18 18.55 17.8043 19.021 17.413 19.413C17.021 19.8043 16.55 20 16 20H2ZM2 18H16V8H2V18Z"
                    fill="var(--maincolor)" />
                </svg>
              </span>
              <span class="news-date"><?php echo esc_html($news_date); ?></span>
            </div>
            <h3 class="news-heading"><?php the_title(); ?></h3>
            <p class="news-text"><?php the_excerpt(); ?></p>
          </div>
        </div>
        <?php
      endwhile;
      wp_reset_postdata();
    endif;
    ?>

  </div>
</section>

<!-- ================= SUPPORT ================= -->
<section id="support" class="support">
  <div class="wrapper">

    <h2 class="support-title">お問い合わせ・サポートサービス</h2>
    <p class="support-subtitle">
      発送・返品に関するご案内をご用意しております。
    </p>

    <div class="support-grid">

      <!-- 発送について -->
      <div class="support-card">
        <div class="support-head">
          <div class="support-icon">
            <!-- Truck SVG -->
            <svg xmlns="http://www.w3.org/2000/svg" width="54" height="38" viewBox="0 0 54 38" fill="none">
              <path
                d="M45.3333 5.33333C45.3333 2.4 42.9333 0 40 0H32V5.33333H40V12.4L30.72 24H21.3333V10.6667H10.6667C4.77333 10.6667 0 15.44 0 21.3333V29.3333H5.33333C5.33333 33.76 8.90667 37.3333 13.3333 37.3333C17.76 37.3333 21.3333 33.76 21.3333 29.3333H33.28L45.3333 14.2667V5.33333ZM13.3333 32C11.8667 32 10.6667 30.8 10.6667 29.3333H16C16 30.8 14.8 32 13.3333 32Z"
                fill="#C59966" />
              <path d="M21.3333 2.6665H8V7.99984H21.3333V2.6665Z" fill="#C59966" />
              <path
                d="M45.332 21.3335C40.9054 21.3335 37.332 24.9068 37.332 29.3335C37.332 33.7602 40.9054 37.3335 45.332 37.3335C49.7587 37.3335 53.332 33.7602 53.332 29.3335C53.332 24.9068 49.7587 21.3335 45.332 21.3335ZM45.332 32.0002C43.8654 32.0002 42.6654 30.8002 42.6654 29.3335C42.6654 27.8668 43.8654 26.6668 45.332 26.6668C46.7987 26.6668 47.9987 27.8668 47.9987 29.3335C47.9987 30.8002 46.7987 32.0002 45.332 32.0002Z"
                fill="var(--maincolor)" />
            </svg>
          </div>
          <h3 class="support-heading">発送について</h3>
        </div>

        <p class="support-text">
          <?php echo nl2br(esc_html(get_theme_mod('support_text_1'))); ?>
        </p>
      </div>

      <!-- 返品について -->
      <div class="support-card">
        <div class="support-head">
          <div class="support-icon">
            <!-- Return SVG -->
            <svg xmlns="http://www.w3.org/2000/svg" width="38" height="42" viewBox="0 0 38 42" fill="none">
              <path
                d="M18.6306 25.2H25.3333C25.9315 25.2 26.4332 24.9984 26.8386 24.5952C27.2425 24.1934 27.4444 23.695 27.4444 23.1C27.4444 22.505 27.2425 22.0059 26.8386 21.6027C26.4332 21.2009 25.9315 21 25.3333 21H18.6306L20.5306 19.11C20.9528 18.725 21.1547 18.2434 21.1364 17.6652C21.1196 17.0884 20.9 16.59 20.4778 16.17C20.0907 15.785 19.5981 15.5925 19 15.5925C18.4019 15.5925 17.9093 15.785 17.5222 16.17L12.0333 21.63C11.6463 22.015 11.4528 22.505 11.4528 23.1C11.4528 23.695 11.6463 24.185 12.0333 24.57L17.5222 30.03C17.9093 30.415 18.4019 30.6075 19 30.6075C19.5981 30.6075 20.0907 30.415 20.4778 30.03C20.8648 29.645 21.0583 29.1641 21.0583 28.5873C21.0583 28.0091 20.8648 27.51 20.4778 27.09L18.6306 25.2ZM4.22222 42C3.06111 42 2.06678 41.5891 1.23922 40.7673C0.413074 39.9441 0 38.955 0 37.8V8.4C0 7.245 0.413074 6.2559 1.23922 5.4327C2.06678 4.6109 3.06111 4.2 4.22222 4.2H13.0889C13.5463 2.94 14.3119 1.925 15.3858 1.155C16.4582 0.385 17.663 0 19 0C20.337 0 21.5425 0.385 22.6163 1.155C23.6888 1.925 24.4537 2.94 24.9111 4.2H33.7778C34.9389 4.2 35.9332 4.6109 36.7608 5.4327C37.5869 6.2559 38 7.245 38 8.4V37.8C38 38.955 37.5869 39.9441 36.7608 40.7673C35.9332 41.5891 34.9389 42 33.7778 42H4.22222ZM19 6.825C19.4574 6.825 19.836 6.6759 20.1358 6.3777C20.4341 6.0809 20.5833 5.705 20.5833 5.25C20.5833 4.795 20.4341 4.4184 20.1358 4.1202C19.836 3.8234 19.4574 3.675 19 3.675C18.5426 3.675 18.1647 3.8234 17.8663 4.1202C17.5666 4.4184 17.4167 4.795 17.4167 5.25C17.4167 5.705 17.5666 6.0809 17.8663 6.3777C18.1647 6.6759 18.5426 6.825 19 6.825Z"
                fill="var(--maincolor)" />
            </svg>
          </div>
          <h3 class="support-heading">返品について</h3>
        </div>

        <p class="support-text">
          <?php echo nl2br(esc_html(get_theme_mod('support_text_2'))); ?>
        </p>
      </div>

    </div>
  </div>
</section>

<!-- ================= ACCESS ================= -->
<section id="access" class="access">
  <div class="wrapper">

    <h2 class="access-title">
      <?php echo esc_html(get_theme_mod('access_title', 'アクセス')); ?>
    </h2>
    <p class="access-subtitle">
      <?php echo esc_html(get_theme_mod('access_subtitle', 'お気軽にご来店ください。スタッフ一同お待ちしております')); ?>
    </p>

    <div class="access-grid">

      <!-- Map -->
      <div class="access-map">
        <iframe src="<?php echo esc_url(get_theme_mod('access_map_url')); ?>" width="100%" height="320"
          style="border:0;" allowfullscreen="" loading="lazy">
        </iframe>
      </div>

      <!-- Right Info -->
      <div class="access-info">

        <div class="access-item">
          <div class="access-icon">
            <svg xmlns="http://www.w3.org/2000/svg" width="31" height="27" viewBox="0 0 31 27" fill="none">
              <path
                d="M4.6237 9.7125V1.54167H9.2487V5.55L15.4154 0L30.832 13.875H26.207V26.2083H18.4987V16.9583H12.332V26.2083H4.6237V13.875H-0.00130463L4.6237 9.7125ZM18.4987 10.7917C18.4987 9.09583 17.1112 7.70833 15.4154 7.70833C13.7195 7.70833 12.332 9.09583 12.332 10.7917H18.4987Z"
                fill="var(--maincolor)" />
            </svg>
          </div>
          <div class="access-text">
            <h4>住所</h4>
            <p><?php echo esc_html(get_theme_mod('access_address')); ?></p>
          </div>
        </div>

        <div class="access-item">
          <div class="access-icon">
            <svg xmlns="http://www.w3.org/2000/svg" width="37" height="37" viewBox="0 0 37 37" fill="none">
              <g clip-path="url(#clip0_4571_1977)">
                <path
                  d="M18.5167 3.0835C27.0267 3.0835 33.918 9.99016 33.918 18.5002C33.918 27.0102 27.0267 33.9168 18.5167 33.9168C9.9913 33.9168 3.08463 27.0102 3.08463 18.5002C3.08463 9.99016 9.9913 3.0835 18.5167 3.0835ZM18.5013 30.8335C25.3155 30.8335 30.8346 25.3143 30.8346 18.5002C30.8346 11.686 25.3155 6.16683 18.5013 6.16683C11.6871 6.16683 6.16797 11.686 6.16797 18.5002C6.16797 25.3143 11.6871 30.8335 18.5013 30.8335Z"
                  fill="var(--maincolor)" />
                <path d="M17.7305 10.7915H20.043V20.0415L11.9492 24.8978L10.793 23.0015L17.7305 18.8853V10.7915Z"
                  fill="var(--maincolor)" />
              </g>
              <defs>
                <clipPath id="clip0_4571_1977">
                  <rect width="37" height="37" fill="white" transform="matrix(-1 0 0 1 37 0)" />
                </clipPath>
              </defs>
            </svg>
          </div>
          <div class="access-text">
            <h4>営業時間</h4>
            <p><?php echo esc_html(get_theme_mod('access_hours')); ?></p>
          </div>
        </div>

        <div class="access-item">
          <div class="access-icon">
            <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" viewBox="0 0 26 26" fill="none">
              <path
                d="M20.7711 11.2522C18.6911 15.34 15.34 18.6767 11.2522 20.7711L8.07445 17.5933C7.68444 17.2033 7.10667 17.0733 6.60111 17.2467C4.98333 17.7811 3.23556 18.07 1.44444 18.07C0.65 18.07 0 18.72 0 19.5144V24.5556C0 25.35 0.65 26 1.44444 26C15.0078 26 26 15.0078 26 1.44444C26 0.65 25.35 0 24.5556 0H19.5C18.7056 0 18.0556 0.65 18.0556 1.44444C18.0556 3.25 17.7667 4.98333 17.2322 6.60111C17.0733 7.10667 17.1889 7.67 17.5933 8.07444L20.7711 11.2522Z"
                fill="var(--maincolor)" />
            </svg>
          </div>
          <div class="access-text">
            <h4>電話番号</h4>
            <p><?php echo esc_html(get_theme_mod('access_phone')); ?></p>
          </div>
        </div>

        <div class="access-item">
          <div class="access-icon">
            <svg xmlns="http://www.w3.org/2000/svg" width="25" height="20" viewBox="0 0 25 20" fill="none">
              <path
                d="M2.5 0H22.5C23.875 0 24.9875 1.125 24.9875 2.5L25 17.5C25 18.875 23.875 20 22.5 20H2.5C1.125 20 0 18.875 0 17.5V2.5C0 1.125 1.125 0 2.5 0ZM2.5 5L12.5 11.25L22.5 5V2.5L12.5 8.75L2.5 2.5V5Z"
                fill="var(--maincolor)" />
            </svg>
          </div>
          <div class="access-text">
            <h4>メール</h4>
            <p><?php echo esc_html(get_theme_mod('access_email')); ?></p>
          </div>
        </div>

      </div>
    </div>

  </div>
</section>



<?php get_footer(); ?>