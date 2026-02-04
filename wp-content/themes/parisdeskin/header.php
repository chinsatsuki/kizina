<?php
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php wp_title(''); ?> | <?php bloginfo('name'); ?></title>
  <meta name="description" content="パリスデスキンのサロンでは、脱毛、フェイシャルエステ、アイラッシュ、トータル美容のサービスを提供しています。お客様一人ひとりに合わせた施術を行い、リラックスした時間をお楽しみいただけます。">
  <meta name="keywords" content="美容院, 脱毛, フェイシャルエステ, アイラッシュ, トータル美容, 岐阜, 柏">

  <!-- Open Graph -->
  <meta property="og:type" content="website">
  <meta property="og:title" content="<?php wp_title(''); ?> | <?php bloginfo('name'); ?>">
  <meta property="og:description" content="パリスデスキンのサロンでは、脱毛、フェイシャルエステ、アイラッシュ、トータル美容のサービスを提供しています。お客様一人ひとりに合わせた施術を行い、リラックスした時間をお楽しみいただけます。">
  <meta property="og:image" content="URL_TO_IMAGE">
  <meta property="og:url" content="<?php echo get_permalink(); ?>">

  <!-- Twitter Card -->
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="<?php wp_title(''); ?> | <?php bloginfo('name'); ?>">
  <meta name="twitter:description" content="パリスデスキンのサロンでは、脱毛、フェイシャルエステ、アイラッシュ、トータル美容のサービスを提供しています。お客様一人ひとりに合わせた施術を行い、リラックスした時間をお楽しみいただけます。">
  <meta name="twitter:image" content="URL_TO_IMAGE">

  <link rel="canonical" href="<?php echo get_permalink(); ?>">
  <link rel="icon" href="<?php echo get_template_directory_uri(); ?>/images/favicon.ico" type="image/x-icon">
  <?php wp_head(); ?>

  <!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-PZP9KBVR1G"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-PZP9KBVR1G');
</script>
</head>


<body <?php body_class(); ?>>

  <header class="site-header">
    <div class="wrapper header-inner">

      <!-- LOGO エリア -->
      <div class="site-branding">
        <a href="<?php echo esc_url(home_url('/')); ?>" class="logo-link">
          <img src="<?php echo get_template_directory_uri(); ?>/assets/images/LOGO.png"
            alt="<?php bloginfo('name'); ?>" class="site-logo-img">
        </a>
      </div>
      <!-- ハンバーガーボタン（モバイル時のみ表示） -->
      <button class="mobile-menu-toggle" aria-label="メニューを開く">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/svg/nav-menu.svg" alt="">
      </button>

      <nav class="site-navigation">
        <ul class="nav-menu">
          <li class="nav-item">
            <a href="/about">
              <span class="text-wrap">
                <span class="en">ABOUT</span>
                <span class="jp">サロン</span>
              </span>
            </a>
          </li>
          <li class="nav-item has-submenu">
            <a href="/service">
              <span class="text-wrap">
                <span class="en">SERVICE</span>
                <span class="jp">サービス</span>
              </span>
            </a>
            <ul class="sub-menu">
              <li>
                <a href="/services/hairremoval">
                  <span class="text-wrap">
                    <span class="en">Hair Removal</span>
                    <span class="jp">脱毛</span>
                  </span>
                </a>
              </li>
              <li>
                <a href="/services/facial">
                  <span class="text-wrap">
                    <span class="en">Facial Esthetic</span>
                    <span class="jp">フェイシャル</span>
                  </span>
                </a>
              </li>
              <li>
                <a href="/services/slimming">
                  <span class="text-wrap">
                    <span class="en">Slimming</span>
                    <span class="jp">瘦身</span>
                  </span>
                </a>
              </li>
              <li>
                <a href="/services/eyelash">
                  <span class="text-wrap">
                    <span class="en">Eyelash</span>
                    <span class="jp">アイラッシュ</span>
                  </span>
                </a>
              </li>
            </ul>
          </li>
          <li class="nav-item">
            <a href="/guide">
              <span class="text-wrap">
                <span class="en">GUIDE</span>
                <span class="jp">利用案内</span>
              </span>
            </a>
          </li>
          <li class="nav-item">
            <a href="/news">
              <span class="text-wrap">
                <span class="en">NEWS</span>
                <span class="jp">お知らせ</span>
              </span>
            </a>
          </li>
          <li class="nav-item">
            <a href="/salon">
              <span class="text-wrap">
                <span class="en">SALON</span>
                <span class="jp">サロン一覧</span>
              </span>
            </a>
          </li>
          <li class="nav-item menu-btn menu-btn-recruit">
            <a href="/recruit">
              <span class="text-wrap">
                <span class="en">RECRUIT</span>
                <span class="jp">採用情報</span>
              </span>
            </a>
          </li>
          <li class="nav-item menu-btn menu-btn-franchise">
            <a href="https://fc.creative-caravan.jp/">
              <span class="text-wrap">
                <span class="en">FRANCHISE</span>
                <span class="jp">開業を希望の方へ</span>
              </span>
            </a>
          </li>
        </ul>
      </nav>


    </div>


  </header>

   <!-- モバイル全画面メニュー -->
    <div class="mobile-menu-overlay">
      <div class="mobile-menu-panel">
        <!-- 上：ロゴ -->
        <div class="mobile-menu-header">
          <img src="<?php echo get_template_directory_uri(); ?>/assets/images/logo.png"
            alt="<?php bloginfo('name'); ?>">
          <button class="mobile-menu-close" aria-label="閉じる">&times;</button>
        </div>

        <!-- 中央：ナビ項目 -->
        <ul class="mobile-nav-menu">
          <li><a href="/about"><span class="en">ABOUT</span><br><span class="jp">サロン</span></a></li>
          <li><a href="/service"><span class="en">SERVICE</span><br><span class="jp">サービス</span></a></li>
          <li><a href="/guide"><span class="en">GUIDE</span><br><span class="jp">利用案内</span></a></li>
          <li><a href="/news"><span class="en">NEWS</span><br><span class="jp">お知らせ</span></a></li>
          <li><a href="/salon"><span class="en">SALON</span><br><span class="jp">サロン一覧</span></a></li>
          <li><a href="/recruit" class="btn-recruit"><span class="en">RECRUIT</span><br><span class="jp">採用情報</span></a>
          </li>
          <li><a href="https://fc.creative-caravan.jp/" class="btn-franchise"><span class="en">FRANCHISE</span><br><span
                class="jp">開業を希望の方へ</span></a></li>
        </ul>

        <!-- 下：ボタン -->
        <div class="mobile-menu-footer">
          <a href="/salon" class="mobile-btn secondary">サロンを予約</a>
          <a href="/contact" class="mobile-btn primary">お問い合わせ</a>
        </div>
      </div>
    </div>