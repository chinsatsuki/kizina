<?php
/**
 * Theme Functions
 * Text Domain: compo
 */

if (!defined('COMPO_VERSION')) {
  $theme = wp_get_theme();
  define('COMPO_VERSION', $theme->get('Version'));
}

/* -------------------------------------------------------------
 * 基礎
 * ----------------------------------------------------------- */
add_action('after_setup_theme', function () {
  add_theme_support('title-tag');

  //Logo
  add_theme_support('custom-logo', [
    'height' => 80,
    'width' => 200,
    'flex-height' => true,
    'flex-width' => true,
  ]);


  add_theme_support('post-thumbnails');
  add_theme_support('html5', ['search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script']);


  register_nav_menus([
    'primary' => __('グローバルナビ', 'compo'),
  ]);
});

/* -------------------------------------------------------------
 * リソース
 * ----------------------------------------------------------- */
add_action('wp_enqueue_scripts', function () {

  $uri = get_template_directory_uri();
  $ver = COMPO_VERSION;


  wp_enqueue_style('bootstrap', $uri . '/bootstrap-4.1.1/dist/css/bootstrap.css', [], $ver);
  wp_enqueue_style('feather-icons', $uri . '/fonts/feather/style.css', [], $ver);
  wp_enqueue_style('aos', $uri . '/css/aos.css', [], $ver);
  wp_enqueue_style('general', $uri . '/css/general.css', [], filemtime(get_template_directory() . '/css/general.css'));
  wp_enqueue_style('style01', $uri . '/css/style01.css', ['general'], filemtime(get_template_directory() . '/css/style01.css'));

  //（:root --k-color）
  $main_color = get_theme_mod('main_color', '#3C53BF');
  $inline_css = ":root{--k-color: " . esc_html($main_color) . ";}";
  wp_add_inline_style('style01', $inline_css);

  //jQuery
  wp_enqueue_script('jquery');
  wp_enqueue_script('bootstrap', $uri . '/bootstrap-4.1.1/dist/js/bootstrap.bundle.js', ['jquery'], $ver, true);
  wp_enqueue_script('aos', $uri . '/js/aos.js', [], $ver, true);
  wp_enqueue_script('app', $uri . '/js/app.js', ['jquery', 'aos'], filemtime(get_template_directory() . '/js/app.js'), true);
});

/* -------------------------------------------------------------
 * カスタマイズ：カラー
 * ----------------------------------------------------------- */
add_action('customize_register', function ($wp_customize) {
  $wp_customize->add_setting('main_color', [
    'default' => '#3C53BF',
    'sanitize_callback' => 'sanitize_hex_color',
    'transport' => 'refresh',
  ]);

  $wp_customize->add_control(new WP_Customize_Color_Control(
    $wp_customize,
    'main_color_control',
    [
      'label' => __('メインカラー', 'compo'),
      'section' => 'colors',
      'settings' => 'main_color',
    ]
  ));
});

/* -------------------------------------------------------------
 * カスタマイズ：Hero
 * ----------------------------------------------------------- */
