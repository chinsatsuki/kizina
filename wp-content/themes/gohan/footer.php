<footer class="footer">
        <div class="wrapper">
            <div class="footer-content">
                <div class="footer-logo">
                <img src="<?php echo esc_url(get_theme_mod('custom_logo')); ?>" alt="">
                </div>
                <div class="footer-right">
                    <nav class="footer-nav">
                        <ul>
                            <li><a href="#one"><?php echo esc_html(get_theme_mod('menu1', __('お知らせ', 'gohan'))); ?></a></li>
                            <li><a href="#two"><?php echo esc_html(get_theme_mod('menu2', __('料理人', 'gohan'))); ?></a></li>
                            <li><a href="#three"><?php echo esc_html(get_theme_mod('menu3', __('ランチメニュー', 'gohan'))); ?></a></li>
                            <li><a href="#four"><?php echo esc_html(get_theme_mod('menu4', __('ディナーメニュー', 'gohan'))); ?></a></li>
                            <li><a href="#five"><?php echo esc_html(get_theme_mod('menu5', __('インスタグラム', 'gohan'))); ?></a></li>
                            <li><a href="#six"><?php echo esc_html(get_theme_mod('menu6', __('アクセス', 'gohan'))); ?></a></li>
                        </ul>
                    </nav>
                    <div class="footer-social">
    <?php
    $x_site_link = get_theme_mod('x_site_link', '');
    $ins_site_link = get_theme_mod('ins_site_link', '');

    if (!empty($x_site_link)) : ?>
        <a href="<?php echo esc_url($x_site_link); ?>" class="social-icon">
            <img src="<?php echo get_template_directory_uri(); ?>/img/x.svg" alt="X Icon">
        </a>
    <?php endif; ?>

    <?php if (!empty($ins_site_link)) : ?>
        <a href="<?php echo esc_url($ins_site_link); ?>" class="social-icon">
            <img src="<?php echo get_template_directory_uri(); ?>/img/ins.svg" alt="Instagram Icon">
        </a>
    <?php endif; ?>
</div>

                </div>
            </div>
            <div class="footer-copyright">
                <p>Copyright By <?php echo get_theme_mod('custom_companyname', '株式会社XXXX'); ?></p>
            </div>
        </div>
    </footer>