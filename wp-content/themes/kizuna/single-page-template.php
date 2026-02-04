<?php wp_head(); ?>
<body>
<?php
/* Template Name: Single Page Template
Template Post Type: page */


get_header();
?>

<main class="content-area">
    <div class="content-wrapper">
        <!-- 主内容 -->
        <div class="main-content">
            <h1><?php the_title(); ?></h1>
            <div class="page-content">
                <?php
                // 显示页面内容
                while (have_posts()) : the_post();
                    the_content();
                endwhile;
                ?>
            </div>
        </div>
    </div>
</main>



<?php get_footer(); ?>
</body>