add_action('customize_register', function ($wp_customize) {

  $wp_customize->add_section('hero_section', [
    'title' => __('Hero セクション', 'compo'),
    'priority' => 30,
    'description' => __('トップのキャッチコピーや画像を設定します。', 'compo'),
  ]);


  $wp_customize->add_setting('hero_badge', [
    'default' => 'ある領域の専門企業',
    'sanitize_callback' => 'sanitize_text_field',
    'transport' => 'refresh',
  ]);
  $wp_customize->add_control('hero_badge', [
    'label' => __('バッジ（小見出し）', 'compo'),
    'section' => 'hero_section',
    'type' => 'text',
  ]);

  // タイトル1
  $wp_customize->add_setting('hero_title', [
    'default' => 'キャッチコピー',
    'sanitize_callback' => 'sanitize_text_field',
    'transport' => 'refresh',
  ]);
  $wp_customize->add_control('hero_title', [
    'label' => __('タイトル（1行目）', 'compo'),
    'section' => 'hero_section',
    'type' => 'text',
  ]);

  //ポイント
  $wp_customize->add_setting('hero_brand', [
    'default' => 'ポイント',
    'sanitize_callback' => 'sanitize_text_field',
    'transport' => 'refresh',
  ]);
  $wp_customize->add_control('hero_brand', [
    'label' => __('タイトルの強調語', 'compo'),
    'section' => 'hero_section',
    'type' => 'text',
  ]);

  // テキスト
  $wp_customize->add_setting('hero_desc', [
    'default' => '私たちは、お客様一人ひとりの課題に寄り添い、豊富な経験と専門知識を活かして最適な解決策をご提案します。信頼できるパートナーとして、企業の成長と未来をともに築いていきます。',
    'sanitize_callback' => 'sanitize_textarea_field',
    'transport' => 'refresh',
  ]);
  $wp_customize->add_control('hero_desc', [
    'label' => __('説明文', 'compo'),
    'section' => 'hero_section',
    'type' => 'textarea',
  ]);

  // Hero 画像
  $wp_customize->add_setting('hero_image', [
    'default' => '',
    'sanitize_callback' => 'esc_url_raw',
    'transport' => 'refresh',
  ]);
  $wp_customize->add_control(new WP_Customize_Image_Control(
    $wp_customize,
    'hero_image',
    [
      'label' => __('Hero 画像', 'compo'),
      'section' => 'hero_section',
      'settings' => 'hero_image',
    ]
  ));

  // Hero 图 ALT
  $wp_customize->add_setting('hero_image_alt', [
    'default' => 'service',
    'sanitize_callback' => 'sanitize_text_field',
    'transport' => 'refresh',
  ]);
  $wp_customize->add_control('hero_image_alt', [
    'label' => __('Hero 画像のALT', 'compo'),
    'section' => 'hero_section',
    'type' => 'text',
  ]);
});

/* -------------------------------------------------------------
 * Logo
 * ----------------------------------------------------------- */
add_filter('get_custom_logo', function ($html) {

  $html = str_replace('class="custom-logo"', 'class="custom-logo logo"', $html);

  $html = str_replace('class="custom-logo-link"', 'class="custom-logo-link logo-link"', $html);
  return $html;
});


add_action('customize_register', function ($wp_customize) {
  // 例：隐藏站点名与站点图标
  // $wp_customize->remove_control('blogname');
  // $wp_customize->remove_control('site_icon');
}, 20);


if (!function_exists('wp_body_open')) {
  function wp_body_open()
  {
    do_action('wp_body_open');
  }
}

/* -------------------------------------------------------------
 * 企業コンセプト
 * ----------------------------------------------------------- */
add_action('customize_register', function ($wp_customize) {

  $wp_customize->add_section('concept_section', [
    'title' => __('企業コンセプト', 'compo'),
    'priority' => 35,
    'description' => __('「企業コンセプト」セクションの見出し(H3)と本文を設定します。', 'compo'),
  ]);

  // H3 見出し
  $wp_customize->add_setting('concept_h3', [
    'default' => '「より便利に、より快適に」そんな想いを形にします。',
    'sanitize_callback' => 'sanitize_text_field',
    'transport' => 'refresh',
  ]);
  $wp_customize->add_control('concept_h3', [
    'label' => __('企業コンセプト概要', 'compo'),
    'section' => 'concept_section',
    'type' => 'text',
  ]);

  // 本文（p）— 改行を <br> にしたいので textarea + 後で nl2br 出力
  $wp_customize->add_setting('concept_p', [
    'default' => "私たちは、時代のニーズに応えるサービスを提供し、お客様にとって本当に価値のあるソリューションを追求しています。\n豊富な経験と確かな技術力を活かし、日々の業務効率化から新しい価値の創造まで幅広くサポートすることを目指しています。\nお客様との信頼関係を大切にしながら、持続可能な未来を築くために挑戦を続けています。\n一つひとつのご要望に丁寧に向き合い、安心して任せていただけるパートナーでありたいと考えています。",
    'sanitize_callback' => 'sanitize_textarea_field',
    'transport' => 'refresh',
  ]);
  $wp_customize->add_control('concept_p', [
    'label' => __('本文', 'compo'),
    'section' => 'concept_section',
    'type' => 'textarea',
  ]);
});

/* -------------------------------------------------------------
 * 事業案内
 * ----------------------------------------------------------- */
