<?php
/**
 * Theme Functions
 */

// ==============================
// 基本テーマサポート
// ==============================
function miyabi_theme_setup()
{

  // カスタムロゴ
  add_theme_support('custom-logo', [
    'height' => 80,
    'width' => 200,
    'flex-height' => true,
    'flex-width' => true,
  ]);

  // タイトルタグ
  add_theme_support('title-tag');

  // アイキャッチ
  add_theme_support('post-thumbnails');

  // メニュー登録
  register_nav_menus([
    'header-menu' => 'ヘッダーメニュー',
    'footer-menu' => 'フッターメニュー'
  ]);
}
add_action('after_setup_theme', 'miyabi_theme_setup');



// ==============================
// カスタマイザー追加
// ==============================
function miyabi_customize_register($wp_customize)
{

  // ------------------------------
  // Footer Copyright
  // ------------------------------
  $wp_customize->add_section('miyabi_footer_section', [
    'title' => 'フッター設定',
    'priority' => 32,
  ]);

  $wp_customize->add_setting('footer_copy', [
    'default' => '© 2025 MIYABI Cosmetics. All rights reserved.',
    'sanitize_callback' => 'sanitize_text_field',
  ]);

  $wp_customize->add_control('footer_copy_control', [
    'label' => 'フッターコピー文',
    'section' => 'miyabi_footer_section',
    'settings' => 'footer_copy',
    'type' => 'text',
  ]);

  // ------------------------------
  // お問い合わせリンク
  // ------------------------------
  $wp_customize->add_section('miyabi_contact_section', [
    'title' => 'お問い合わせ設定',
    'priority' => 30,
  ]);

  $wp_customize->add_setting('contact_link', [
    'default' => '#',
    'sanitize_callback' => 'esc_url_raw',
  ]);

  $wp_customize->add_control('contact_link_control', [
    'label' => 'お問い合わせリンク URL',
    'section' => 'miyabi_contact_section',
    'settings' => 'contact_link',
    'type' => 'url'
  ]);


  // ------------------------------
  // メインカラー
  // ------------------------------
  $wp_customize->add_section('miyabi_color_section', [
    'title' => 'テーマカラー',
    'priority' => 31,
  ]);

  // maincolor
  $wp_customize->add_setting('main_color', [
    'default' => '#C59966',
    'sanitize_callback' => 'sanitize_hex_color'
  ]);

  $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'main_color_control', [
    'label' => 'メインカラー',
    'section' => 'miyabi_color_section',
    'settings' => 'main_color'
  ]));


  // ==============================
  // Slideshow Section
  // ==============================
  $wp_customize->add_section('miyabi_slideshow_section', [
    'title' => 'スライドショー設定',
    'priority' => 20,
  ]);

  // Main Title (H1)
  $wp_customize->add_setting('slide_main_title', [
    'default' => '肌に、自信とやさしさを。',
    'sanitize_callback' => 'sanitize_text_field',
    'transport' => 'refresh',
  ]);

  $wp_customize->add_control('slide_main_title_control', [
    'label' => 'メインタイトル',
    'section' => 'miyabi_slideshow_section',
    'settings' => 'slide_main_title',
    'type' => 'text',
  ]);

  // Subtitle (P)
  $wp_customize->add_setting('slide_sub_title', [
    'default' => 'あなたの美しさを引き出す高品質なスキンケア',
    'sanitize_callback' => 'sanitize_text_field',
    'transport' => 'refresh',
  ]);

  $wp_customize->add_control('slide_sub_title_control', [
    'label' => 'サブタイトル',
    'section' => 'miyabi_slideshow_section',
    'settings' => 'slide_sub_title',
    'type' => 'text',
  ]);

  // Button Link
  $wp_customize->add_setting('slide_button_link', [
    'default' => '#',
    'sanitize_callback' => 'esc_url_raw',
    'transport' => 'refresh',
  ]);

  $wp_customize->add_control('slide_button_link_control', [
    'label' => 'ボタンリンクURL',
    'section' => 'miyabi_slideshow_section',
    'settings' => 'slide_button_link',
    'type' => 'url',
  ]);

  // Slide 1
  $wp_customize->add_setting('slide_image_1');
  $wp_customize->add_control(new WP_Customize_Media_Control($wp_customize, 'slide_image_1_control', [
    'label' => 'スライド画像 1',
    'section' => 'miyabi_slideshow_section',
    'settings' => 'slide_image_1',
  ]));

  // Slide 2
  $wp_customize->add_setting('slide_image_2');
  $wp_customize->add_control(new WP_Customize_Media_Control($wp_customize, 'slide_image_2_control', [
    'label' => 'スライド画像 2',
    'section' => 'miyabi_slideshow_section',
    'settings' => 'slide_image_2',
  ]));

  // Slide 3
  $wp_customize->add_setting('slide_image_3');
  $wp_customize->add_control(new WP_Customize_Media_Control($wp_customize, 'slide_image_3_control', [
    'label' => 'スライド画像 3',
    'section' => 'miyabi_slideshow_section',
    'settings' => 'slide_image_3',
  ]));


  // ==============================
  // Campaign Section
  // ==============================
  $wp_customize->add_section('miyabi_campaign_section', [
    'title' => 'キャンペーン設定',
    'priority' => 21,
  ]);

  // Campaign Title (h2)
  $wp_customize->add_setting('campaign_title', [
    'default' => '冬の特別キャンペーン開催中',
    'sanitize_callback' => 'sanitize_text_field',
    'transport' => 'refresh',
  ]);

  $wp_customize->add_control('campaign_title_control', [
    'label' => 'キャンペーンタイトル',
    'section' => 'miyabi_campaign_section',
    'settings' => 'campaign_title',
    'type' => 'text',
  ]);

  // Campaign Description (p)
  $wp_customize->add_setting('campaign_desc', [
    'default' => '期間限定： ご来店の方へ、対象製品を2点以上ご購入で15%OFF ｜ 2025年12月31日まで',
    'sanitize_callback' => 'sanitize_text_field',
    'transport' => 'refresh',
  ]);

  $wp_customize->add_control('campaign_desc_control', [
    'label' => 'キャンペーン説明文',
    'section' => 'miyabi_campaign_section',
    'settings' => 'campaign_desc',
    'type' => 'text',
  ]);

  // ==============================
  // About Section
  // ==============================
  $wp_customize->add_section('miyabi_about_section', [
    'title' => 'ブランド紹介設定',
    'priority' => 22,
  ]);

  // About Image
  $wp_customize->add_setting('about_image');
  $wp_customize->add_control(new WP_Customize_Media_Control($wp_customize, 'about_image_control', [
    'label' => '左側のメイン画像',
    'section' => 'miyabi_about_section',
    'settings' => 'about_image',
  ]));

  // Title (H2)
  $wp_customize->add_setting('about_title', [
    'default' => 'MIYABI',
    'sanitize_callback' => 'sanitize_text_field',
    'transport' => 'refresh',
  ]);
  $wp_customize->add_control('about_title_control', [
    'label' => 'タイトル）',
    'section' => 'miyabi_about_section',
    'settings' => 'about_title',
    'type' => 'text',
  ]);

  // Description 1
  $wp_customize->add_setting('about_desc_1', [
    'default' => 'MIYABIは、すべての女性が自分らしい美しさを輝かせることができるよう、上質なスキンケア製品をお届けしています。',
    'sanitize_callback' => 'sanitize_textarea_field',
    'transport' => 'refresh',
  ]);
  $wp_customize->add_control('about_desc_1_control', [
    'label' => '説明文１',
    'section' => 'miyabi_about_section',
    'settings' => 'about_desc_1',
    'type' => 'textarea',
  ]);

  // Description 2
  $wp_customize->add_setting('about_desc_2', [
    'default' => '厳選された天然由来成分と最新の美容技術を融合させ、肌にやさしく、確かな効果を実感していただける製品づくりを追求しています。',
    'sanitize_callback' => 'sanitize_textarea_field',
    'transport' => 'refresh',
  ]);
  $wp_customize->add_control('about_desc_2_control', [
    'label' => '説明文２',
    'section' => 'miyabi_about_section',
    'settings' => 'about_desc_2',
    'type' => 'textarea',
  ]);

  // Icon text 1
  $wp_customize->add_setting('about_icon_1', [
    'default' => '品質保証',
    'sanitize_callback' => 'sanitize_text_field',
    'transport' => 'refresh',
  ]);
  $wp_customize->add_control('about_icon_1_control', [
    'label' => 'アイコン1のテキスト',
    'section' => 'miyabi_about_section',
    'settings' => 'about_icon_1',
    'type' => 'text',
  ]);

  // Icon text 2
  $wp_customize->add_setting('about_icon_2', [
    'default' => '品質保証',
    'sanitize_callback' => 'sanitize_text_field',
    'transport' => 'refresh',
  ]);
  $wp_customize->add_control('about_icon_2_control', [
    'label' => 'アイコン2のテキスト',
    'section' => 'miyabi_about_section',
    'settings' => 'about_icon_2',
    'type' => 'text',
  ]);

  // Icon text 3
  $wp_customize->add_setting('about_icon_3', [
    'default' => '品質保証',
    'sanitize_callback' => 'sanitize_text_field',
    'transport' => 'refresh',
  ]);
  $wp_customize->add_control('about_icon_3_control', [
    'label' => 'アイコン3のテキスト',
    'section' => 'miyabi_about_section',
    'settings' => 'about_icon_3',
    'type' => 'text',
  ]);

  // ==============================
  // Products Section
  // ==============================
  $wp_customize->add_section('miyabi_products_section', [
    'title' => 'プロダクト設定',
    'priority' => 23,
  ]);

  // Section Title
  $wp_customize->add_setting('products_title', [
    'default' => 'プロダクト',
    'sanitize_callback' => 'sanitize_text_field',
    'transport' => 'refresh',
  ]);
  $wp_customize->add_control('products_title_control', [
    'label' => 'セクションタイトル',
    'section' => 'miyabi_products_section',
    'settings' => 'products_title',
    'type' => 'text',
  ]);

  // Section Subtitle
  $wp_customize->add_setting('products_subtitle', [
    'default' => 'あなたの肌に合わせた、こだわりの製品をご用意しています',
    'sanitize_callback' => 'sanitize_text_field',
    'transport' => 'refresh',
  ]);
  $wp_customize->add_control('products_subtitle_control', [
    'label' => 'サブタイトル',
    'section' => 'miyabi_products_section',
    'settings' => 'products_subtitle',
    'type' => 'text',
  ]);

  // 6 product items
  for ($i = 1; $i <= 6; $i++) {

    // Image
    $wp_customize->add_setting("product_image_$i");
    $wp_customize->add_control(new WP_Customize_Media_Control(
      $wp_customize,
      "product_image_{$i}_control",
      [
        'label' => "商品画像 $i",
        'section' => 'miyabi_products_section',
        'settings' => "product_image_$i",
      ]
    ));

    // Name
    $wp_customize->add_setting("product_name_$i", [
      'default' => '製品名',
      'sanitize_callback' => 'sanitize_text_field',
      'transport' => 'refresh',
    ]);
    $wp_customize->add_control("product_name_{$i}_control", [
      'label' => "製品名 $i",
      'section' => 'miyabi_products_section',
      'settings' => "product_name_$i",
      'type' => 'text',
    ]);

    // Description
    $wp_customize->add_setting("product_desc_$i", [
      'default' => '肌の奥深くまで潤いを届ける美容液',
      'sanitize_callback' => 'sanitize_text_field',
      'transport' => 'refresh',
    ]);
    $wp_customize->add_control("product_desc_{$i}_control", [
      'label' => "製品説明 $i",
      'section' => 'miyabi_products_section',
      'settings' => "product_desc_$i",
      'type' => 'text',
    ]);
  }

  // Button Text
  $wp_customize->add_setting('product_button_text', [
    'default' => '購入はこちらへ',
    'sanitize_callback' => 'sanitize_text_field',
    'transport' => 'refresh',
  ]);
  $wp_customize->add_control('product_button_text_control', [
    'label' => 'ボタンテキスト',
    'section' => 'miyabi_products_section',
    'settings' => "product_button_text",
    'type' => 'text',
  ]);

  // Button Link
  $wp_customize->add_setting('product_button_link', [
    'default' => '#',
    'sanitize_callback' => 'esc_url_raw',
    'transport' => 'refresh',
  ]);
  $wp_customize->add_control('product_button_link_control', [
    'label' => 'ボタンリンクURL',
    'section' => 'miyabi_products_section',
    'settings' => "product_button_link",
    'type' => 'url',
  ]);

  // ==============================
