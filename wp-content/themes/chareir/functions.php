<?php
/**
 * Theme Functions
*/
add_action( 'after_setup_theme', function() {
    add_theme_support( 'post-thumbnails', array( 'post', 'news' ) );
} );
/* ===================================================
   breadcrumb
   =================================================== */
function the_breadcrumb() {
    echo '<nav class="breadcrumb">';


    echo '<a href="' . home_url() . '">HOME</a>';


    if ( is_post_type_archive('news') && ! get_query_var('category_name') && ! get_query_var('year') ) {
        echo ' &gt; <span>NEWS | お知らせ</span>';


    } elseif ( is_category() && strpos( $_SERVER['REQUEST_URI'], '/news/' ) === 0 ) {
        echo ' &gt; <a href="' . get_post_type_archive_link('news') . '">NEWS</a>';

        $slug = get_query_var('category_name');
        if ( $slug ) {
            $term = get_term_by( 'slug', $slug, 'category' );
            if ( $term ) {
                echo ' &gt; <span>' . esc_html( $term->name ) . '</span>';
            }
        }


    } elseif ( is_year() && strpos( $_SERVER['REQUEST_URI'], '/news/' ) === 0 ) {
        echo ' &gt; <a href="' . get_post_type_archive_link('news') . '">NEWS</a>';
        $y = intval( get_query_var('year') );
        echo ' &gt; <span>' . $y . '年</span>';


    } elseif ( is_singular('news') ) {
        echo ' &gt; <a href="' . get_post_type_archive_link('news') . '">NEWS</a>';


        $cats = get_the_terms( get_the_ID(), 'category' );
        if ( $cats && ! is_wp_error( $cats ) ) {
            echo ' &gt; <a href="'
               . esc_url( get_post_type_archive_link('news') . '?category_name=' . $cats[0]->slug )
               . '">' . esc_html( $cats[0]->name ) . '</a>';
        }

        echo ' &gt; <span>' . get_the_title() . '</span>';


    } elseif ( is_category() || is_single() ) {
        echo ' &gt; ';
        if ( is_category() ) {
            single_cat_title();
        } else {
            the_category(' &gt; ');
            echo ' &gt; ' . get_the_title();
        }

    // 普通页面
    } elseif ( is_page() ) {
        echo ' &gt; ' . get_the_title();

    // 搜索结果
    } elseif ( is_search() ) {
        echo ' &gt; 検索結果：' . get_search_query();
    }

    echo '</nav>';
}


/* ===================================================
   テーマサポート＆メニュー登録
   =================================================== */
if ( ! function_exists( 'mytheme_setup' ) ) {
    function mytheme_setup() {
        // <title> タグを自動生成
        add_theme_support( 'title-tag' );

        // メインナビゲーションメニューを登録
        register_nav_menus( array(
            'primary' => __( 'Primary Menu', 'mytheme' ),
        ) );
    }
    add_action( 'after_setup_theme', 'mytheme_setup' );
}


/* ===================================================
   スタイルシートとフォントの読み込み
   =================================================== */
if ( ! function_exists( 'mytheme_enqueue_styles' ) ) {
    function mytheme_enqueue_styles() {
        $uri     = get_stylesheet_directory_uri();
        $version = wp_get_theme()->get( 'Version' );

        // 1. フォント用スタイルを登録＆読み込み
        wp_register_style(
            'mytheme-fonts',
            $uri . '/assets/css/font.css',
            array(),
            null
        );
        wp_enqueue_style( 'mytheme-fonts' );

        // 2. メイン style.css
        wp_enqueue_style(
            'mytheme-style',
            get_stylesheet_uri(),
            array( 'mytheme-fonts' ),
            $version
        );

        // 3. index.css
        wp_enqueue_style(
            'mytheme-index',
            $uri . '/assets/css/index.css',
            array( 'mytheme-style' ),
            $version
        );

        // 4. about.css
        wp_enqueue_style(
            'mytheme-about',
            $uri . '/assets/css/about.css',
            array( 'mytheme-style' ),
            $version
        );

        // 5. sevrice.css
        wp_enqueue_style(
            'mytheme-service',
            $uri . '/assets/css/service.css',
            array( 'mytheme-style' ),
            $version
        );

        // 6. guide.css
        wp_enqueue_style(
            'mytheme-guide',
            $uri . '/assets/css/guide.css',
            array( 'mytheme-style' ),
            $version
        );

        // 7. salon.css
        wp_enqueue_style(
            'mytheme-salon',
            $uri . '/assets/css/salon.css',
            array( 'mytheme-style' ),
            $version
        );
        // 8. recruit.css
        wp_enqueue_style(
            'mytheme-recruit',
            $uri . '/assets/css/recruit.css',
            array( 'mytheme-style' ),
            $version
        );

        // 9. news.css
        wp_enqueue_style(
            'mytheme-news',
            $uri . '/assets/css/news.css',
            array( 'mytheme-style' ),
            $version
        );

        // 10. contact.css
        wp_enqueue_style(
            'mytheme-contact',
            $uri . '/assets/css/contact.css',
            array( 'mytheme-style' ),
            $version
        );



    }
    add_action( 'wp_enqueue_scripts', 'mytheme_enqueue_styles' );
}

/* ===================================================
   ブロックエディター用フォント読み込み
   =================================================== */