add_action('customize_register', function ($wp_customize) {


  $wp_customize->add_section('service_section', [
    'title' => __('事業案内', 'compo'),
    'priority' => 36,
    'description' => __('カードの見出し・概要・本文・画像を設定します。', 'compo'),
  ]);

  // セクションのサブ見出し（H3）
  $wp_customize->add_setting('service_h3', [
    'default' => 'お客様のニーズに合わせた幅広いサービスを提供し、 トータルサポートします。',
    'sanitize_callback' => 'sanitize_text_field',
    'transport' => 'refresh',
  ]);
  $wp_customize->add_control('service_h3', [
    'label' => __('事業概要', 'compo'),
    'section' => 'service_section',
    'type' => 'text',
  ]);


  $cards = 2;

  for ($i = 1; $i <= $cards; $i++) {

    // h4 タイトル
    $wp_customize->add_setting("service_{$i}_h4", [
      'default' => "事業{$i}",
      'sanitize_callback' => 'sanitize_text_field',
      'transport' => 'refresh',
    ]);
    $wp_customize->add_control("service_{$i}_h4", [
      'label' => sprintf(__('事業%d：見出し', 'compo'), $i),
      'section' => 'service_section',
      'type' => 'text',
    ]);

    // 太字概要（<b>）
    $wp_customize->add_setting("service_{$i}_b", [
      'default' => "事業{$i}概要",
      'sanitize_callback' => 'sanitize_text_field',
      'transport' => 'refresh',
    ]);
    $wp_customize->add_control("service_{$i}_b", [
      'label' => sprintf(__('事業%d：概要', 'compo'), $i),
      'section' => 'service_section',
      'type' => 'text',
    ]);

    // 本文（p）
    $wp_customize->add_setting("service_{$i}_p", [
      'default' => "事業{$i}詳細。例文例文例文…",
      'sanitize_callback' => 'sanitize_textarea_field',
      'transport' => 'refresh',
    ]);
    $wp_customize->add_control("service_{$i}_p", [
      'label' => sprintf(__('事業%d：本文', 'compo'), $i),
      'section' => 'service_section',
      'type' => 'textarea',
    ]);

    // 画像 URL
    $wp_customize->add_setting("service_{$i}_img", [
      'default' => '',
      'sanitize_callback' => 'esc_url_raw',
      'transport' => 'refresh',
    ]);
    $wp_customize->add_control(new WP_Customize_Image_Control(
      $wp_customize,
      "service_{$i}_img",
      [
        'label' => sprintf(__('事業%d：画像', 'compo'), $i),
        'section' => 'service_section',
        'settings' => "service_{$i}_img",
      ]
    ));

    // 画像 ALT
    $wp_customize->add_setting("service_{$i}_img_alt", [
      'default' => 'service',
      'sanitize_callback' => 'sanitize_text_field',
      'transport' => 'refresh',
    ]);
    $wp_customize->add_control("service_{$i}_img_alt", [
      'label' => sprintf(__('事業%d：画像代替文', 'compo'), $i),
      'section' => 'service_section',
      'type' => 'text',
    ]);
  }
});

/* -------------------------------------------------------------
 * 販売商品
 * ----------------------------------------------------------- */
add_action('customize_register', function ($wp_customize) {

  $wp_customize->add_section('products_section', [
    'title' => __('販売商品', 'compo'),
    'priority' => 37,
    'description' => __('商品カードの件数と内容）を（見出し・本文・画像設定します。', 'compo'),
  ]);


  $wp_customize->add_setting('products_count', [
    'default' => 3,
    'sanitize_callback' => function ($v) {
      $v = intval($v);
      return ($v === 2 || $v === 3) ? $v : 3;
    },
    'transport' => 'refresh',
  ]);
  $wp_customize->add_control('products_count', [
    'label' => __('商品数量', 'compo'),
    'section' => 'products_section',
    'type' => 'select',
    'choices' => [2 => '2', 3 => '3'],
  ]);

  for ($i = 1; $i <= 3; $i++) {

    $wp_customize->add_setting("product_{$i}_h3", [
      'default' => "商品{$i}",
      'sanitize_callback' => 'sanitize_text_field',
      'transport' => 'refresh',
    ]);
    $wp_customize->add_control("product_{$i}_h3", [
      'label' => sprintf(__('商品%d：見出し', 'compo'), $i),
      'section' => 'products_section',
      'type' => 'text',
    ]);

    // p
    $wp_customize->add_setting("product_{$i}_p", [
      'default' => "商品{$i}詳細。例文例文例文…",
      'sanitize_callback' => 'sanitize_textarea_field',
      'transport' => 'refresh',
    ]);
    $wp_customize->add_control("product_{$i}_p", [
      'label' => sprintf(__('商品%d：本文', 'compo'), $i),
      'section' => 'products_section',
      'type' => 'textarea',
    ]);

    // 画像
    $wp_customize->add_setting("product_{$i}_img", [
      'default' => '',
      'sanitize_callback' => 'esc_url_raw',
      'transport' => 'refresh',
    ]);
    $wp_customize->add_control(new WP_Customize_Image_Control(
      $wp_customize,
      "product_{$i}_img",
      [
        'label' => sprintf(__('商品%d：画像', 'compo'), $i),
        'section' => 'products_section',
        'settings' => "product_{$i}_img",
      ]
    ));

    // 画像 ALT
    $wp_customize->add_setting("product_{$i}_img_alt", [
      'default' => 'product',
      'sanitize_callback' => 'sanitize_text_field',
      'transport' => 'refresh',
    ]);
    $wp_customize->add_control("product_{$i}_img_alt", [
      'label' => sprintf(__('商品%d：画像代替文（任意）', 'compo'), $i),
      'section' => 'products_section',
      'type' => 'text',
    ]);
  }
});