// Access Section
// ==============================
  $wp_customize->add_section('miyabi_access_section', [
    'title' => 'アクセス設定',
    'priority' => 24,
  ]);

  // Section Title
  $wp_customize->add_setting('access_title', [
    'default' => 'アクセス',
    'sanitize_callback' => 'sanitize_text_field',
  ]);
  $wp_customize->add_control('access_title_control', [
    'label' => 'タイトル（H2）',
    'section' => 'miyabi_access_section',
    'settings' => 'access_title',
    'type' => 'text',
  ]);

  // Section Subtitle
  $wp_customize->add_setting('access_subtitle', [
    'default' => 'お気軽にご来店ください。スタッフ一同お待ちしております',
    'sanitize_callback' => 'sanitize_text_field',
  ]);
  $wp_customize->add_control('access_subtitle_control', [
    'label' => 'サブタイトル（P）',
    'section' => 'miyabi_access_section',
    'settings' => 'access_subtitle',
    'type' => 'text',
  ]);

  // Google Map Iframe URL
  $wp_customize->add_setting('access_map_url', [
    'default' => 'https://www.google.com/maps/embed?...',
    'sanitize_callback' => 'esc_url_raw',
  ]);
  $wp_customize->add_control('access_map_url_control', [
    'label' => 'Google Map URL（iframe src）',
    'section' => 'miyabi_access_section',
    'settings' => 'access_map_url',
    'type' => 'url',
  ]);

  // ----------- 4 Right Info Items -----------

  // Address
  $wp_customize->add_setting('access_address', [
    'default' => '東京都〇〇区〇〇1-2-3',
    'sanitize_callback' => 'sanitize_text_field',
  ]);
  $wp_customize->add_control('access_address_control', [
    'label' => '住所',
    'section' => 'miyabi_access_section',
    'settings' => 'access_address',
    'type' => 'text',
  ]);

  // Opening Hours
  $wp_customize->add_setting('access_hours', [
    'default' => '10:00 - 19:00（年中無休）',
    'sanitize_callback' => 'sanitize_text_field',
  ]);
  $wp_customize->add_control('access_hours_control', [
    'label' => '営業時間',
    'section' => 'miyabi_access_section',
    'settings' => 'access_hours',
    'type' => 'text',
  ]);

  // Phone
  $wp_customize->add_setting('access_phone', [
    'default' => '03-1234-5678',
    'sanitize_callback' => 'sanitize_text_field',
  ]);
  $wp_customize->add_control('access_phone_control', [
    'label' => '電話番号',
    'section' => 'miyabi_access_section',
    'settings' => 'access_phone',
    'type' => 'text',
  ]);

  // Email
  $wp_customize->add_setting('access_email', [
    'default' => 'info@example.com',
    'sanitize_callback' => 'sanitize_text_field',
  ]);
  $wp_customize->add_control('access_email_control', [
    'label' => 'メールアドレス',
    'section' => 'miyabi_access_section',
    'settings' => 'access_email',
    'type' => 'text',
  ]);

  // ==============================
