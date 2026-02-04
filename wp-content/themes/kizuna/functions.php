<?php
require_once get_template_directory() . '/assets/functions/menu-custom.php';
require_once get_template_directory() . '/assets/functions/common-custom.php';
require_once get_template_directory() . '/assets/functions/color-custom.php';
require_once get_template_directory() . '/assets/functions/slideshow.php';
require_once get_template_directory() . '/assets/functions/section-custom.php';

function custom_enqueue_scripts() {

    wp_enqueue_script('jquery-1.11.0', get_template_directory_uri() . '/assets/js/jquery-1.11.0.min.js', array(), null, false);
    wp_enqueue_script('jquery-2.1.0', get_template_directory_uri() . '/assets/js/jquery-2.1.0.min.js', array(), null, false);
    wp_enqueue_script('responsive-tabs', get_template_directory_uri() . '/assets/js/jquery.responsiveTabs.min.js', array('jquery'), null, false);


}
add_action('wp_enqueue_scripts', 'custom_enqueue_scripts');


function custom_enqueue_styles() {

    wp_enqueue_style('responsive-tabs', get_template_directory_uri() . '/assets/css/responsive-tabs.css', array(), null, 'all');
    wp_enqueue_style('tabstyle', get_template_directory_uri() . '/assets/css/tabstyle.css', array(), null, 'all');
}
add_action('wp_enqueue_scripts', 'custom_enqueue_styles');


// メニューサポート
add_theme_support('menus');

// ページ機能
add_theme_support('post-thumbnails');
add_theme_support('title-tag');
add_theme_support('page-attributes');

// メニュー登録
function register_custom_menu() {
    register_nav_menus(array(
        'additional-menu' => __('Additional Menu', 'kizuna'),
    ));
}
add_action('init', 'register_custom_menu');

class Custom_Walker_Nav_Menu extends Walker_Nav_Menu {

    function start_el(&$output, $item, $depth = 0, $args = null, $id = 0) {

        $title = $item->title;
        $description = !empty($item->description) ? $item->description : '';


        $output .= '<li>';
        $output .= '<a href="' . esc_url($item->url) . '">';
        $output .= '<h4>' . esc_html($title) . '</h4>';
        $output .= '<p class="f12">' . esc_html($description) . '</p>';
        $output .= '</a>';
        $output .= '</li>';
    }
}

function my_theme_setup() {
    // RSS feedリンクの設定
    add_theme_support('automatic-feed-links');

    // タイトルタグの設定
    add_theme_support('title-tag');
}
add_action('after_setup_theme', 'my_theme_setup');


 // CSSとJS
 function my_theme_styles_and_scripts() {
    wp_enqueue_style('bootstrap-styles', get_template_directory_uri() . '/assets/css/bootstrap.min.css', array(), '5.3', 'all');
    wp_enqueue_style('splide-styles', get_template_directory_uri() . '/assets/css/splide.min.css', array(), '1.0', 'all');
    wp_enqueue_style('custom-styles', get_template_directory_uri() . '/assets/css/stylesheet.css', array(), '1.0', 'all');
}
add_action('wp_enqueue_scripts', 'my_theme_styles_and_scripts');

function my_theme_scripts() {
    wp_enqueue_style('main-styles', get_stylesheet_uri());


    wp_enqueue_style(
        'custom-styles',
        get_template_directory_uri() . '/assets/css/stylesheet.css',
        array(),
        '1.0',
        'all'
    );


    wp_enqueue_script(
        'custom-scripts',
        get_template_directory_uri() . '/assets/js/custom-scripts.js',
        array('jquery'),
        '1.0',
        true
    );
}
add_action('wp_enqueue_scripts', 'my_theme_scripts');


 // telクリック
function add_custom_phone_number_script() {
    ?>
    <script type="text/javascript">
        function showPhoneNumber() {
            var phoneNumber = "<?php echo esc_js(get_theme_mod('custom_phone_number', 'default')); ?>";
            alert('電話番号：' + phoneNumber);
        }
    </script>
    <?php
}
add_action('wp_head', 'add_custom_phone_number_script');

//スペースキーを押すと改行になる
function custom_add_space_to_line_break_script() {
    ?>
    <script type="text/javascript">
        document.addEventListener('keydown', function(e) {
            if (e.key === ' ') {
                var textarea = document.activeElement;
                if (textarea.tagName === 'TEXTAREA' || textarea.tagName === 'INPUT') {
                    e.preventDefault();
                    var start = textarea.selectionStart;
                    var end = textarea.selectionEnd;
                    textarea.value = textarea.value.substring(0, start) + "\n" + textarea.value.substring(end);
                    textarea.selectionStart = textarea.selectionEnd = start + 1;
                }
            }
        });
    </script>
    <?php
}
add_action('wp_footer', 'custom_add_space_to_line_break_script');

add_action('wp_head', function() {
    $main_color = get_theme_mod('main_color', '#8b4513');
    $select_color = get_theme_mod('select_color', '#ceb6a9');
    ?>
    <style>
        :root {
            --main-color: <?php echo esc_attr($main_color); ?>;
            --select-color: <?php echo esc_attr($select_color); ?>;
        }
    </style>
    <?php
});


?>