<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet"
    href="<?php echo esc_url(get_template_directory_uri()); ?>/bootstrap-4.1.1/dist/css/bootstrap.css">
  <link rel="stylesheet" href="<?php echo esc_url(get_template_directory_uri()); ?>/css/general.css">
  <link rel="stylesheet" href="<?php echo esc_url(get_template_directory_uri()); ?>/css/style01.css">
  <link rel="stylesheet" href="<?php echo esc_url(get_template_directory_uri()); ?>/css/aos.css">
  <link rel="stylesheet" href="<?php echo esc_url(get_template_directory_uri()); ?>/fonts/feather/style.css">
  <?php wp_head(); ?>
  <?php $main_color = get_theme_mod('main_color', '#3C53BF'); ?>
  <style>
    :root {
      --k-color:
        <?php echo esc_attr($main_color); ?>
      ;
    }
  </style>
</head>

<body>
  <div id="container">
    <header>
      <!-- ナビゲーション -->
      <nav class="g_navi">
        <div class="g_navi_inner">
          <div class="drawer">
            <div class="navbar_ttl">
              <?php if (has_custom_logo()): ?>
                <?php the_custom_logo(); ?>
              <?php else: ?>
                <a href="<?php echo esc_url(home_url('/')); ?>" class="brand">
                  <img src="<?php echo esc_url(get_template_directory_uri() . '/images/logo.svg'); ?>"
                    alt="<?php echo esc_attr(get_bloginfo('name')); ?>" class="logo">
                </a>
              <?php endif; ?>
            </div>

            <div class="navbar_toggle">
              <span class="navbar_toggle_icon"></span>
              <span class="navbar_toggle_icon"></span>
              <span class="navbar_toggle_icon"></span>
            </div>
          </div>
          <div class="menu">
            <ul>
              <li><a href="#sec01">企業コンセプト</a></li>
              <li><a href="#sec02">事業案内</a></li>
              <li><a href="#sec05">販売商品</a></li>
              <li><a href="#sec03">会社概要</a></li>
              <li class="cta"><a href="#sec04">お問い合わせ</a></li>
            </ul>
          </div>
        </div>
      </nav>
      <!-- ナビゲーション END -->
    </header>
    <!-- Hero / Head -->
    <?php
    $hero_badge = get_theme_mod('hero_badge', 'ある領域の専門企業');
    $hero_title = get_theme_mod('hero_title', 'キャッチコピー');
    $hero_brand = get_theme_mod('hero_brand', 'ポイント');
    $hero_desc = get_theme_mod('hero_desc', '私たちは、お客様一人ひとりの課題に寄り添い、豊富な経験と専門知識を活かして最適な解決策をご提案します。信頼できるパートナーとして、企業の成長と未来をともに築いていきます。');

    $hero_img_url = get_theme_mod('hero_image');
    if (!$hero_img_url) {
      $hero_img_url = get_template_directory_uri() . '/images/head-image.jpg';
    }
    $hero_img_alt = get_theme_mod('hero_image_alt', 'service');
    ?>

    <section class="main_img_area" aria-labelledby="hero-title">
      <div class="hero_wrap">
        <!-- 左 -->
        <div class="hero_text">
          <?php if (!empty($hero_badge)): ?>
            <span class="hero_badge"><?php echo esc_html($hero_badge); ?></span>
          <?php endif; ?>

          <h1 id="hero-title" class="hero_title">
            <?php

            echo nl2br(esc_html($hero_title));
            ?><br>
            <span class="brand"><?php echo esc_html($hero_brand); ?></span>
          </h1>

          <p class="hero_desc">
            <?php

            echo nl2br(esc_html($hero_desc));
            ?>
          </p>
        </div>

        <!-- 右 -->
        <div class="hero_visual">
          <img src="<?php echo esc_url($hero_img_url); ?>" alt="<?php echo esc_attr($hero_img_alt); ?>" class="hero_img"
            loading="lazy" width="640" height="400">
        </div>
      </div>
    </section>


    <?php
    $concept_h3 = get_theme_mod('concept_h3', '「より便利に、より快適に」そんな想いを形にします。');
    $concept_p = get_theme_mod('concept_p', "私たちは、時代のニーズに応えるサービスを提供し、お客様にとって本当に価値のあるソリューションを追求しています。\n豊富な経験と確かな技術力を活かし、日々の業務効率化から新しい価値の創造まで幅広くサポートすることを目指しています。\nお客様との信頼関係を大切にしながら、持続可能な未来を築くために挑戦を続けています。\n一つひとつのご要望に丁寧に向き合い、安心して任せていただけるパートナーでありたいと考えています。");
    ?>

    <div class="contents">
      <section id="sec01" data-aos="fade-up">
        <span class="hero_badge">CONCEPT</span>
        <h2>企業コンセプト</h2>

        <h3><?php echo esc_html($concept_h3); ?></h3>

        <p>
          <?php echo nl2br(esc_html($concept_p)); ?>
        </p>
      </section>
    </div>



    <div class="contents">
      <section id="sec02" data-aos="fade-up">
        <span class="hero_badge">SERVICE</span>
        <h2>事業案内</h2>
        <?php
        $service_h3 = get_theme_mod('service_h3', 'お客様のニーズに合わせた幅広いサービスを提供し、 トータルサポートします。');
        ?>
        <h3><?php echo esc_html($service_h3); ?></h3>

        <div class="service_grid">
          <?php
          $cards = 2;
          for ($i = 1; $i <= $cards; $i++):
            $h4 = get_theme_mod("service_{$i}_h4", "事業{$i}");
            $b = get_theme_mod("service_{$i}_b", "事業{$i}概要");
            $p = get_theme_mod("service_{$i}_p", "事業{$i}詳細。例文例文例文…");
            $img = get_theme_mod("service_{$i}_img");
            if (!$img) {

              $img = get_theme_file_uri('images/service.jpg');
            }
            $imgAlt = get_theme_mod("service_{$i}_img_alt", 'service');
            ?>
            <article class="service_card">
              <div class="service_icon_wrapper">
                <img src="<?php echo esc_url($img); ?>" alt="<?php echo esc_attr($imgAlt); ?>" class="service_icon">
              </div>
              <h4><?php echo esc_html($h4); ?></h4>
              <b><?php echo esc_html($b); ?></b>
              <p><?php echo nl2br(esc_html($p)); ?></p>
            </article>
          <?php endfor; ?>
        </div>
      </section>
    </div>




    <div class="contents">
      <section id="sec05" data-aos="fade-up">
        <span class="hero_badge">PRODUCTS</span>
        <h2>販売商品</h2>

        <div class="product-box">
          <?php
          $count = intval(get_theme_mod('products_count', 3));
          if ($count !== 2 && $count !== 3) {
            $count = 3;
          }

          for ($i = 1; $i <= $count; $i++):
            $h3 = get_theme_mod("product_{$i}_h3", "商品{$i}");
            $p = get_theme_mod("product_{$i}_p", "商品{$i}詳細。例文例文例文…");
            $img = get_theme_mod("product_{$i}_img");
            if (!$img) {

              $img = get_theme_file_uri('images/product.jpg');
            }
            $imgAlt = get_theme_mod("product_{$i}_img_alt", 'product');
            ?>
            <div class="product-item">
              <div class="txt_set05">
                <div class="thumb">
                  <img src="<?php echo esc_url($img); ?>" alt="<?php echo esc_attr($imgAlt); ?>" />
                </div>
                <h3><?php echo esc_html($h3); ?></h3>
                <p><?php echo nl2br(esc_html($p)); ?></p>
              </div>
            </div>
          <?php endfor; ?>
        </div>
      </section>
    </div>


    <div class="contents midori">
      <section id="sec06" data-aos="fade-up">
        <span class="hero_badge">CHOOSE US</span>

        <h2>
          <span class="company-name">
            <?php echo esc_html(get_bloginfo('name')); ?>
          </span>
          が選ばれた理由
        </h2>

        <div class="reason_grid">
          <?php
          for ($i = 1; $i <= 3; $i++):
            $h4 = get_theme_mod("reason_{$i}_h4", "特徴{$i}");
            $p = get_theme_mod("reason_{$i}_p", "アピール文");
            $icons = [
              1 => 'images/speed.svg',
              2 => 'images/goal.svg',
              3 => 'images/support.svg',
            ];
            $icon_uri = isset($icons[$i]) ? get_theme_file_uri($icons[$i]) : get_theme_file_uri('images/speed.svg');
            $icon_alt = ($i === 1 ? 'Speed' : ($i === 2 ? 'Goal' : 'Support'));
            ?>
            <article class="reason_card">
              <img src="<?php echo esc_url($icon_uri); ?>" alt="<?php echo esc_attr($icon_alt); ?>" class="reason_icon">
              <h4><?php echo esc_html($h4); ?></h4>
              <p><?php echo nl2br(esc_html($p)); ?></p>
            </article>
          <?php endfor; ?>
        </div>
      </section>
    </div>

    <?php
    $company_name = get_theme_mod('company_name', 'XXXX株式会社');
    $company_business = get_theme_mod('company_business', "事業1\n事業2");
    $company_established = get_theme_mod('company_established', '2024年10月');
    $company_ceo = get_theme_mod('company_ceo', 'もの　太郎');
    $company_address = get_theme_mod('company_address', "XXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXX");
    $company_map_src = get_theme_mod('company_map_src', '');
    $company_email = get_theme_mod('company_email', 'info@xxx.jp');

    if (empty($company_map_src)) {
      $company_map_src = '<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d6482.598349650699!2d139.76038924592368!3d35.66963475641292!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x60188be701836fbb%3A0x604685b30ba99851!2z44CSMTA0LTAwNjEg5Lic5Lqs6YO95Lit5aSu5Yy66ZO25bqn!5e0!3m2!1szh-CN!2sjp!4v1757034529133!5m2!1szh-CN!2sjp" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade';
    }
    ?>

    <div class="contents">
      <section id="sec03" data-aos="fade-up">
        <span class="hero_badge">COMPANY</span>
        <h2>会社概要</h2>


        <div class="company_card vertical">
          <dl class="kvlist">
            <div class="row">
              <dt>会社名</dt>
              <dd><?php echo esc_html($company_name); ?></dd>
            </div>

            <div class="row">
              <dt>事業内容</dt>
              <dd><?php echo nl2br(esc_html($company_business)); ?></dd>
            </div>

            <div class="row">
              <dt>設立</dt>
              <dd><?php echo esc_html($company_established); ?></dd>
            </div>

            <div class="row">
              <dt>代表者</dt>
              <dd><?php echo esc_html($company_ceo); ?></dd>
            </div>

            <div class="row">
              <dt>所在地</dt>
              <dd><?php echo nl2br(esc_html($company_address)); ?></dd>
            </div>
            <?php if (!empty($company_email)): ?>
              <div class="row">
                <dt>お問い合わせメール</dt>
                <dd>
                  <?php
                  $email_display = antispambot($company_email);
                  $email_href = 'mailto:' . antispambot($company_email);
                  ?>
                  <a href="<?php echo esc_attr($email_href); ?>" rel="nofollow noopener">
                    <?php echo esc_html($email_display); ?>
                  </a>
                </dd>
              </div>
            <?php endif; ?>
          </dl>
        </div>

        <!-- map -->
        <div class="map_wrap">
          <iframe src="<?php echo esc_url($company_map_src); ?>" loading="lazy"
            referrerpolicy="no-referrer-when-downgrade" allowfullscreen>
          </iframe>
        </div>

      </section>
    </div>



    <div class="contents">
      <section id="sec04" data-aos="fade-up">
        <span class="hero_badge">CONTACT</span>
        <h2>お問い合わせ</h2>
        <?php $sent = isset($_GET['sent']) ? intval($_GET['sent']) : null; ?>


        <?php if ($sent === 1): ?>
          <div class="notice success">送信しました。ありがとうございます。</div>
        <?php elseif ($sent === 0): ?>
          <div class="notice error">送信に失敗しました。時間をおいて再度お試しください。</div>
        <?php endif; ?>
        <div class="item_box">
          <form class="toiawase" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" method="post"
            accept-charset="UTF-8">
            <input type="hidden" name="action" value="contact_send">
            <?php wp_nonce_field('contact_send', 'contact_nonce'); ?>

            <input type="hidden" name="redirect_to" value="<?php echo esc_url(home_url('/#sec04')); ?>">
            <div>
              <label for="name">お名前
                <img src="<?php echo esc_url(get_theme_file_uri('images/require.png')); ?>" alt="必須" width="25"
                  height="15">
              </label>
              <input type="text" id="name" name="name" required autocomplete="name">
            </div>
            <div>
              <label for="company_name">会社名</label>
              <input type="text" id="company_name" name="company">
            </div>
            <div>
              <label for="mail">メールアドレス
                <img src="<?php echo esc_url(get_theme_file_uri('images/require.png')); ?>" alt="必須" width="25"
                  height="15">
              </label>
              <input type="email" id="mail" name="mail" required autocomplete="email">
            </div>
            <div>
              <label for="msg">お問い合わせ内容
                <img src="<?php echo esc_url(get_theme_file_uri('images/require.png')); ?>" alt="必須" width="25"
                  height="15">
              </label>
              <textarea id="msg" name="msg" rows="4" required></textarea>
            </div>
            <div class="form_submit">
              <input type="submit" class="btn-cta" value="送信する">
            </div>
          </form>
        </div>
      </section>
    </div>

    <!-- page_top -->
    <div id="page-top"><a href="#"></a></div>
    <!-- page_top END -->
    <footer>
      <small>Copyright &copy; Make IT Co.Ltd. All Rights Reserved.</small>
    </footer>
  </div>
  <!-- container -->

  <script src="jquery-3.3.1/jquery-3.3.1.min.js" type="text/javascript"></script>
  <script src="js/aos.js" type="text/javascript"></script>
  <script src="bootstrap-4.1.1/dist/js/bootstrap.bundle.js" type="text/javascript"></script>
  <script src="js/app.js" defer></script>
  <?php wp_footer(); ?>
</body>

</html>