/* -------------------------------------------------------------
 * 選ばれる理由
 * ----------------------------------------------------------- */
add_action('customize_register', function ($wp_customize) {

  $wp_customize->add_section('reasons_section', [
    'title' => __('選ばれる理由', 'compo'),
    'priority' => 38,
    'description' => __('3つの理由カードの見出し', 'compo'),
  ]);


  for ($i = 1; $i <= 3; $i++) {

    $wp_customize->add_setting("reason_{$i}_h4", [
      'default' => "特徴{$i}",
      'sanitize_callback' => 'sanitize_text_field',
      'transport' => 'refresh',
    ]);
    $wp_customize->add_control("reason_{$i}_h4", [
      'label' => sprintf(__('特徴%d：見出し', 'compo'), $i),
      'section' => 'reasons_section',
      'type' => 'text',
    ]);

    // p
    $wp_customize->add_setting("reason_{$i}_p", [
      'default' => 'アピール文',
      'sanitize_callback' => 'sanitize_textarea_field',
      'transport' => 'refresh',
    ]);
    $wp_customize->add_control("reason_{$i}_p", [
      'label' => sprintf(__('特徴%d：本文', 'compo'), $i),
      'section' => 'reasons_section',
      'type' => 'textarea',
    ]);
  }
});

/* -------------------------------------------------------------
 * 会社概要
 * ----------------------------------------------------------- */
add_action('customize_register', function ($wp_customize) {

  $wp_customize->add_section('company_section', [
    'title' => __('会社概要', 'compo'),
    'priority' => 39,
    'description' => __('会社情報（dd）と地図リンクを設定します。', 'compo'),
  ]);

  // 会社名
  $wp_customize->add_setting('company_name', [
    'default' => 'XXXX株式会社',
    'sanitize_callback' => 'sanitize_text_field',
    'transport' => 'refresh',
  ]);
  $wp_customize->add_control('company_name', [
    'label' => __('会社名', 'compo'),
    'section' => 'company_section',
    'type' => 'text',
  ]);

  // 事業内容
  $wp_customize->add_setting('company_business', [
    'default' => "事業1\n事業2",
    'sanitize_callback' => 'sanitize_textarea_field',
    'transport' => 'refresh',
  ]);
  $wp_customize->add_control('company_business', [
    'label' => __('事業内容（改行可）', 'compo'),
    'section' => 'company_section',
    'type' => 'textarea',
  ]);

  // 設立
  $wp_customize->add_setting('company_established', [
    'default' => '2024年10月',
    'sanitize_callback' => 'sanitize_text_field',
    'transport' => 'refresh',
  ]);
  $wp_customize->add_control('company_established', [
    'label' => __('設立', 'compo'),
    'section' => 'company_section',
    'type' => 'text',
  ]);

  // 代表者
  $wp_customize->add_setting('company_ceo', [
    'default' => 'もの　太郎',
    'sanitize_callback' => 'sanitize_text_field',
    'transport' => 'refresh',
  ]);
  $wp_customize->add_control('company_ceo', [
    'label' => __('代表者', 'compo'),
    'section' => 'company_section',
    'type' => 'text',
  ]);

  // 所在地
  $wp_customize->add_setting('company_address', [
    'default' => "XXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXX",
    'sanitize_callback' => 'sanitize_textarea_field',
    'transport' => 'refresh',
  ]);
  $wp_customize->add_control('company_address', [
    'label' => __('所在地', 'compo'),
    'section' => 'company_section',
    'type' => 'textarea',
  ]);

  // 受信メールアドレス
  $wp_customize->add_setting('company_email', [
    'default' => 'info@xxx.jp',
    'sanitize_callback' => function ($v) {
      $v = sanitize_email($v);
      return is_email($v) ? $v : '';
    },
    'transport' => 'refresh',
  ]);
  $wp_customize->add_control('company_email', [
    'label' => __('メールアドレス', 'compo'),
    'description' => __('問い合わせの受信先メール。', 'compo'),
    'section' => 'company_section',
    'type' => 'email',
  ]);


  // Google Map
  $wp_customize->add_setting('company_map_src', [
    'default' => 'https://www.google.com/maps/embed?...',
    'sanitize_callback' => 'esc_url_raw',
    'transport' => 'refresh',
  ]);
  $wp_customize->add_control('company_map_src', [
    'label' => __('Googleマップ', 'compo'),
    'description' => __('Googleマップで「地図を共有」→「地図を埋め込む」→URLを貼り付け', 'compo'),
    'section' => 'company_section',
    'type' => 'url',
  ]);
});

