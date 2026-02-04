<?php
get_header();
?>

<main class="notfound-page">
  <section class="error-section">
    <div class="wrapper">
      <div class="error-content">
        <h1 class="error-title">ページが見つかりません</h1>
        <p class="error-subtitle">申し訳ありませんが、アクセスしようとしたページは現在利用できません。</p>
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="error-btn">トップページに戻る</a>
      </div>
    </div>
  </section>
</main>

<?php get_footer(); ?>

