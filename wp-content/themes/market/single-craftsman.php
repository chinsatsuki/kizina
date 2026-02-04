<?php
// single-craftsman.php
get_header();
?>

<main id="main" class="site-main">

    <!-- 一、Header -->
<section class="craftsman-detail-header">
  <div class="wrapper">
    <div class="detail-inner">

      <div class="detail-text">

<?php
// —— タグ
$tag_keys = [ 'craftsman_tag_1', 'craftsman_tag_2', 'craftsman_tag_3' ];
foreach ( $tag_keys as $key ) {
    if ( $tag = get_post_meta( get_the_ID(), $key, true ) ) {
        printf(
            '<span class="craftsman-tag">%s</span>',
            esc_html( $tag )
        );
    }
}
?>
<?php
// —— craftsman_company
$company = get_post_meta( get_the_ID(), 'craftsman_company', true );
if ( $company ) {
    echo '<h3 class="craftsman-company">' . esc_html( $company ) . '</h3>';
}
?>
        <?php
        // ——英語名前
        $sub = get_post_meta( get_the_ID(), 'craftsman_sub_title', true );
        ?>
        <div class="craftsman-sub"><?php echo esc_html( $sub ?: 'SHOKUNIN' ); ?></div>

        <?php
        // ——名前
        ?>
        <h1 class="craftsman-name"><?php the_title(); ?></h1>

<?php
// ——位置
if ( $loc = get_post_meta( get_the_ID(), 'craftsman_location', true ) ) : ?>
  <div class="location">
    <img
      src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/svg/pin.svg' ); ?>"
      alt="Location pin"
      class="location-pin"
    >
    <p class="craftsman-location">
      <?php echo esc_html( $loc ); ?>
    </p>
  </div>
<?php endif; ?>


<?php
// —— craftsman_intro
$intro = get_post_meta( get_the_ID(), 'craftsman_intro', true );

if ( $intro ) :
    printf(
        '<div class="craftsman-intro"><p>%s</p></div>',
        esc_html( $intro )
    );

elseif ( has_excerpt() ) :
    printf(
        '<div class="craftsman-intro"><p>%s</p></div>',
        esc_html( get_the_excerpt() )
    );
endif;
?>


      </div>

      <div class="detail-image">

        <?php
        // ——ヘッダー画像
        $img_id = get_post_meta( get_the_ID(), 'craftsman_header_image_id', true );
        if ( $img_id ) {
          echo wp_get_attachment_image( $img_id, 'large', false, [ 'alt' => get_the_title() ] );
        } elseif ( has_post_thumbnail() ) {
          the_post_thumbnail( 'large', [ 'alt' => get_the_title() ] );
        }
        ?>

        <?php
        $link = get_post_meta( get_the_ID(), 'craftsman_works_link', true ) ?: '#';
        $txt  = get_post_meta( get_the_ID(), 'craftsman_find_text', true ) ?: '商品を見る';
        ?>
        <a href="<?php echo esc_url( $link ); ?>" class="btn-find-works">
          <h3><?php echo esc_html( $txt ); ?></h3>
        </a>

        <?php

        if ( get_post_meta( get_the_ID(), 'craftsman_show_fav', true ) ) :
        ?>
          <span class="btn-favorite">☆</span>
        <?php endif; ?>

      </div>

    </div>
  </div>
</section>


    <!-- 二、Craft Story -->
    <section class="craft-story">
      <div class="wrapper">
        <h2 class="section-heading">
          <?php echo esc_html( get_post_meta( get_the_ID(), 'story_heading', true ) ?: '美しさと出会い' ); ?>
          <span class="section-sub">
            <?php echo esc_html( get_post_meta( get_the_ID(), 'story_sub', true ) ?: 'CRAFT STORY' ); ?>
          </span>
        </h2>
        <hr>
        <div class="section-content">
          <?php the_content(); ?>
        </div>
      </div>
    </section>

    <!-- 三、Workplace -->
    <?php
$wp_txt    = get_post_meta( get_the_ID(), 'workplace_text',      true );
$wp_img_id = get_post_meta( get_the_ID(), 'workplace_image_id', true );
   if ( $wp_txt || $wp_img_id ) : ?>
  <section class="workplace">
    <div class="wrapper">
      <h2 class="section-heading">
        仕事場 <span class="section-sub">WORKPLACE</span>
      </h2>
      <hr>
      <div class="section-content">
        <div class="section-image">
          <?php
          if ( $wp_img_id ) {
            echo wp_get_attachment_image( $wp_img_id, 'large', false, ['alt'=>get_the_title()] );
          }
          ?>
        </div>
        <div class="section-text">
          <?php echo wpautop( esc_html( $wp_txt ) ); ?>
        </div>
      </div>
    </div>
  </section>
