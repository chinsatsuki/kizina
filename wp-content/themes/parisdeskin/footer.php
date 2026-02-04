<?php
?>
<!-- footer.php -->
<footer class="site-footer">
  <div class="wrapper footer-inner">
    <!-- 左側 -->
    <div class="footer-left">
      <div class="footer-slogan">女性のきれいをトータル応援</div>
      <div class="footer-logo">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/svg/LOGO2.svg" alt="<?php bloginfo('name'); ?>">
      </div>
      <div class="footer-company-header">
        <span class="footer-company-name">株式会社CreativeCaravan</span>
        <a href="https://another-site.example.com"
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
          <li><a href="/concept">コンセプト</a></li>
          <li><a href="/salon">店舗情報</a></li>
          <li><a href="/equipment">施術機器</a></li>
          <li><a href="/school">スクール</a></li>
        </ul>
      </div>
      <div class="footer-column">
        <a href="/services" class="footer-heading">SERVICES</a>
        <ul>
          <li><a href="/services/hair-removal">脱毛</a></li>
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
          <li><a href="/news">NEWS</a></li>
          <li><a href="/recruit">RECRUIT</a></li>
          <li><a href="/franchise">FRANCHISE</a></li>
        </ul>
      </div>
    </div>
  </div>

</footer>
<?php wp_footer(); ?>
</body>
</html>