if ( ! function_exists( 'mytheme_enqueue_block_editor_assets' ) ) {
    function mytheme_enqueue_block_editor_assets() {
        wp_enqueue_style(
            'mytheme-fonts-editor',
            get_stylesheet_directory_uri() . '/assets/css/font.css',
            array(),
            null
        );
    }
    add_action( 'enqueue_block_editor_assets', 'mytheme_enqueue_block_editor_assets' );
}

/* ===================================================
   フォントプリロード設定
   =================================================== */
add_filter(
    'style_loader_tag',
    function ( $html, $handle ) {
        if ( 'mytheme-fonts' !== $handle ) {
            return $html;
        }
        return str_replace(
            "rel='stylesheet'",
            "rel='preload' as='style' onload=\"this.onload=null;this.rel='stylesheet'\"",
            $html
        );
    },
    10,
    2
);

/* ===================================================
   AOS
   =================================================== */
function theme_enqueue_aos() {
    wp_enqueue_style(
        'aos-css',
        'https://unpkg.com/aos@2.3.1/dist/aos.css',
        array(),
        '2.3.1'
    );

    wp_enqueue_script(
        'aos-js',
        'https://unpkg.com/aos@2.3.1/dist/aos.js',
        array(),
        '2.3.1',
        true
    );

    wp_add_inline_script(
        'aos-js',
        'document.addEventListener("DOMContentLoaded", function(){ AOS.init({ once: true }); });'
    );
}
add_action( 'wp_enqueue_scripts', 'theme_enqueue_aos' );

/* ===================================================
   NEWS CPT
   =================================================== */
add_action( 'init', 'register_news_cpt' );
function register_news_cpt() {
    $labels = [
        'name'               => 'NEWS',
        'singular_name'      => 'News',
        'add_new'            => '新規追加',
        'add_new_item'       => '新しいお知らせを追加',
        'edit_item'          => 'お知らせを編集',
        'new_item'           => '新しいお知らせ',
        'view_item'          => 'お知らせを表示',
        'search_items'       => 'お知らせを検索',
        'not_found'          => 'お知らせはありません',
        'menu_name'          => 'NEWS',
    ];

    $args = [
        'labels'             => $labels,
        'public'             => true,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'menu_position'      => 6,
        'menu_icon'          => 'dashicons-format-status',
        'has_archive'        => true,
        'rewrite'            => [ 'slug' => 'news-page' ],
        'supports'           => [ 'title', 'editor', 'thumbnail', 'excerpt', 'revisions' ],
        'taxonomies'         => [ 'category' ],
        'show_in_rest'       => true,
    ];

    register_post_type( 'news', $args );

    add_theme_support( 'post-thumbnails', [ 'news' ] );
}

add_action( 'pre_get_posts', function( \WP_Query $q ) {
    if ( is_admin() || ! $q->is_main_query() ) {
        return;
    }


    if ( $q->is_post_type_archive('news')
      || $q->is_category()
      || $q->is_year()
    ) {

        $q->set( 'post_type', 'news' );


        if ( $q->get( 'category_name' ) ) {

        }


        if ( $q->get( 'year' ) ) {

        }
    }
});


add_action( 'pre_get_posts', function( \WP_Query $q ) {
    if ( is_admin() || ! $q->is_main_query() ) {
        return;
    }

    if ( $q->is_post_type_archive('news')
      || $q->is_category() && strpos($_SERVER['REQUEST_URI'], '/news-page/')===0
      || $q->is_year()     && strpos($_SERVER['REQUEST_URI'], '/news-page/')===0
    ) {
        $q->set( 'post_type', 'news' );


        $q->set( 'posts_per_page', -1 );

    }
});

// Contact Form 7 の自動 <p>、<br> 挿入を無効化
add_filter( 'wpcf7_autop_or_not', '__return_false' );

function theme_enqueue_mobile_menu_script() {
  wp_enqueue_script(
    'mobile-menu',
    get_template_directory_uri() . '/assets/js/mobile-menu.js',
    [],
    wp_get_theme()->get('Version'),
    true
  );
}
add_action('wp_enqueue_scripts', 'theme_enqueue_mobile_menu_script');

// フォント延長
add_action('wp_head', 'mytheme_preload_fonts');
function mytheme_preload_fonts() {
    $base = get_template_directory_uri() . '/assets/fonts/';
    ?>
    <!-- Noto Serif JP -->
    <link rel="preload" href="<?php echo $base; ?>NotoSerifJP-Regular.woff2" as="font" type="font/woff2" crossorigin="anonymous">
    <link rel="preload" href="<?php echo $base; ?>NotoSerifJP-Medium.woff2" as="font" type="font/woff2" crossorigin="anonymous">
    <link rel="preload" href="<?php echo $base; ?>NotoSerifJP-SemiBold.woff2" as="font" type="font/woff2" crossorigin="anonymous">
    <link rel="preload" href="<?php echo $base; ?>NotoSerifJP-Bold.woff2" as="font" type="font/woff2" crossorigin="anonymous">
    <link rel="preload" href="<?php echo $base; ?>NotoSerifJP-Light.woff2" as="font" type="font/woff2" crossorigin="anonymous">

    <!-- Playfair Display -->
    <link rel="preload" href="<?php echo $base; ?>PlayfairDisplay-Regular.woff2" as="font" type="font/woff2" crossorigin="anonymous">
    <link rel="preload" href="<?php echo $base; ?>PlayfairDisplay-SemiBold.woff2" as="font" type="font/woff2" crossorigin="anonymous">
    <link rel="preload" href="<?php echo $base; ?>PlayfairDisplay-SemiBoldItalic.woff2" as="font" type="font/woff2" crossorigin="anonymous">
    <?php
}


