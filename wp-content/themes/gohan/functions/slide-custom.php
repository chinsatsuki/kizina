<?php
/*スライドショー設置
* ---------------------------------------- */
function my_slideshow_customize_register($wp_customize) {
    // Slideshow Panel
    $wp_customize->add_panel('slideshow_panel', array(
        'title'    => 'スライドショー設定',
        'priority' => 1,
    ));

    // Slideshow Section
    $wp_customize->add_section('slideshow_section', array(
        'title'    => 'スライドショーセクション',
        'panel'    => 'slideshow_panel',
        'priority' => 2,
    ));

    // キャッチコピー
    $wp_customize->add_setting('slideshow_text1', array(
        'default'           => '下町の静けさの中で、贅沢なひとときを過ごしながら、四季折々の寿司を。',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'refresh',
    ));

    $wp_customize->add_control('slideshow_text1_control', array(
        'label'    => 'キャッチコピー',
        'section'  => 'slideshow_section',
        'settings' => 'slideshow_text1',
        'type'     => 'text',
    ));


    // スライド画像1枚目
    $wp_customize->add_setting('slideshow_image1', array(
        'default'           => get_template_directory_uri() . '/img/1440X680.jpg',
        'transport'         => 'refresh',
        'sanitize_callback' => 'esc_url_raw',
    ));

    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'slideshow_image1_control', array(
        'label'    => 'スライド画像1枚目',
        'section'  => 'slideshow_section',
        'settings' => 'slideshow_image1',
    )));

     // スライド画像2枚目
     $wp_customize->add_setting('slideshow_image2', array(
        'default'           => get_template_directory_uri() . '/img/1440X680.jpg',
        'transport'         => 'refresh',
        'sanitize_callback' => 'esc_url_raw',
    ));

    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'slideshow_image2_control', array(
        'label'    => 'スライド画像2枚目',
        'section'  => 'slideshow_section',
        'settings' => 'slideshow_image2',
    )));

     // スライド画像3枚目
     $wp_customize->add_setting('slideshow_image3', array(
        'default'           => get_template_directory_uri() . '/img/1440X680.jpg',
        'transport'         => 'refresh',
        'sanitize_callback' => 'esc_url_raw',
    ));

    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'slideshow_image3_control', array(
        'label'    => 'スライド画像3枚目',
        'section'  => 'slideshow_section',
        'settings' => 'slideshow_image3',
    )));

}
add_action('customize_register', 'my_slideshow_customize_register');