<?php endif; ?>

 <!-- 四、Materials -->
<?php
$mat_txt    = get_post_meta( get_the_ID(), 'materials_text',     true );
$mat_img_id = get_post_meta( get_the_ID(), 'materials_image_id', true );

if ( $mat_txt || $mat_img_id ) : ?>
  <section class="materials">
    <div class="wrapper">
      <h2 class="section-heading">
        作り手のこだわり <span class="section-sub">CRAFTSMANSHIP</span>
      </h2>
      <hr>
      <div class="section-content">
        <div class="section-text">
          <?php echo wpautop( esc_html( $mat_txt ) ); ?>
        </div>
        <div class="section-image">
          <?php
          if ( $mat_img_id ) {
            echo wp_get_attachment_image( $mat_img_id, 'large', false, [
              'alt' => get_the_title(),
            ] );
          }
          ?>
        </div>
      </div>
    </div>
  </section>
<?php endif; ?>

<!-- 五、Process -->
<?php
$proc_txt    = get_post_meta( get_the_ID(), 'process_text',     true );
$proc_img_id = get_post_meta( get_the_ID(), 'process_image_id', true );

if ( $proc_txt || $proc_img_id ) : ?>
  <section class="process">
    <div class="wrapper">
      <h2 class="section-heading">
        作り手の顔 <span class="section-sub">OTHER SIDE</span>
      </h2>
      <hr>
      <div class="section-content">
        <div class="section-image">
          <?php
          if ( $proc_img_id ) {
            echo wp_get_attachment_image( $proc_img_id, 'large', false, [
              'alt' => get_the_title(),
            ] );
          }
          ?>
        </div>
        <div class="section-text">
          <?php echo wpautop( esc_html( $proc_txt ) ); ?>
        </div>
      </div>
    </div>
  </section>
<?php endif; ?>

<!-- 六、Recommend -->
<?php

$heading   = get_post_meta( get_the_ID(), 'recommend_heading',     true ) ?: '作り手のおすすめ';
$sub       = get_post_meta( get_the_ID(), 'recommend_sub',         true ) ?: 'RECOMMEND';

$img1_id   = get_post_meta( get_the_ID(), 'recommend_1_image_id',  true );
$name1     = get_post_meta( get_the_ID(), 'recommend_1_name',      true );
$sub1      = get_post_meta( get_the_ID(), 'recommend_1_sub',       true );
$price1    = get_post_meta( get_the_ID(), 'recommend_1_price',     true );

$img2_id   = get_post_meta( get_the_ID(), 'recommend_2_image_id',  true );
$name2     = get_post_meta( get_the_ID(), 'recommend_2_name',      true );
$sub2      = get_post_meta( get_the_ID(), 'recommend_2_sub',       true );
$price2    = get_post_meta( get_the_ID(), 'recommend_2_price',     true );

$link      = get_post_meta( get_the_ID(), 'recommend_link',        true ) ?: home_url('/market');
$btn_text  = get_post_meta( get_the_ID(), 'recommend_button',      true ) ?: '商品をもっと探す';

if ( $img1_id || $img2_id ) : ?>
  <section class="recommend">
    <div class="wrapper">
      <h2 class="section-heading">
        <?php echo esc_html( $heading ); ?>
        <span class="section-sub"><?php echo esc_html( $sub ); ?></span>
      </h2>
      <hr>
      <div class="section-content">
      <div class="recommend-grid">
        <?php if ( $img1_id ) : ?>
          <div class="pickup-item">
            <?php

            echo wp_get_attachment_image( $img1_id, 'medium', false, [
              'alt' => esc_attr( $name1 ),
            ] );
            ?>
            <p class="pickup-name">
              <?php echo esc_html( $name1 ); ?><br>
              <span><?php echo esc_html( $sub1 ); ?></span>
            </p>
            <p class="pickup-price"><?php echo esc_html( $price1 ); ?></p>
          </div>
        <?php endif; ?>

        <?php if ( $img2_id ) : ?>
          <div class="pickup-item">
            <?php

            echo wp_get_attachment_image( $img2_id, 'medium', false, [
              'alt' => esc_attr( $name2 ),
            ] );
            ?>
            <p class="pickup-name">
              <?php echo esc_html( $name2 ); ?><br>
              <span><?php echo esc_html( $sub2 ); ?></span>
            </p>
            <p class="pickup-price"><?php echo esc_html( $price2 ); ?></p>
          </div>
        <?php endif; ?>
      </div>
      </div>
      <div class="wrapper">
      <div class="recommend-more">
        <a href="<?php echo esc_url( $link ); ?>" class="btn-section">
          <h3><?php echo esc_html( $btn_text ); ?> →</h3>
        </a>
      </div>
            </div>
    </div>
  </section>
<?php endif; ?>


</main>

<?php get_footer(); ?>
