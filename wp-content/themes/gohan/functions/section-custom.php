<?php
function my_customize( $wp_customize ) {
    $wp_customize->add_panel('section_panel', array(
        'title'    => 'セクション設定',
        'priority' => 4,
    ));
     // セクション1
     $wp_customize->add_section('section_one_section', array(
        'title'    => 'セクション1（お知らせ）',
        'panel'    => 'section_panel',
        'priority' => 1,
    ));

    // セクション1のタイトル設定
    $wp_customize->add_setting('section1_title_setting', array(
        'default'           => '台風10号による臨時営業・臨時休業',
        'sanitize_callback' => 'sanitize_text_field',
    ));

    // セクション1のタイトルコントロール
    $wp_customize->add_control('section1_title_setting_control', array(
        'label'    => 'セクション1タイトル',
        'section'  => 'section_one_section',
        'settings' => 'section1_title_setting',
        'type'     => 'text',
    ));

    // セクション1のテキスト設定
    $wp_customize->add_setting('section1_text_setting', array(
        'default'           => 'いつもご利用いただきありがとうございます。台風10号の接近に伴い8月28日（水）・29日（木）の営業は、お客様と従業員の安全を最優先し、臨時営業・臨時休業させていただきます。',
        'sanitize_callback' => 'sanitize_text_field',
    ));

    // セクション1のテキストコントロール
    $wp_customize->add_control('section1_text_setting_control', array(
        'label'    => 'セクション1テキスト',
        'section'  => 'section_one_section',
        'settings' => 'section1_text_setting',
        'type'     => 'textarea',
    ));


     // セクション2
     $wp_customize->add_section('section_two_section', array(
        'title'    => 'セクション2（料理人）',
        'panel'    => 'section_panel',
        'priority' => 2,
    ));

     // セクション2写真
    $wp_customize->add_setting('section2_image', array(
        'default'           => get_template_directory_uri() . '/img/375X375.jpg',
        'transport'         => 'refresh',
        'sanitize_callback' => 'esc_url_raw',
    ));

    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'section2_image_control', array(
        'label'    => '料理人写真',
        'section'  => 'section_two_section',
        'settings' => 'section2_image',
    )));

    // セクション2のタイトル設定
    $wp_customize->add_setting('section2_title_setting', array(
        'default'           => '技と心',
        'sanitize_callback' => 'sanitize_text_field',
    ));

    // セクション2のタイトルコントロール
    $wp_customize->add_control('section2_title_setting_control', array(
        'label'    => 'セクション2タイトル',
        'section'  => 'section_two_section',
        'settings' => 'section2_title_setting',
        'type'     => 'text',
    ));
        // セクション2の名前設定
    $wp_customize->add_setting('section2_name_setting', array(
        'default'           => 'XXXX',
        'sanitize_callback' => 'sanitize_text_field',
    ));

    // セクション2の名前コントロール
    $wp_customize->add_control('section2_name_setting_control', array(
        'label'    => '料理人（店長）のお名前',
        'section'  => 'section_two_section',
        'settings' => 'section2_name_setting',
        'type'     => 'text',
    ));

    // セクション2のテキスト設定
    $wp_customize->add_setting('section2_text_setting', array(
        'default'           => '長年の経験と卓越した技術を持ち、一貫一貫に心を込めて寿司を握ります。新鮮な食材を最大限に活かし、素材の味わいを引き出すための技術だけでなく、食べる方への感謝と真心を込めてご提供いたします。寿司作りに対する情熱とこだわりが詰まった一貫を、ぜひお楽しみください。「技と心」で創り上げる至福のひとときをお届けします。',
        'sanitize_callback' => 'sanitize_text_field',
    ));

    // セクション2のテキストコントロール
    $wp_customize->add_control('section2_text_setting_control', array(
        'label'    => 'セクション1テキスト',
        'section'  => 'section_two_section',
        'settings' => 'section2_text_setting',
        'type'     => 'textarea',
    ));


    // セクション3
    $wp_customize->add_section('section_three_section', array(
        'title'    => 'セクション3（ランチメニュー）',
        'panel'    => 'section_panel',
        'priority' => 3,
    ));

// セクション3写真1
$wp_customize->add_setting('section3_image1', array(
    'default'           => get_template_directory_uri() . '/img/412X234.jpg',
    'transport'         => 'refresh',
    'sanitize_callback' => 'esc_url_raw',
));

$wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'section3_image1_control', array(
    'label'    => 'ランチメニュー1',
    'section'  => 'section_three_section',
    'settings' => 'section3_image1',
)));

// セクション3タイトル1
$wp_customize->add_setting('section3_title1_setting', array(
    'default'           => '四季の彩り寿司セット',
    'sanitize_callback' => 'sanitize_text_field',
));

