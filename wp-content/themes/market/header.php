<?php
/**
 * MISTER’s MARKET テーマ用カスタムヘッダー
 */
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo( 'charset' ); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<?php
// SVG アイコンのパス設定
$svg_dir    = get_stylesheet_directory_uri() . '/assets/svg';
$icon_open  = esc_url( $svg_dir . '/open.svg' );
$icon_close = esc_url( $svg_dir . '/close.svg' );
?>

<header class="site-header" role="banner">
  <div class="site-header__inner">

    <!-- ロゴエリア -->
    <div class="site-branding">
      <?php
      if ( function_exists( 'the_custom_logo' ) && has_custom_logo() ) {
        the_custom_logo();
      } else {
      ?>
        <a class="site-title" href="<?php echo esc_url( home_url( '/' ) ); ?>">
          <?php bloginfo( 'name' ); ?>
        </a>
      <?php
      }
      ?>
    </div>

    <!-- モバイル用ハンバーガーボタン -->
    <button
      class="menu-toggle"
      id="menu-toggle"
      aria-label="メニューを開く"
      aria-expanded="false"
      data-open-icon="<?php echo $icon_open; ?>"
      data-close-icon="<?php echo $icon_close; ?>"
    >
      <img
        id="menu-toggle-icon"
        src="<?php echo $icon_open; ?>"
        alt="メニュー開く"
      >
    </button>

    <!-- PC用グローバルナビ -->
    <nav class="site-navigation" role="navigation" aria-label="グローバルナビ">
      <ul class="nav-menu">
        <li class="nav-item">
          <a href="<?php echo home_url('/'); ?>">
            <span class="nav-main">作り手の音</span>
            <span class="nav-sub">MAKER MARKET</span>
          </a>
        </li>
        <li class="nav-item">
          <a href="<?php echo home_url('/craftsmen'); ?>">
            <span class="nav-main">作り手一覧</span>
            <span class="nav-sub">CRAFTERS</span>
          </a>
        </li>
        <li class="nav-item">
          <a href="<?php echo home_url('/contact'); ?>">
            <span class="nav-main">お問い合わせ</span>
            <span class="nav-sub">CONTACT</span>
          </a>
        </li>
      </ul>
    </nav>
  </div>
</header>

<!-- モバイルメニューオーバーレイ -->
<div class="mobile-menu-overlay" id="mobile-menu">
  <!-- 閉じるボタン -->
  <button class="menu-close" id="menu-close" aria-label="メニューを閉じる">
    <img src="<?php echo $icon_close; ?>" alt="閉じる">
  </button>

  <div class="mobile-menu-inner">
    <!-- モバイル用ロゴ -->
    <div class="mobile-logo">
      <?php
      if ( function_exists('the_custom_logo') && has_custom_logo() ) {
        the_custom_logo();
      } else {
      ?>
        <a class="mobile-site-title" href="<?php echo esc_url( home_url('/') ); ?>">
          <?php bloginfo('name'); ?>
        </a>
      <?php
      }
      ?>
    </div>

    <!-- モバイルナビメニュー -->
    <ul class="mobile-nav-menu">
      <li><a href="<?php echo home_url('/'); ?>">作り手の音</a></li>
      <li><a href="<?php echo home_url('/craftsmen'); ?>">作り手一覧</a></li>
      <li><a href="<?php echo home_url('/contact'); ?>">お問い合わせ</a></li>
    </ul>
  </div>
</div>

<div id="content" class="site-content">
