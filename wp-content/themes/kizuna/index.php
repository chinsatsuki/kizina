<?php
get_header();
if (is_singular()) :
    if (have_posts()) :
        while (have_posts()) : the_post();
            the_title('<h1>', '</h1>');
            the_content();
        endwhile;
    else :
        echo '<p>' . __('No content found', 'kizuna') . '</p>';
    endif;
endif;
get_footer();
?>