// Support Section
// ==============================
  $wp_customize->add_section('miyabi_support_section', [
    'title' => 'サポート設定',
    'priority' => 25,
  ]);

  // 発送について テキスト
  $wp_customize->add_setting('support_text_1', [
    'default' => "ご注文からお届けまで、丁寧かつ迅速に対応いたします。\n\n通常、ご注文確認後2〜3営業日以内に発送いたします。配送はヤマト運輸または佐川急便にてお届けいたします。発送完了後、追跡番号をメールにてご案内いたします。\n※土日祝は発送業務をお休みさせていただいております。",
    'sanitize_callback' => 'sanitize_textarea_field',
    'transport' => 'refresh',
  ]);

  $wp_customize->add_control('support_text_1_control', [
    'label' => '「発送について」本文（support-text 1）',
    'section' => 'miyabi_support_section',
    'settings' => 'support_text_1',
    'type' => 'textarea',
  ]);

  // 返品について テキスト
  $wp_customize->add_setting('support_text_2', [
    'default' => "安心してお買い物いただくために、返品ポリシーを明確にご案内します。\n\n商品に破損・不備があった場合は、商品到着後7日以内にご連絡ください。速やかに交換または返品の対応をいたします。\nなお、お客様のご都合による返品・交換は、未開封・未使用に限ります（送料はお客様負担となります）。",
    'sanitize_callback' => 'sanitize_textarea_field',
    'transport' => 'refresh',
  ]);

  $wp_customize->add_control('support_text_2_control', [
    'label' => '「返品について」本文（support-text 2）',
    'section' => 'miyabi_support_section',
    'settings' => 'support_text_2',
    'type' => 'textarea',
  ]);


}
add_action('customize_register', 'miyabi_customize_register');




