<?php
/* Template Name: Recruit */
get_header();
?>

<main class="recruit-page">
  <!-- ページヒーロー -->
  <section class="page-hero recruit-hero">
    <div class="wrapper recruit-hero-inner">
      <!-- 左側 見出し -->
      <h1 class="recruit-heading">
        多くの女性に<br>
        自信と美しさを届けましょう。
      </h1>

      <!-- 右側 丸いバナー -->
      <a href="<?php echo esc_url(home_url('/form')); ?>" class="recruit-cta">
        <div class="recruit-cta-circle">
          <h2 class="recruit-cta-text">見学申請</h2>
          <p>お問い合わせ</p>
          <img src="<?php echo get_template_directory_uri(); ?>/assets/svg/arrow.svg" alt="→" class="recruit-cta-arrow">
        </div>
      </a>

    </div>
  </section>

  <!-- パンくず -->
  <section class="breadcrumb">
    <div class="wrapper">
      <?php the_breadcrumb(); ?>
    </div>
  </section>

  <!-- message -->
  <section class="section-message" data-aos="fade-up">
    <div class="wrapper">
      <div class="concept-inner">
        <div class="section-tittle">
          <h2>MESSAGE</h2>
          <h4>メッセージ</h4>
        </div>
        <div class="inner-intro">
          <p>Paris・de・Skinでは、心と体を美しくする技術を持ったスタッフを募集しています。<br>
            お客様一人ひとりのニーズに寄り添い、最高のケアを提供することが私たちの使命です。<br>
            あなたの技術と情熱を活かして、共に美を作り上げていきませんか？<br>
            <br>
            “美しさを追求する”その想いを、私たちと一緒に実現しましょう。
          </p>
        </div>
      </div>
    </div>
  </section>

  <!-- jobs -->
  <section class="section-jobs" data-aos="fade-up">
    <div class="wrapper">
      <div class="concept-inner">
        <div class="section-tittle">
          <h2>JOBS</h2>
          <h4>募集要項</h4>
        </div>

        <div class="job-detail">

          <!-- アイリスト -->
          <div class="job-item">
            <div class="job-image">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/images/recru1.webp" alt="アイリスト">
            </div>
            <div class="job-info">
              <div class="job-label">アイリスト</div>
              <div class="info-box left">
                <h5>仕事内容</h5>
                <p>サロン内業務（施術、受付、カウンセリングなど）を担当していただきます。1日の施術人数は7〜9名ほど。アイリストの視点を磨きながら、お客様と丁寧に向き合っていただきます。</p>
                <h5>★ここがポイント！</h5>
                <p class="job-point">美容の最前線で新しい技術を学びながら成長できます。</p>
              </div>
            </div>
          </div>

          <!-- エステティシャン -->
          <div class="job-item reverse">
            <div class="job-image">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/images/recru2.webp" alt="エステティシャン">

            </div>
            <div class="job-info">
              <div class="job-label">エステティシャン</div>
              <div class="info-box left">
                <h5>仕事内容</h5>
                <p>フェイシャルやボディトリートメントを中心に、お客様のご要望に合わせたメニューを提供します。カウンセリングから施術、アフターフォローまで一貫して担当。</p>
                <h5>★ここがポイント！</h5>
                <p class="job-point">お客様の「ありがとう」が直接やりがいに変わるお仕事です。</p>
              </div>
            </div>
          </div>

        </div>
      </div>
    </div>
  </section>

  <!-- Trainning -->
  <section class="section-trainning" data-aos="fade-up">
    <div class="wrapper">
      <div class="concept-inner">
        <div class="section-tittle">
          <h2>TRAINNING</h2>
          <h4>研修制度</h4>
        </div>
      </div>

      <div class="trainning-cards">
        <!-- 1 -->
        <div class="trainning-card">
          <div class="icon-wrapper">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/svg/train1.svg" alt="未経験の方でも3〜4ヶ月の安心の研修">
          </div>
          <p>未経験の方でも3〜4ヶ月の安心の研修</p>
        </div>
        <!-- 2 -->
        <div class="trainning-card">
          <div class="icon-wrapper">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/svg/train2.svg" alt="大手スクールと同じスケジュールだから安心">
          </div>
          <p>大手スクールと同じスケジュールだから安心</p>
        </div>
        <!-- 3 -->
        <div class="trainning-card">
          <div class="icon-wrapper">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/svg/train3.svg" alt="スクール講師が丁寧にお教えいたします">
          </div>
          <p>スクール講師が丁寧にお教えいたします</p>
        </div>
        <!-- 4 -->
        <div class="trainning-card">
          <div class="icon-wrapper">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/svg/train4.svg" alt="未経験の方もデビューまで丁寧にサポート致します">
          </div>
          <p>未経験の方もデビューまで丁寧にサポート致します</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Treatment -->
  <section class="section-treatment" data-aos="fade-up">
    <div class="wrapper">
      <div class="concept-inner">
        <div class="section-tittle">
          <h2>TREATMENT</h2>
          <h4>社内制度</h4>
        </div>
      </div>
      <!-- Treatment 内容 -->
      <div class="treatment-box">
        <!-- 待遇 -->
        <div class="treatment-item">
          <h3>待遇</h3>
          <ul>
            <li>・未経験でも24万〜スタート</li>
            <li>・社員割（全ての施術が、化粧品が30%OFF）</li>
            <li>・歩合給＆残業代、交通費は別途支給</li>
          </ul>
        </div>
        <!-- 環境 -->
        <div class="treatment-item">
          <h3>環境</h3>
          <ul>
            <li>・土日休と連休OK</li>
            <li>・産休育休の実績も多数</li>
            <li>・シフト自由</li>
            <li>・有給消化率100％</li>
          </ul>
        </div>
        <!-- 社風 -->
        <div class="treatment-item">
          <h3>社風</h3>
          <p>サロンスタッフの「こんな店にしたい！」という意思を尊重し、一人一人がパフォーマンスを発揮できる環境作りに力を入れています。</p>
        </div>
      </div>
    </div>
  </section>

  <!-- recruit form -->
  <section class="section-recruitform">
    <div class="wrapper">
      <div class="recruitform-box">
        <p class="recruitform-text">ご応募を待しております。</p>
        <a href="<?php echo esc_url(home_url('/contact')); ?>" class="recruitform-button">
          <img src="<?php echo get_template_directory_uri(); ?>/assets/svg/form.svg" alt="" class="recruitform-icon">
          お問い合わせ
        </a>
      </div>
    </div>
  </section>




</main>
<?php get_footer(); ?>