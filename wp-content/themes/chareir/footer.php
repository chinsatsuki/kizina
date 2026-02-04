<?php
?>
<!-- footer.php -->
<footer class="site-footer">
  <div class="wrapper footer-inner">
    <!-- 左側 -->
    <div class="footer-left">
      <div class="footer-slogan">すべての女性に輝きを届ける</div>
      <div class="footer-logo">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/svg/LOGO2.svg" alt="<?php bloginfo('name'); ?>">
      </div>
      <div class="footer-company-header">
        <span class="footer-company-name">株式会社CreativeCaravan</span>
        <a href="https://www.creative-caravan.jp/"
           target="_blank" rel="noopener"
           class="footer-button">
          <span class="arrow">→</span>
        </a>
      </div>

      <div class="footer-company-address">
        <p>〒110-0015 東京都台東区東上野3-1-13 小野ビル4F</p>
        <p>TEL:03-5246-8502</p>
      </div>
    </div>

    <!-- 右側ナビ -->
    <div class="footer-nav">
      <div class="footer-column">
        <a href="/about" class="footer-heading">ABOUT</a>
        <ul>
          <li><a href="/about/#concept">コンセプト</a></li>
          <li><a href="/salon">店舗情報</a></li>
          <li><a href="/about/#equipment">施術機器</a></li>
          <li><a href="/about/#school">スクール</a></li>
        </ul>
      </div>
      <div class="footer-column">
        <a href="/service" class="footer-heading">SERVICES</a>
        <ul>
          <li><a href="/services/hairremoval">脱毛</a></li>
          <li><a href="/services/facial">フェイシャル</a></li>
          <li><a href="/services/slimming">痩身</a></li>
          <li><a href="/services/eyelash">アイラッシュ</a></li>
        </ul>
      </div>
      <!-- プレーン英語メニューも同じ高さに揃える -->
      <div class="footer-column footer-plain-menu">
        <ul>
          <li><a href="/guide">GUIDE</a></li>
          <li><a href="/salon">SALON</a></li>
          <li><a href="/news-page">NEWS</a></li>
          <li><a href="/recruit">RECRUIT</a></li>
          <li><a href="https://fc.creative-caravan.jp/">FRANCHISE</a></li>
        </ul>
      </div>
    </div>
  </div>

</footer>
<?php wp_footer(); ?>
</body>
</html>
