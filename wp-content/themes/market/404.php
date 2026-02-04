<?php
get_header();
?>

<div class="container not-found">
  <h1>申し訳ございません。ページが見つかりませんでした (404)</h1>
  <p>お探しのページは削除されたか、移動した可能性があります。以下から別のページをご覧ください：</p>

  <?php get_search_form(); ?>

  <p class="not-found-links">
    <a href="<?php echo esc_url( home_url('/') ); ?>">← トップページへ戻る</a>
  </p>
</div>

<?php
get_footer();
?>

