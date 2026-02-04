<?php
/* Template Name: Hair Removal */
get_header();
?>

<main class="hair-page">
    <!-- ページヒーロー -->
    <section class="page-hero page-hero-sub">
        <div class="wrapper">
            <h1 class="page-title">HAIR REMOVAL</h1>
            <h2 class="page-subtitle">脱毛</h2>
        </div>
    </section>
    <section class="breadcrumb">
        <div class="wrapper">
            <?php the_breadcrumb(); ?>
        </div>

    </section>

    <!-- ─── 脱毛ページ用ヒーロー ─────────────────────── -->
    <div class="wrapper">
        <section class="hair-hero">
            <div class="hair-hero-inner">
                <div class="hero-content">
                    <p class="hero-intro">ご存知でしょうか</p>
                    <h2 class="hero-title">
                        <span class="brand">ParisDeSkin</span>の脱毛効果満足度は
                    </h2>
                    <div class="hero-stat">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/98.png" alt="98%"
                            class="stat-img">
                    </div>
                    <p class="hero-note">※モニター調査結果より</p>
                    <p class="hero-detail">
                        98%の方が「効果を実感」と回答！<br>
                        丁寧な技術と通いやすさで、リピート率の高い人気サロンです。
                    </p>
                </div>
                <!-- 右側人物イメージ -->
                <div class="hero-image">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/hair-header.png"
                        alt="脱毛サロンイメージ">
                </div>
            </div>
        </section>
        <!-- ─── Intro Section ─────────────────────────────── -->
        <section class="intro-section" data-aos="fade-up">
            <div class="intro-inner">
                <!-- 小タイトル -->
                <div class="section-tittle">
                    <h2>Hair Removal</h2>
                    <h4>ParisDeSkinの脱毛方法</h4>
                </div>

                <div class="service-methods">
                    <div class="method-header">
                        <h3>光脱毛</h3>
                    </div>
                    <div class="method-content">
                        <p>
                            パリスデスキンでは最新の「パルジ理論」を採用した脱毛機を導入しております。
                        </p>
                        <p>
                            従来の脱毛機は毛根部分をターゲットとして、照射する光は成長期の毛にのみ有効で、退行期・休止期には反応しないため毛周期に合わせて1ヶ月半～2ヶ月の期間で脱毛を行うことで徐々に毛量を減らしていました。
                        </p>
                        <p>
                            パリスデスキンの光脱毛は、毛根だけをターゲットにするのではなく、真皮層にある「パルジ領域」（発毛因子）をターゲットとしているため、毛周期や毛の太さなどに影響されにくく高い効果が期待できます。
                        </p>
                        <p>
                            また、当店では毎回お客様のお肌とお身体の健康状態をチェックし、その時々に合わせた適切な脱毛トリートメントを行い、アフターケアもお肌に合ったアドバイスをさせていただきます。
                        </p>
                    </div>
                </div>
                <div class="palgi-inner">
                    <!-- 左：テキスト -->
                    <div class="palgi-content">
                        <h3 class="palgi-title">パルジ領域とは</h3>
                        <p>
                            パルジ領域は、2001年に細胞治療の研究から発見された幹細胞の一種です。<br>
                            このパルジ領域からの発毛因子（毛幹細胞、毛包幹細胞）が、毛乳頭に「毛を生やせ」と指令を出し、<br>
                            毛が生成されることが分かりました。<br>
                            パルジ領域が発見されるまでは、毛を作る組織は毛乳頭や毛母細胞が関わっているとされていましたが、<br>
                            実は毛の生成には毛根よりも皮膚に近い真皮層にある「パルジ領域」も大きく関わっていることが分かりました。
                        </p>
                    </div>

                    <div class="palgi-image">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/hair-hikari.jpg"
                            alt="パルジ領域イメージ">
                    </div>
                </div>
                <!-- 脱毛方法の比較 -->
                <div class="comparison-section">

                    <div class="comparison-title">脱毛方法の比較</div>
                    <div class="comparison-box">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/hair-compare.png"
                            alt="脱毛方法の比較表">
                    </div>
                </div>

                <div class="service-methods">
                    <div class="method-header">
                        <h3>毛周期</h3>
                    </div>
                </div>
                <div class="method-content">
                    <p>毛は一定のサイクルを経て生え変わります。<br>これを毛周期・ヘアサイクルと呼びます。<br>
                        この生え変わりには、成長期・退行期・休止期という3つの周期があります。<br>
                        生えている箇所によって毛周期は異なりますが、
                        体毛はおおよそ平均30～60日で生え変わると言われています。</p>

                    <p>また、さらに覚えておかなければならないことが、
                        「脱毛の施術は成長期の毛のみに効果がある」ということです。<br>
                        今現在、成長期にある毛は全体の約15～20％であり、
                        つまり80％前後の毛が“退行期”や“休止期”にあたります。<br>
                        そのため、1回や短期間の施術で脱毛を完了することはできないのです。
                    </p>
                </div>
                <div class="comparison-section">

                    <div class="comparison-title">毛周期</div>
                    <div class="comparison-box">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/hair-circle.png"
                            alt="脱毛方法の比較表">
                    </div>
                </div>

            </div>

        </section>

        <!-- ─── Price Section ─────────────────────────────── -->
        <section class="intro-section" data-aos="fade-up">
            <div class="intro-inner">
                <div class="section-tittle">
                    <h2>Price</h2>
                    <h4>価格表</h4>
                </div>

                <div class="service-methods">
                    <div class="method-header">
                        <h3>光脱毛</h3>
                    </div>
                    <div class="price-box">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/hair-body.png" alt="パーツ表">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/hair-price.png" alt="脱毛価格表">
                    </div>
                </div>
            </div>
        </section>
    </div>

    <!-- 汎用 CTA バナー -->
    <section class="generic-cta" data-aos="fade-up">
        <div class="wrapper">
            <div class="cta-inner">
                <a href="<?php echo esc_url(home_url('/campaign')); ?>" class="campaign-link">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/campaign-image.jpg"
                        alt="キャンペーンイメージ">
                </a>
                <div class="cta-buttons">
                    <a href="<?php echo esc_url(home_url('/salon')); ?>" class="cta-button">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/svg/shop.svg" alt=""
                            class="cta-icon">
                        サロン一覧へ
                    </a>
                    <a href="<?php echo esc_url(home_url('/contact')); ?>" class="cta-button alt">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/svg/form.svg" alt=""
                            class="cta-icon">
                        お問い合わせ
                    </a>
                </div>
            </div>
        </div>
    </section>

</main>
<?php get_footer(); ?>