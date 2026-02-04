<?php
/* Template Name: Facial Esthic */
get_header();
?>

<main class="facial-page">
    <!-- ページヒーロー -->
    <section class="page-hero page-hero-sub">
        <div class="wrapper">
            <h1 class="page-title">FACIAL ESTHETIC</h1>
            <h2 class="page-subtitle">フェイシャル　エステティック</h2>
        </div>
    </section>
    <section class="breadcrumb">
        <div class="wrapper">
            <?php the_breadcrumb(); ?>
        </div>

    </section>

    <div class="wrapper">
        <section class="facial-hero">
            <div class="facial-hero-left">
                <div class="hero-image">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/facial-main.png"
                        alt="フェイシャルイメージ">
                </div>
            </div>

            <div class="facial-hero-right">

                <!-- 下部のテキストバナー -->
                <div class="facial-hero-text">
                    <span class="yellow">お肌の悩み</span>に合わせて、<br>
                    フェイシャルエステを<span class="yellow">ご提案</span>
                </div>
            </div>
        </section>


        <!-- ─── Intro Section ─────────────────────────────── -->
        <section class="intro-section">
            <div class="intro-inner">
                <div class="section-tittle">
                    <h2>Facial Menu</h2>
                    <h4>フェイシャルメニュー</h4>
                </div>
                <!-- ─── 光フェイシャル ─────────────────────────────── -->
                <div class="menu" data-aos="fade-up">
                    <div class="service-methods">
                        <div class="method-header">
                            <h3>光フェイシャル</h3>
                        </div>
                    </div>
                    <div class="service-content">
                        <div class="service-pic">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/service-facial.png"
                                alt="フェイシャルイメージ">
                        </div>
                        <div class="service-text">
                            お肌のお悩みは人それぞれ。シミやくすみ、しわ、たるみなどの年齢肌にも対応。熟練スタッフの手技で、施術後には効果を実感していただけます。
                            忙しい毎日でケアを怠りがちな大人の女性に、たっぷりの潤いを与えてモチモチ肌へ。
                            頑張っている自分へのご褒美に、お顔を丁寧に磨き上げて、美肌づくりをサポートします。
                        </div>
                    </div>
                    <div class="comparison-section">
                        <div class="comparison-title">価格表</div>
                        <div class="comparison-box">
                            <div class="price-box">
                                <table>
                                    <tbody>
                                        <tr>
                                            <th>光フェイシャル</th>
                                            <td class="price">
                                                8,000円
                                                <span class="tax">(税込8,800円)</span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>極上光フェイシャル</th>
                                            <td class="price">
                                                11,000円
                                                <span class="tax">(税込12,100円)</span>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ─── お悩み別フェイシャル ─────────────────────────────── -->
                <div class="menu" data-aos="fade-up">
                    <div class="service-methods">
                        <div class="method-header">
                            <h3>お悩み別フェイシャル</h3>
                        </div>
                    </div>
                    <div class="service-content">
                        <div class="service-text center">
                            あらゆる年代による肌トラブル・ストレスによる肌トラブルなど様々なトラブルに対応。あなたの今のお悩みを解消・改善フェイシャルコースです。
                        </div>
                    </div>
                    <div class="course-cards">
                        <div class="couse-card">
                            <div class="card-img">
                                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/facial-one.png"
                                    alt="敏感・乾燥">
                            </div>

                            <div class="card-text">
                                <div class="card-tittle">
                                    しっとり潤いコース
                                </div>
                                <p class="card-intror">
                                    デリケートなお肌やゆらぎ肌・不安定肌をやさしく潤い保湿でお肌をまもります。肌体力の回復を目指すケアコースです。
                                </p>
                                <div class="card-flow-title">◎ コースの流れ</div>
                                <ul class="card-flow-list">
                                    <li>クレンジング</li>
                                    <li>潤いピール</li>
                                    <li>クール＆リカバリー特殊マスク</li>
                                    <li>お仕上げ</li>
                                </ul>
                            </div>
                        </div>

                        <div class="couse-card">
                            <div class="card-img">
                                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/facial-two.png"
                                    alt="敏感・乾燥">
                            </div>

                            <div class="card-text">
                                <div class="card-tittle">
                                    透明美白コース
                                </div>
                                <p class="card-intror">
                                    くすみ解消！明るい素肌へ導く美白ケアコースです。特にシミ・くすみでお悩みの方はマッサージもおすすめです。デコルテ&フェイスのマッサージでメラニンの排泄を促します。
                                </p>
                                <div class="card-flow-title">◎ コースの流れ</div>
                                <ul class="card-flow-list">
                                    <li>クレンジング</li>
                                    <li>酵素泡洗顔</li>
                                    <li>W（ダブル）ホワイティーパック</li>
                                    <li>お仕上げ</li>
                                </ul>
                            </div>
                        </div>

                        <div class="couse-card">
                            <div class="card-img">
                                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/facial-three.png"
                                    alt="敏感・乾燥">
                            </div>

                            <div class="card-text">
                                <div class="card-tittle">
                                    クリーンアップコース
                                </div>
                                <p class="card-intror">
                                    酸化皮脂や毛穴の汚れをスッキリ！ニキビケアも行います。
                                    ご自宅で出来ないお肌汚れはプロにお任せ下さい。陶器肌を目指します。
                                </p>
                                <div class="card-flow-title">◎ コースの流れ</div>
                                <ul class="card-flow-list">
                                    <li>クレンジング</li>
                                    <li>酵素泡洗顔</li>
                                    <li>毛穴汚れ吸着保湿パック</li>
                                    <li>お仕上げ</li>
                                </ul>
                            </div>
                        </div>

                        <div class="couse-card">
                            <div class="card-img">
                                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/facial-four.png"
                                    alt="敏感・乾燥">
                            </div>

                            <div class="card-text">
                                <div class="card-tittle">
                                    エイジングケアコース
                                </div>
                                <p class="card-intror">
                                    酸化皮脂や毛穴の汚れをスッキリ！ニキビケアも行います。
                                    ご自宅で出来ないお肌汚れはプロにお任せ下さい。陶器肌を目指します。
                                </p>
                                <div class="card-flow-title">◎ コースの流れ</div>
                                <ul class="card-flow-list">
                                    <li>クレンジング</li>
                                    <li>潤いピール</li>
                                    <li>幹細胞ホットパック</li>
                                    <li>お仕上げ</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="comparison-section">
                        <div class="comparison-title">価格表</div>
                        <div class="comparison-box">
                            <div class="price-box">
                                <table>
                                    <tbody>
                                        <tr>
                                            <th>各お悩み別フェイシャルコース</th>
                                            <td class="price">
                                                6,000円
                                                <span class="tax">(税込6,600円)</span>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ─── EMS美顔鍼フェイシャル ─────────────────────────────── -->
                <div class="menu" data-aos="fade-up">
                    <div class="service-methods">
                        <div class="method-header">
                            <h3>EMS美顔鍼フェイシャル</h3>
                        </div>
                    </div>
                    <div class="service-content">
                        <div class="service-pic">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/facial-five.png"
                                alt="EMS美顔鍼フェイシャル">
                        </div>
                        <div class="service-text">
                            電気信号で筋肉を刺激し、凝り固まった筋肉をほぐして血行を促進。
                            筋肉の疲れやコリを解消します。
                        </div>
                    </div>
                    <div class="comparison-section">
                        <div class="comparison-title">価格表</div>
                        <div class="comparison-box">
                            <div class="price-box">
                                <table>
                                    <tbody>
                                        <tr>
                                            <th>上顔・中顔・下顔</th>
                                            <td class="price">
                                                各9,000円
                                                <span class="tax">(税込9,900円)</span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>全顔セット</th>
                                            <td class="price">
                                                20,000円
                                                <span class="tax">(税込22,000円)</span>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- ─── ハイドロフェイシャル ─────────────────────────────── -->
                <div class="menu" data-aos="fade-up">
                    <div class="service-methods">
                        <div class="method-header">
                            <h3>ハイドロフェイシャル</h3>
                        </div>
                    </div>
                    <div class="service-content">
                        <div class="service-pic">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/facial-six.png"
                                alt="ハイドロフェイシャル">
                        </div>
                        <div class="service-text">
                            超音波振動で、クレンジングでは落とせないメイク汚れや古い角質、毛穴の汚れをしっかり除去。毎秒25,000〜28,000回の振動でお肌をすっきり。
                        </div>
                    </div>
                    <div class="comparison-section">
                        <div class="comparison-title">価格表</div>
                        <div class="comparison-box">
                            <div class="price-box">
                                <table>
                                    <tbody>
                                        <tr>
                                            <th>J-PELL</th>
                                            <td class="price">
                                                4,000円
                                                <span class="tax">(税込4,400円)</span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>ハイドロフェイシャル</th>
                                            <td class="price">
                                                5,000円
                                                <span class="tax">(税込5,500円)</span>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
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