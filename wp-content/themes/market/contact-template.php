<?php
/**
 * Template Name: お問い合わせページ
 * Template Post Type: page
 */

get_header(); ?>

<main id="main" class="site-main">
  <div class="wrapper">
    <h1 class="page-title">お問い合わせ</h1>
    <div class="page-content">
      <?php

      ?>
      <form action="<?php echo esc_url( home_url('/wp-json/mytheme/v1/contact') ); ?>" method="post">
        <p><label>お名前<br>
          <input type="text" name="your-name" required>
        </label></p>
        <p><label>メールアドレス<br>
          <input type="email" name="your-email" required>
        </label></p>
        <p><label>メッセージ<br>
          <textarea name="your-message" rows="6" required></textarea>
        </label></p>
        <p><button type="submit">送信する</button></p>
      </form>
    </div>
  </div>
</main>

<?php get_footer();?>