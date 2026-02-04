<?php
require_once get_template_directory() . '/functions/color-custom.php';
require_once get_template_directory() . '/functions/tel-custom.php';
require_once get_template_directory() . '/functions/menu-custom.php';
require_once get_template_directory() . '/functions/slide-custom.php';
require_once get_template_directory() . '/functions/common-custom.php';
require_once get_template_directory() . '/functions/section-custom.php';

function remove_site_identity_settings( $wp_customize ) {

    $wp_customize->remove_control( 'blogname' );


    $wp_customize->remove_control( 'site_icon' );
}
add_action( 'customize_register', 'remove_site_identity_settings', 20 );

function custom_theme_setup() {
    add_theme_support( 'title-tag' );
}
add_action( 'after_setup_theme', 'custom_theme_setup' );


//Textareaの改行効果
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