// ==============================
// CSS 変数 :root に出力
// ==============================
function miyabi_output_custom_colors()
{

  $main_color = get_theme_mod('main_color', '#C59966');
  $text_color = get_theme_mod('text_color', '#424242');

  echo "
    <style>
        :root {
            --maincolor: {$main_color};
            --textcolor: {$text_color};
        }
    </style>
    ";
}
add_action('wp_head', 'miyabi_output_custom_colors');




// ==============================
// スタイルとJSの読み込み
// ==============================
function miyabi_enqueue_scripts()
{

  wp_enqueue_style('miyabi-style', get_stylesheet_uri(), [], '1.0');

  wp_enqueue_script('miyabi-slide', get_template_directory_uri() . '/js/slide.js', [], '1.0', true);
  wp_enqueue_script('miyabi-nav', get_template_directory_uri() . '/js/nav.js', [], '1.0', true);
}
add_action('wp_enqueue_scripts', 'miyabi_enqueue_scripts');

function create_custom_post_type_news()
{
  register_post_type(
    'news',
    array(
      'labels' => array(
        'name' => 'ニュース',
        'singular_name' => 'ニュース',
        'add_new' => '新規追加',
        'add_new_item' => '新しいニュースを追加',
        'edit_item' => 'ニュースを編集',
        'new_item' => '新しいニュース',
        'view_item' => 'ニュースを見る',
        'search_items' => 'ニュースを検索',
        'not_found' => 'ニュースが見つかりません',
        'not_found_in_trash' => 'ゴミ箱にニュースが見つかりません',
      ),
      'public' => true,
      'has_archive' => true,
      'rewrite' => array('slug' => 'news'),
      'supports' => array('title', 'editor', 'thumbnail', 'custom-fields'),
      'menu_position' => 5,
      'menu_icon' => 'dashicons-megaphone',
    )
  );
}
add_action('init', 'create_custom_post_type_news');