// mail
add_action('wp_mail_failed', function ($e) {
  error_log('[contact_send][wp_mail_failed] ' . print_r($e->get_error_messages(), true));
});

add_action('admin_post_nopriv_contact_send', 'theme_handle_contact_send');
add_action('admin_post_contact_send', 'theme_handle_contact_send');

function theme_handle_contact_send()
{
  if (!isset($_POST['contact_nonce']) || !wp_verify_nonce($_POST['contact_nonce'], 'contact_send')) {
    wp_safe_redirect(add_query_arg('sent', '0', home_url('/')));
    exit;
  }

  $name = isset($_POST['name']) ? sanitize_text_field($_POST['name']) : '';
  $company = isset($_POST['company']) ? sanitize_text_field($_POST['company']) : '';
  $email = isset($_POST['mail']) ? sanitize_email($_POST['mail']) : '';
  $msg = isset($_POST['msg']) ? sanitize_textarea_field($_POST['msg']) : '';
  if ($name === '' || !is_email($email) || $msg === '') {
    $redirect = isset($_POST['redirect_to']) ? esc_url_raw($_POST['redirect_to']) : home_url('/#sec04');
    wp_safe_redirect(add_query_arg('sent', '0', $redirect));
    exit;
  }

  $site_name = get_bloginfo('name');
  $company_name = get_theme_mod('company_name', $site_name);
  $to = get_theme_mod('company_email', get_option('admin_email'));
  if (!is_email($to)) {
    $redirect = isset($_POST['redirect_to']) ? esc_url_raw($_POST['redirect_to']) : home_url('/#sec04');
    wp_safe_redirect(add_query_arg('sent', '0', $redirect));
    exit;
  }

  $home = home_url('/');
  $subject = "【{$company_name}】ホームページお問い合わせ";
  $body = "ホームページから問い合わせがありました。\n----------\n"
    . "お名前：{$name}\n会社名：{$company}\nメールアドレス：{$email}\n"
    . "お問合せ内容：\n{$msg}\n----------\n{$company_name}\n{$home}";

  $domain = preg_replace('/^www\./', '', $_SERVER['SERVER_NAME']);
  $headers = [
    'From: ' . $company_name . ' <no-reply@' . $domain . '>',
    'Reply-To: ' . $email,
    'Content-Type: text/plain; charset=UTF-8',
  ];
  add_action('phpmailer_init', function ($phpmailer) use ($domain) {
    if (empty($phpmailer->Sender))
      $phpmailer->Sender = 'no-reply@' . $domain;
  });

  $ok = wp_mail($to, $subject, $body, $headers);

  $redirect = isset($_POST['redirect_to']) ? esc_url_raw($_POST['redirect_to']) : home_url('/#sec04');
  wp_safe_redirect(add_query_arg('sent', $ok ? '1' : '0', $redirect));
  exit;
}
