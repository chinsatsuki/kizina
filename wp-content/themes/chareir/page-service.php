<?php
/* Template Name: Service */
get_header();
?>

<main class="service-page">
  <!-- ページヒーロー -->
  <section class="page-hero page-hero-sub">
    <div class="wrapper">
      <h1 class="page-title">SERVICE</h1>
      <h2 class="page-subtitle">メニュー一覧</h2>
    </div>
  </section>
  <section class="breadcrumb">
    <div class="wrapper">
      <?php the_breadcrumb(); ?>
    </div>

  </section>

  <?php
  // サービス一覧を配列で定義
  $services = [
    [
      'slug' => 'hairremoval',
      'title' => 'Hair Removal',
      'subtitle' => '脱毛',
      'image' => 'service-datsumo.jpg',
      'text' => 'シャレールの脱毛効果満足度は98%！。手軽にご利用いただくために、低価格でのクイックコースを実現しました。しかも脱毛の所要時間は約10 分！価格、時間、両方の「手軽さ」を実現いたしました。'
    ],
    [
      'slug' => 'facial',
      'title' => 'Facial Esthe',
      'subtitle' => 'ファイシャルエステ',
      'image' => 'service-facial.png',
      'text' => '肌質に合わせた丁寧なトリートメントで、潤いと透明感を与え、内側から輝くハリのある美肌へ導くフェイシャルエステです。'
    ],
    [
      'slug' => 'slimming',
      'title' => 'Slimming',
      'subtitle' => '瘦身',
      'image' => 'service-diet.jpg',
      'text' => 'ボディやフェース両方に効く！最新機械の温め×ほぐしの相乗効果を発揮し、脂肪細胞を撃退。'
    ],
    [
      'slug' => 'eyelash',
      'title' => 'Eyelash',
      'subtitle' => 'アイラッシュ（アイブロウ）',
      'image' => 'service-eyelash.jpg',
      'text' => 'アイラッシュとアイブロウの施術で、あなたの「目元」、もっと魅せる。'
    ],
  ];

  foreach ($services as $i => $s): ?>
    <section id="<?php echo esc_attr($s['slug']); ?>" class="section-block" data-aos="fade-up">
      <div class="wrapper">
        <div class="block-inner<?php echo $i % 2 ? ' reverse' : ''; ?>">
          <!-- 文字側 -->
          <div class="section-tittle">
            <h2><?php echo esc_html($s['title']); ?></h2>
            <h4><?php echo esc_html($s['subtitle']); ?></h4>
            <p><?php echo esc_html($s['text']); ?></p>
            <a href="<?php echo esc_url(home_url('/service/' . $s['slug'])); ?>" class="more-button">MORE</a>
          </div>
          <!-- 画像側 -->
          <div class="block-image">
            <img src="<?php echo get_template_directory_uri() . '/assets/images/' . $s['image']; ?>"
              alt="<?php echo esc_attr($s['title']); ?>">
          </div>
        </div>
      </div>
    </section>
  <?php endforeach; ?>


  <!-- 汎用 CTA バナー -->
  <section class="generic-cta" data-aos="fade-up">
    <div class="wrapper">
      <div class="cta-inner">
        <a href="<?php echo esc_url(home_url('/news-page/初めてご来店の方へ')); ?>" class="campaign-link">
          <img src="<?php echo get_template_directory_uri(); ?>/assets/images/campaign-image.png" alt="キャンペーンイメージ">
        </a>
        <div class="cta-buttons">
          <a href="<?php echo esc_url(home_url('/salon')); ?>" class="cta-button">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/svg/shop.svg" alt="" class="cta-icon">
            サロン一覧へ
          </a>
          <a href="<?php echo esc_url(home_url('/contact')); ?>" class="cta-button alt">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/svg/form.svg" alt="" class="cta-icon">
            お問い合わせ
          </a>
        </div>
      </div>
    </div>
  </section>

</main>
<?php get_footer(); ?>