// セクション3のタイトルコントロール
$wp_customize->add_control('section3_title1_setting_control', array(
    'label'    => 'メニュー1タイトル',
    'section'  => 'section_three_section',
    'settings' => 'section3_title1_setting',
    'type'     => 'text',
));

// セクション3テキスト1
$wp_customize->add_setting('section3_text1_setting', array(
    'default'           => '新鮮な魚介を使用した寿司セットです。職人が丁寧に握った寿司は、トロやサーモン、エビなど、人気のネタが揃っています。季節の食材を取り入れた多彩な味わいをお楽しみください。',
    'sanitize_callback' => 'sanitize_textarea_field',
));

// セクション3のテキストコントロール
$wp_customize->add_control('section3_text1_setting_control', array(
    'label'    => 'メニュー1テキスト',
    'section'  => 'section_three_section',
    'settings' => 'section3_text1_setting',
    'type'     => 'textarea',
));

// セクション3写真2
$wp_customize->add_setting('section3_image2', array(
    'default'           => get_template_directory_uri() . '/img/412X234.jpg',
    'transport'         => 'refresh',
    'sanitize_callback' => 'esc_url_raw',
));

$wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'section3_image2_control', array(
    'label'    => 'ランチメニュー2',
    'section'  => 'section_three_section',
    'settings' => 'section3_image2',
)));

// セクション3タイトル2
$wp_customize->add_setting('section3_title2_setting', array(
    'default'           => '四季の彩り寿司セット',
    'sanitize_callback' => 'sanitize_text_field',
));

// セクション3のタイトルコントロール2
$wp_customize->add_control('section3_title2_setting_control', array(
    'label'    => 'メニュー2タイトル',
    'section'  => 'section_three_section',
    'settings' => 'section3_title2_setting',
    'type'     => 'text',
));

// セクション3テキスト2
$wp_customize->add_setting('section3_text2_setting', array(
    'default'           => '新鮮な魚介を使用した寿司セットです。職人が丁寧に握った寿司は、トロやサーモン、エビなど、人気のネタが揃っています。季節の食材を取り入れた多彩な味わいをお楽しみください。',
    'sanitize_callback' => 'sanitize_textarea_field',
));

// セクション3のテキストコントロール2
$wp_customize->add_control('section3_text2_setting_control', array(
    'label'    => 'メニュー2テキスト',
    'section'  => 'section_three_section',
    'settings' => 'section3_text2_setting',
    'type'     => 'textarea',
));


// セクション3写真3
$wp_customize->add_setting('section3_image3', array(
    'default'           => get_template_directory_uri() . '/img/412X234.jpg',
    'transport'         => 'refresh',
    'sanitize_callback' => 'esc_url_raw',
));

$wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'section3_image3_control', array(
    'label'    => 'ランチメニュー3（空白可能）',
    'section'  => 'section_three_section',
    'settings' => 'section3_image3',
)));

// セクション3タイトル3
$wp_customize->add_setting('section3_title3_setting', array(
    'default'           => '四季の彩り寿司セット',
    'sanitize_callback' => 'sanitize_text_field',
));

// セクション3のタイトルコントロール3
$wp_customize->add_control('section3_title3_setting_control', array(
    'label'    => 'メニュー3タイトル',
    'section'  => 'section_three_section',
    'settings' => 'section3_title3_setting',
    'type'     => 'text',
));

// セクション3テキスト3
$wp_customize->add_setting('section3_text3_setting', array(
    'default'           => '新鮮な魚介を使用した寿司セットです。職人が丁寧に握った寿司は、トロやサーモン、エビなど、人気のネタが揃っています。季節の食材を取り入れた多彩な味わいをお楽しみください。',
    'sanitize_callback' => 'sanitize_textarea_field',
));

// セクション3のテキストコントロール3
$wp_customize->add_control('section3_text3_setting_control', array(
    'label'    => 'メニュー3テキスト',
    'section'  => 'section_three_section',
    'settings' => 'section3_text3_setting',
    'type'     => 'textarea',
));


// セクション3写真4
$wp_customize->add_setting('section3_image4', array(
    'default'           => get_template_directory_uri() . '/img/412X234.jpg',
    'transport'         => 'refresh',
    'sanitize_callback' => 'esc_url_raw',
));

$wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'section3_image4_control', array(
    'label'    => 'ランチメニュー4',
    'section'  => 'section_three_section',
    'settings' => 'section3_image4',
)));

// セクション3タイトル4
$wp_customize->add_setting('section3_title4_setting', array(
    'default'           => '四季の彩り寿司セット',
    'sanitize_callback' => 'sanitize_text_field',
));

// セクション3のタイトルコントロール4
$wp_customize->add_control('section3_title4_setting_control', array(
    'label'    => 'メニュー4タイトル',
    'section'  => 'section_three_section',
    'settings' => 'section3_title4_setting',
    'type'     => 'text',
));

