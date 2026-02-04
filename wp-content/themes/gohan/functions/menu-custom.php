<?php
function my_theme_customize_register($wp_customize) {
    $wp_customize->add_section('menu_custom_section', array(
        'title' => __('メニューカスタマイズ', 'gohan'),
        'priority' => 0,
    ));
    //  メニュー1
    $wp_customize->add_setting("menu1", array(
        'default' => "お知らせ",
        'sanitize_callback' => 'sanitize_text_field',
    ));


    $wp_customize->add_control("menu1_control", array(
        'label' => __("メニュー1", 'gohan'),
        'section' => 'menu_custom_section',
        'settings' => "menu1",
        'type' => 'text',
    ));
    //  メニュー2（空白可能）
    $wp_customize->add_setting("menu2", array(
        'default' => "料理人",
        'sanitize_callback' => 'sanitize_text_field',
    ));


    $wp_customize->add_control("menu2_control", array(
        'label' => __("メニュー2（空白可能）", 'gohan'),
        'section' => 'menu_custom_section',
        'settings' => "menu2",
        'type' => 'text',
    ));
    //  メニュー3
    $wp_customize->add_setting("menu3", array(
        'default' => "ランチメニュー",
        'sanitize_callback' => 'sanitize_text_field',
    ));


    $wp_customize->add_control("menu3_control", array(
        'label' => __("メニュー3", 'gohan'),
        'section' => 'menu_custom_section',
        'settings' => "menu3",
        'type' => 'text',
    ));
    //  メニュー4（空白可能）
    $wp_customize->add_setting("menu4", array(
        'default' => "ディナーメニュー",
        'sanitize_callback' => 'sanitize_text_field',
    ));


    $wp_customize->add_control("menu4_control", array(
        'label' => __("メニュー4（空白可能）", 'gohan'),
        'section' => 'menu_custom_section',
        'settings' => "menu4",
        'type' => 'text',
    ));
    //  メニュー5（空白可能）
    $wp_customize->add_setting("menu5", array(
        'default' => "インスタグラム",
        'sanitize_callback' => 'sanitize_text_field',
    ));


    $wp_customize->add_control("menu5_control", array(
        'label' => __("メニュー5（空白可能）", 'gohan'),
        'section' => 'menu_custom_section',
        'settings' => "menu5",
        'type' => 'text',
    ));
    //  メニュー6
    $wp_customize->add_setting("menu6", array(
        'default' => "アクセス",
        'sanitize_callback' => 'sanitize_text_field',
    ));


    $wp_customize->add_control("menu6_control", array(
        'label' => __("メニュー6", 'gohan'),
        'section' => 'menu_custom_section',
        'settings' => "menu6",
        'type' => 'text',
    ));
}
add_action('customize_register', 'my_theme_customize_register');
