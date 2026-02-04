<?php
/**
 * Header Template
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>

  <header class="header">
    <div class="wrapper nav-wrapper">

      <!-- ================= LOGO ================= -->
      <div class="nav-logo">
        <a href="<?php echo esc_url(home_url('/')); ?>">
          <?php
          if (has_custom_logo()) {
            the_custom_logo();
          } else {
            echo '<h1 class="site-title">' . get_bloginfo('name') . '</h1>';
          }
          ?>
        </a>
      </div>

      <!-- ================= NAV MENU ================= -->
      <nav class="nav-menu">
        <ul>
          <li><a href="#" class="nav-cta">ホーム</a></li>
          <li><a href="#brand" class="nav-cta">ブランド</a></li>
          <li><a href="#product" class="nav-cta">プロダクト</a></li>
          <li><a href="#news" class="nav-cta">ニュース</a></li>
          <li><a href="#access" class="nav-cta">アクセス</a></li>
          <li><a href="#" class="nav-btn">お問い合わせ</a></li>
        </ul>
      </nav>

      <!-- ================= MOBILE NAV BUTTON ================= -->
      <div class="nav-toggle">
        <span></span><span></span><span></span>
      </div>

    </div>
  </header>