// セクション3テキスト4
$wp_customize->add_setting('section3_text4_setting', array(
    'default'           => '新鮮な魚介を使用した寿司セットです。職人が丁寧に握った寿司は、トロやサーモン、エビなど、人気のネタが揃っています。季節の食材を取り入れた多彩な味わいをお楽しみください。',
    'sanitize_callback' => 'sanitize_textarea_field',
));

// セクション3のテキストコントロール4
$wp_customize->add_control('section3_text4_setting_control', array(
    'label'    => 'メニュー4テキスト',
    'section'  => 'section_three_section',
    'settings' => 'section3_text4_setting',
    'type'     => 'textarea',
));


   // セクション4
   $wp_customize->add_section('section_four_section', array(
    'title'    => 'セクション4（ディナーメニュー）',
    'panel'    => 'section_panel',
    'priority' => 4,
));

// セクション4写真1
$wp_customize->add_setting('section4_image1', array(
'default'           => get_template_directory_uri() . '/img/412X234.jpg',
'transport'         => 'refresh',
'sanitize_callback' => 'esc_url_raw',
));

$wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'section4_image1_control', array(
'label'    => 'ディナーメニュー1',
'section'  => 'section_four_section',
'settings' => 'section4_image1',
)));

// セクション4タイトル1
$wp_customize->add_setting('section4_title1_setting', array(
'default'           => '四季の彩り寿司セット',
'sanitize_callback' => 'sanitize_text_field',
));

// セクション4のタイトルコントロール
$wp_customize->add_control('section4_title1_setting_control', array(
'label'    => 'メニュー1タイトル',
'section'  => 'section_four_section',
'settings' => 'section4_title1_setting',
'type'     => 'text',
));

// セクション4テキスト1
$wp_customize->add_setting('section4_text1_setting', array(
'default'           => '新鮮な魚介を使用した寿司セットです。職人が丁寧に握った寿司は、トロやサーモン、エビなど、人気のネタが揃っています。季節の食材を取り入れた多彩な味わいをお楽しみください。',
'sanitize_callback' => 'sanitize_textarea_field',
));

// セクション4のテキストコントロール
$wp_customize->add_control('section4_text1_setting_control', array(
'label'    => 'メニュー1テキスト',
'section'  => 'section_four_section',
'settings' => 'section4_text1_setting',
'type'     => 'textarea',
));

// セクション4写真2
$wp_customize->add_setting('section4_image2', array(
'default'           => get_template_directory_uri() . '/img/412X234.jpg',
'transport'         => 'refresh',
'sanitize_callback' => 'esc_url_raw',
));

$wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'section4_image2_control', array(
'label'    => 'ランチメニュー2',
'section'  => 'section_four_section',
'settings' => 'section4_image2',
)));

// セクション4タイトル2
$wp_customize->add_setting('section4_title2_setting', array(
'default'           => '四季の彩り寿司セット',
'sanitize_callback' => 'sanitize_text_field',
));

// セクション4のタイトルコントロール2
$wp_customize->add_control('section4_title2_setting_control', array(
'label'    => 'メニュー2タイトル',
'section'  => 'section_four_section',
'settings' => 'section4_title2_setting',
'type'     => 'text',
));

// セクション4テキスト2
$wp_customize->add_setting('section4_text2_setting', array(
'default'           => '新鮮な魚介を使用した寿司セットです。職人が丁寧に握った寿司は、トロやサーモン、エビなど、人気のネタが揃っています。季節の食材を取り入れた多彩な味わいをお楽しみください。',
'sanitize_callback' => 'sanitize_textarea_field',
));

// セクション4のテキストコントロール2
$wp_customize->add_control('section4_text2_setting_control', array(
'label'    => 'メニュー2テキスト',
'section'  => 'section_four_section',
'settings' => 'section4_text2_setting',
'type'     => 'textarea',
));

  // セクション5
  $wp_customize->add_section('section_five_section', array(
    'title'    => 'セクション5（インスタグラム）',
    'panel'    => 'section_panel',
    'priority' => 5,
));



// セクション5リンク1
$wp_customize->add_setting('section5_link1_setting', array(
'default'           => 'https://www.instagram.com/p/C-TyuMQufHf/',
'sanitize_callback' => 'sanitize_text_field',
));


$wp_customize->add_control('section5_link1_setting_control', array(
'label'    => 'インスタグラムの詳細ページリンク1',
'section'  => 'section_five_section',
'settings' => 'section5_link1_setting',
'type'     => 'text',
));

// セクション5リンク2
$wp_customize->add_setting('section5_link2_setting', array(
    'default'           => 'https://www.instagram.com/p/C-TyuMQufHf/',
    'sanitize_callback' => 'sanitize_text_field',
    ));


    $wp_customize->add_control('section5_link2_setting_control', array(
    'label'    => 'インスタグラムの詳細ページリンク2',
    'section'  => 'section_five_section',
    'settings' => 'section5_link2_setting',
    'type'     => 'text',
    ));

