<?php
/**
 * Footer Template (HTML preserved exactly as provided)
 */
?>

<footer class="footer">
  <div class="wrapper">

    <!-- Footer Nav -->
    <ul class="footer-nav">
      <li><a href="#home">ホーム</a></li>
      <li><a href="#brand">ブランド</a></li>
      <li><a href="#product">プロダクト</a></li>
      <li><a href="#news">ニュース</a></li>
      <li><a href="#access">アクセス</a></li>
    </ul>

    <!-- CTA -->
    <div class="footer-cta">
      <a href="<?php echo esc_url(get_theme_mod('contact_link', '#')); ?>" class="footer-btn">お問い合わせ</a>
    </div>

    <!-- Logo -->
    <div class="footer-logo">
      <?php
      if (has_custom_logo()) {
        the_custom_logo();
      } else {
        // fallback to your original <img>
        echo '<img src="' . get_template_directory_uri() . '/img/logo.png" alt="MIYABI">';
      }
      ?>
    </div>

    <!-- Divider -->
    <hr class="footer-line">

    <!-- Copyright -->
    <p class="footer-copy">
      <?php
      echo esc_html(get_theme_mod('footer_copy', '© 2025 MIYABI Cosmetics. All rights reserved.'));
      ?>
    </p>

  </div>
</footer>

<button id="backToTop" class="back-to-top">▲</button>

<?php wp_footer(); ?>
</body>

</html>