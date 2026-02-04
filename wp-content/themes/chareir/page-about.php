<?php
/* Template Name: About */
get_header();
?>

<main class="about-page">
  <!-- ページヒーロー -->
  <section class="page-hero page-hero-sub">
    <div class="wrapper">
      <h1 class="page-title">ABOUT</h1>
      <h2 class="page-subtitle">ブランド概要</h2>
    </div>
  </section>
  <section class="breadcrumb">
    <div class="wrapper">
         <?php the_breadcrumb(); ?>
    </div>

  </section>

  <!-- CONCEPT -->
  <section id="concept" class="section-concept" data-aos="fade-up">
    <div class="wrapper">
      <div class="concept-inner">
        <div class="section-tittle">
        <h2>CONCEPT</h2>
        <h4>シャレールのコンセプト</h4>
        </div>
        <div class="inner-slogan">
        <img class="left"src="<?php echo get_template_directory_uri(); ?>/assets/svg/leaf-left.svg" alt="">
        <h3 class="concept-description">すべての女性に輝きを届ける</h3>
        <img class="right" src="<?php echo get_template_directory_uri(); ?>/assets/svg/leaf-right.svg" alt="">
        </div>
        <div class="inner-intro">
            <p>シャレールでは、「女性のきれい」を内側から外側までトータルにサポートすることを使命としています。<br>厳選した高品質のマシンと、経験豊かなスタッフによるきめ細やかな技術で、一人ひとりの肌質やライフスタイルに合わせた最適なメニューを提供。<br>癒しの空間と安心・安全を追求した施術で、心身ともにリラックスしながら美しさを磨いていただけます。<br>これからも最新の美容トレンドを取り入れ、お客様の「なりたい」を叶えるパートナーであり続けます。</p>
        </div>
        <div class="concept-image">
          <img src="<?php echo get_template_directory_uri(); ?>/assets/images/about-main.jpg" alt="コンセプトイメージ">
        </div>
      </div>
    </div>
  </section>

<section id="space" class="section-block" data-aos="fade-up">
  <div class="wrapper">
    <div class="block-inner">
      <div class="block-image">
        <img
          src="<?php echo get_template_directory_uri(); ?>/assets/images/about-space.jpg"
          alt="SPACE">
      </div>
      <div class="section-tittle">
        <h2>SPACE</h2>
        <h4>くつろぎの美空間</h4>
        <p>柔らかな間接照明と厳選したインテリアが織りなす心地よい香りの中で、お客様は日常の喧騒を忘れ、深いリラックスへと誘われます。すべてのお席にゆとりを持たせたプライベート感溢れる設計で、贅沢なひとときをお約束します。</p>
      </div>
    </div>
  </div>
</section>


<?php
// —— 2. MACHINE ——
?>
<section id="machine" class="section-block" data-aos="fade-up">
  <div class="wrapper">
    <div class="block-inner reverse">
      <div class="block-image">
        <img
          src="<?php echo get_template_directory_uri(); ?>/assets/images/about-machine.jpg"
          alt="MACHINE">
      </div>
      <div class="section-tittle">
        <h2>MACHINE</h2>
        <h4>先端美肌マシン</h4>
        <p>最新の美容テクノロジーを結集したマシンを導入し、一人ひとりの肌状態やお悩みに合わせた最適なプログラムを提供します。業界屈指のパワーと安全性を兼ね備えた機器が、短時間で確かな効果を実現。プロフェッショナルのハンドテクニックと組み合わせることで、理想的な“ハリツヤ肌”へと導きます。</p>
      </div>
    </div>
  </div>
</section>


<?php
// —— 3. SCHOOL ——
?>
<section id="school" class="section-block" data-aos="fade-up">
  <div class="wrapper">
    <div class="block-inner">
      <div class="block-image">
        <img
          src="<?php echo get_template_directory_uri(); ?>/assets/images/about-school.jpg"
          alt="SCHOOL">
      </div>
      <div class="section-tittle">
        <h2>SCHOOL</h2>
        <h4>美を磨く学び</h4>
        <p>経験豊富な講師陣による実践的なカリキュラムで、美容の基礎から最新技術までを幅広く学べるスクールです。少人数制クラスで丁寧な指導を心がけ、卒業後は即戦力として活躍できるスキルを習得。業界ネットワークと実習機会も充実しており、あなたの「なりたい美容プロフェッショナル」への第一歩を全力でサポートします。
</p>
      </div>
    </div>
  </div>
</section>

<!-- 汎用 CTA バナー -->
<section class="generic-cta" data-aos="fade-up">
  <div class="wrapper">
    <div class="cta-inner">
      <a href="<?php echo esc_url( home_url( '/news-page/初めてご来店の方へ' ) ); ?>" class="campaign-link">
  <img
    src="<?php echo get_template_directory_uri(); ?>/assets/images/campaign-image.png"
    alt="キャンペーンイメージ">
</a>
      <div class="cta-buttons">
        <a href="<?php echo esc_url( home_url( '/salon' ) ); ?>" class="cta-button">
          <img src="<?php echo get_template_directory_uri(); ?>/assets/svg/shop.svg" alt="" class="cta-icon">
          サロン一覧へ
        </a>
        <a href="<?php echo esc_url( home_url( '/contact' ) ); ?>" class="cta-button alt">
          <img src="<?php echo get_template_directory_uri(); ?>/assets/svg/form.svg" alt="" class="cta-icon">
          お問い合わせ
        </a>
      </div>
    </div>
  </div>
</section>


</main>
<?php get_footer(); ?>
