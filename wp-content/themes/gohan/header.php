<header class="header">
<div class="swiper">
 <div class="swiper-wrapper">
                <div class="swiper-slide"> <img src="<?php echo esc_url(get_theme_mod('slideshow_image1', get_template_directory_uri() . '/img/head1.jpg')); ?>" alt=""></div>
                <div class="swiper-slide"> <img src="<?php echo esc_url(get_theme_mod('slideshow_image2', get_template_directory_uri() . '/img/head2.jpg')); ?>" alt=""></div>
                <div class="swiper-slide"> <img src="<?php echo esc_url(get_theme_mod('slideshow_image3', get_template_directory_uri() . '/img/head3.jpg')); ?>" alt=""></div>
            </div>
</div>

        <!-- 左侧 -->
        <div class="header-content">
            <div class="header-left">
                <div class="logo"><?php if ( get_theme_mod('custom_logo') ) : ?>
        <img src="<?php echo esc_url(get_theme_mod('custom_logo')); ?>" alt="">
    <?php endif; ?></div>
                <nav class="vertical-nav">
                    <ul>
                        <li><a href="#one"><?php echo esc_html(get_theme_mod('menu1', __('お知らせ', 'gohan'))); ?></a></li>
                        <li><a href="#two"><?php echo esc_html(get_theme_mod('menu2', __('料理人', 'gohan'))); ?></a></li>
                        <li><a href="#three"><?php echo esc_html(get_theme_mod('menu3', __('ランチメニュー', 'gohan'))); ?></a></li>
                        <li><a href="#four"><?php echo esc_html(get_theme_mod('menu4', __('ディナーメニュー', 'gohan'))); ?></a></li>
                        <li><a href="#five"><?php echo esc_html(get_theme_mod('menu5', __('インスタグラム', 'gohan'))); ?></a></li>
                        <li><a href="#six"><?php echo esc_html(get_theme_mod('menu6', __('アクセス', 'gohan'))); ?></a></li>
                    </ul>
                </nav>
            </div>

            <!-- 右侧 -->
            <div class="reservation">
                <h5>ご予約・お問い合わせ</h5>
                <h4 class="phone" onclick="showPhoneNumber()"><span class="icon-phone">
                <img src="<?php echo get_template_directory_uri(); ?>/img/tel.svg" alt="電話">
            </span><?php echo get_theme_mod('custom_phone_number', '012-345-678'); ?></h4>
                <a href="<?php echo esc_url(get_theme_mod('custom_site_link', 'https://www.hotpepper.jp/')); ?>" class="web-reservation1">
                    <img src="<?php echo get_template_directory_uri(); ?>/img/web.svg" alt="web icon" class="web-icon">
                    WEB予約はこちら
                </a>
            </div>

            <div class="swiper-caption">
                <h5><?php echo esc_html(get_theme_mod('slideshow_text1', __('下町の静けさの中で、贅沢なひとときを過ごしながら、四季折々の寿司を。', 'gohan'))); ?></h5>
            </div>
        </div>

        <div class="header-top">
            <div class="wrapper">
                <div class="logo"><img src="<?php echo esc_url(get_theme_mod('custom_logo')); ?>" alt=""></div>
                <!-- menu -->
                <button class="menu-button" aria-label="Open Menu">
                    <img src="<?php echo get_template_directory_uri(); ?>/img/menu.svg" alt="Menu Icon">
                </button>
            </div>
        </div>

        <!-- Overlay -->
        <div class="overlay">
            <!-- Close -->
            <button class="close-button" aria-label="Close Menu">
            <img src="<?php echo get_template_directory_uri(); ?>/img/close.svg" alt="Close Icon">
            </button>
            <div class="overlay-content">
                <div class="logo"><img src="<?php echo esc_url(get_theme_mod('custom_logo')); ?>" alt=""></div>
                <nav class="horizontal-nav">
                    <ul>
                        <li><a href="#one"><?php echo esc_html(get_theme_mod('menu1', __('お知らせ', 'gohan'))); ?></a></li>
                        <li><a href="#two"><?php echo esc_html(get_theme_mod('menu2', __('料理人', 'gohan'))); ?></a></li>
                        <li><a href="#three"><?php echo esc_html(get_theme_mod('menu3', __('ランチメニュー', 'gohan'))); ?></a></li>
                        <li><a href="#four"><?php echo esc_html(get_theme_mod('menu4', __('ディナーメニュー', 'gohan'))); ?></a></li>
                        <li><a href="#five"><?php echo esc_html(get_theme_mod('menu5', __('インスタグラム', 'gohan'))); ?></a></li>
                        <li><a href="#six"><?php echo esc_html(get_theme_mod('menu6', __('アクセス', 'gohan'))); ?></a></li>
                    </ul>
                </nav>
                <div class="reservation">
                    <h5>ご予約・お問い合わせ</h5>
                    <h4 class="phone"><?php echo get_theme_mod('custom_phone_number', '012-345-678'); ?></h4>
                    <a href="<?php echo esc_url(get_theme_mod('custom_site_link', 'https://www.hotpepper.jp/')); ?>" class="web-reservation">
                        <img src="<?php echo get_template_directory_uri(); ?>/img/web.svg" alt="web icon" class="web-icon">
                        WEB予約はこちら
                    </a>
                </div>
                <div class="social-icons">
    <?php
    $x_site_link = get_theme_mod('x_site_link', '');
    $ins_site_link = get_theme_mod('ins_site_link', '');


    if (!empty($x_site_link)) : ?>
        <a href="<?php echo esc_url($x_site_link); ?>">
            <img src="<?php echo get_template_directory_uri(); ?>/img/x.svg" alt="X">
        </a>
    <?php endif; ?>

    <?php if (!empty($ins_site_link)) : ?>
        <a href="<?php echo esc_url($ins_site_link); ?>">
            <img src="<?php echo get_template_directory_uri(); ?>/img/ins.svg" alt="Instagram">
        </a>
    <?php endif; ?>
</div>
            </div>
        </div>

    </header>