// セクション5リンク3
$wp_customize->add_setting('section5_link3_setting', array(
    'default'           => 'https://www.instagram.com/p/C-TyuMQufHf/',
    'sanitize_callback' => 'sanitize_text_field',
    ));


    $wp_customize->add_control('section5_link3_setting_control', array(
    'label'    => 'インスタグラムの詳細ページリンク3',
    'section'  => 'section_five_section',
    'settings' => 'section5_link3_setting',
    'type'     => 'text',
    ));

  // セクション6
  $wp_customize->add_section('section_six_section', array(
    'title'    => 'セクション6（アクセス）',
    'panel'    => 'section_panel',
    'priority' => 6,
));



// セクション6店名
$wp_customize->add_setting('section6_shop_setting', array(
'default'           => 'XXXXXXXXXXXXXXXXXXXXXXXXXXXXXXX',
'sanitize_callback' => 'sanitize_text_field',
));


$wp_customize->add_control('section6_shop_setting_control', array(
'label'    => '店名',
'section'  => 'section_six_section',
'settings' => 'section6_shop_setting',
'type'     => 'text',
));

// セクション6住所
$wp_customize->add_setting('section6_add_setting', array(
    'default'           => 'XXXXXXXXXXXXXXXXXXXXXXXXXXXXXXX',
    'sanitize_callback' => 'sanitize_text_field',
    ));

$wp_customize->add_control('section6_add_setting_control', array(
    'label'    => '住所',
    'section'  => 'section_six_section',
    'settings' => 'section6_add_setting',
    'type'     => 'text',
    ));

// セクション6営業時間
$wp_customize->add_setting('section6_time_setting', array(
    'default'           => 'XXXXXXXXXXXXXXXXXXXXXXXXXXXXXXX',
    'sanitize_callback' => 'sanitize_text_field',
    ));

$wp_customize->add_control('section6_time_setting_control', array(
    'label'    => '営業時間',
    'section'  => 'section_six_section',
    'settings' => 'section6_time_setting',
    'type'     => 'text',
    ));

// セクション6定休日
$wp_customize->add_setting('section6_hol_setting', array(
    'default'           => 'XXXXXXXXXXXXXXXXXXXXXXXXXXXXXXX',
    'sanitize_callback' => 'sanitize_text_field',
    ));

$wp_customize->add_control('section6_hol_setting_control', array(
    'label'    => '定休日',
    'section'  => 'section_six_section',
    'settings' => 'section6_hol_setting',
    'type'     => 'text',
    ));

// セクション6駐車場
$wp_customize->add_setting('section6_park_setting', array(
    'default'           => 'XXXXXXXXXXXXXXXXXXXXXXXXXXXXXXX',
    'sanitize_callback' => 'sanitize_text_field',
    ));

$wp_customize->add_control('section6_park_setting_control', array(
    'label'    => '駐車場',
    'section'  => 'section_six_section',
    'settings' => 'section6_park_setting',
    'type'     => 'text',
    ));

// セクション6クレジットカード
$wp_customize->add_setting('section6_card_setting', array(
    'default'           => 'XXXXXXXXXXXXXXXXXXXXXXXXXXXXXXX',
    'sanitize_callback' => 'sanitize_text_field',
    ));

$wp_customize->add_control('section6_card_setting_control', array(
    'label'    => 'クレジットカード',
    'section'  => 'section_six_section',
    'settings' => 'section6_card_setting',
    'type'     => 'text',
    ));

    $wp_customize->add_setting('section6_image', array(
        'default'           => get_template_directory_uri() . '/img/464X390.jpg',
        'transport'         => 'refresh',
        'sanitize_callback' => 'esc_url_raw',
        ));

        $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'section6_image_control', array(
        'label'    => '店舗写真',
        'section'  => 'section_six_section',
        'settings' => 'section6_image',
        )));

         // Googleマップ
 $wp_customize->add_setting('googlemap', array(
            'default'           => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3151.8354345093746!2d144.963057915317!3d-37.81410797975195!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x6ad642af0f11fd81%3A0x5045675218ce6e0!2sMelbourne%20VIC%2C%20Australia!5e0!3m2!1sen!2sau!4v1613975040537!5m2!1sen!2sau',
            'sanitize_callback' => 'esc_url_raw',
            'transport'         => 'refresh',

        ));


 $wp_customize->add_control('googlemap_control', array(
            'label'    => 'googlemapのリンク（スポット共有ー地図を埋め込むーsrc=""の中の内容）',
            'section'  => 'section_six_section',
            'settings' => 'googlemap',
            'type'     => 'url',
        ));

}



add_action('customize_register', 'my_customize');
