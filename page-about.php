<?php
/**
 * 虎彦について
 */
?>

<?php get_header(); ?>

<?php
// ACF読み込み
 $image = get_field('about_message_image'); 
 ?>

<?php get_template_part('components/Breadcrumbs'); ?>

<main class="main">
  <?php
  get_template_part('components/PageHero', null, [
    'title' => get_the_title(),
    // 'is_archive' => true,
  ]);
  ?>
  
  <div class="about-us-bg-paper">
    <!-- セクション上セクション上詰める -->
    <section class="about-us">
      <div class="about-us__inner">
        <div class="about-us__body">
          <?php 
          get_template_part('components/Heading', null, [
              // 'tag'   => 'h2',  
              // 'type'  => 'h2',
              'text'  => '風の菓子『虎彦』は<br>
                          日向の国『虎屋』の<br class="sp-only">新しいブランドです',
              'class' => 'about-us__heading',
          ]); 
          ?>
          <p class="about-us__description">
            昭和24年7月、先代・上田忠彦（故人）が24歳で延岡市祇園中通りに和菓子屋「とらや」を創業。<br><br>
            名もなく信用なく人材もなく、無い無い尽くしの中、あったのは情熱だけでした。<br>
            初めは自店のお菓子だけでは品数が足りず、市内の菓子店から商品を分けてもらいながら販売していたそうです。<br><br>
            お客様に「また買っていただく」には、良いお菓子を作らねば、と気づき、品質を求めていったことで徐々にご指名が増えていったと聞いております。そこから弊社の社是は『品質と信用』になりました。<br><br>
            初めから信用があるのではなく、品質が信用を創っていくのですから、品質が信用に優先すると考えるものです。<br>
            私たちはいつも今使える最上の原材料を用い、丁寧なお菓子づくりを心掛けています。
          </p>
        </div>
        <figure class="about-us__img">
          <img loading="lazy" decoding="async" src="<?php echo get_template_directory_uri(); ?>/assets/images/top/topProduct1.png" alt="" width="700" height="502">
        </figure>
      <img class="about-us__decoration" loading="lazy" decoding="async" src="<?php echo get_template_directory_uri(); ?>/assets/images/top/topProductTora.png" alt="" width="317" height="268">
      </div>
    </section>

    <section id="about-history" class="about-history">
      <div class="about-history__inner">
        
        <div class="about-history__body">
          <?php 
          get_template_part('components/Heading', null, [
              'text'  => '虎彦の歴史',
              'class' => 'about-history__heading',
          ]); 
          ?>
          <p class="about-history__description">
            延岡には、全国各地がそうであるように、ここにしかない歴史や伝統文化、郷土の偉人、そして絶景のスポットがあります。<br>
            弊店は、これらをテーマの郷土銘菓を数多く作っています。それが弊店の第一の特徴だと思っています。<br>
            お菓子は人様から人様へと贈られることも多く、その都度郷土の光をお届けできるものと考えているからです。郷土愛から生まれた銘菓を、どうぞご賞味ください。
          </p>
        </div>

        <?php
          $page_posts = get_field('page_slider_posts');
          $show_price = get_field('page_slider_show_price');
          $page_slides = build_slider_data($page_posts, $show_price);
        ?>
        <?php if (!empty($page_slides)) : ?>
         <?php 
          get_template_part('components/Heading', null, [
              'text'  => 'おすすめ商品',
              'class' => 'about-history__recommendationーheading',
          ]); 
          ?>
        <div class="about-history__slider">
          <?php
          get_template_part('components/ProductSlider', null, [
              'slides' => $page_slides,
              'class' => 'top-shop-slider',
              'type'  => 'sp-column',
          ]);
          ?>
        </div>
        <?php endif; ?>

      </div>
    </section>
  </div>

  <section id="about-message" class="about-message">
    <div class="about-message__inner">
      <div class="about-message__body">
          <?php 
          get_template_part('components/Heading', null, [
              // 'tag'   => 'h3',  
              // 'type'  => 'h3',
              'text'  => '代表メッセージ',
              'class' => 'about-message__heading',
          ]); 
          ?>
        <p class="about-message__description">
          <!-- 経営理念は『必笑！』です。<br><br>
          これは、「起こったことは変えられない。<br>
          変えられるのは、その解釈だけだ。<br><br>
          “類は友を呼ぶ”のだから、起こったことは全て良いことだとまず断定、その後どう考えれば良いことになるのかを考え、どんな状況でも必ず前向きな1歩を踏み出そう」という店主の思考法から生まれたものです。<br><br>
          笑顔は幸福感の象徴ですから、『必笑！』は「安全で美しくおいしいお菓子づくりを通して、お客様の幸福と社員の幸福を求め続け、社業を発展させて豊かな郷土づくりに貢献する」という経営理念です。<br>
          虎彦は「あんこ命」の和菓子屋ですが、店主の上田耕市は昔洋菓子職人でした。<br><br> -->
          
          東京の世田谷区尾山台に「オーボンヴュータン」というフランス菓子店があります。<br>
          この店の前身は「河田菓子研究所」といって、埼玉県浦和市の郊外に「プティ・フール・セック（ひと口乾き菓子）とボンボン・オ・ショコラ（ひと粒ひと口のチョコレート）の製造卸売りの<br>
          菓子工房でした。私は河田勝彦シェフの下、ここでフランス焼き菓子とクーベルチュール<br>
          （カカオ成分35％以上の高品質チョコレート）を使った様々なチョコレート菓子を作っていました。<br>
          中でも、多種多彩なプティ・フール・セックは、クッキーとは原材料も製法も仕上がりも違う上質感あふれる小さなそれは美味しい焼き菓子です。<br><br>
          
          その後、河田シェフは東京尾山台に「AU BON VIEUX TEMPS オーボンヴュータン・古き良き時代」を開店し、私も開業メンバーの一人として主に乾き菓子・半乾き菓子を担当しよく働きました。<br>
          そして、28歳半ばで延岡へ帰郷、和菓子も洋菓子も両方製造販売している家業の「虎屋」へ入社。以後、製造・企画・営業・経営と業務のエリアを変えながら、現在代表者となっています。<br><br>
          
          河田シェフの下で覚えたフランス焼き菓子の心が生きているのが虎彦にいくつかあります。<br>
          一つは、売り切れNO.1の「リンゴキャラメルパイ」。<br>
          もう一つは、熱烈なファンの多い「日向(ひむか)のさざれ石」です。「シューコロン」3種（プレーン・抹茶・ショコラ）と「日向(ひむか)の国ブッセ」、「ガトーショコラ」、「焼き立てクッキー」にも河田シェフの教えが活きています。それは「独自の個性を主張するお菓子であれ」というものです。そのお菓子でなくては実現できない個性ある味わいをしっかりと伝える、ということでした。<br><br>
          
          虎彦は2024年4月、スイス人のショコラティエ（チョコレート職人）から直接指導を受け、自家製のチョコレートづくりを開始しました。<br>
          これまで長い間、ベルギー・スイス・フランスなど海外のメーカーで作られたクーベルチュール（カカオ成分35％以上）を使い、様々なチョコレート菓子を作っていました。<br>
          しかし、低糖質スイーツを手掛けるようになると、砂糖不使用で血糖に影響しない安心美味しいチョコレートは自分で作らなくては世に無いということが分ったからです。<br>
          チョコレートづくりには欠かせない「リファイナー」というチョコレートの粒度を整える磨砕機とその風味と粘度を整える「コンチングマシーン」を合体させた専用機械も揃えました。<br>
          以来、香料や乳化剤の入らない純粋ピュアなチョコレートを自家製造することができるようになり、お客様に好評をいただいております。<br>
        </p>
      </div>
        <?php if ($image) : ?>
        <figure class="about-message__img">
          <img
            loading="lazy"
            decoding="async"
            src="<?php echo esc_url($image['url']); ?>"
            alt="<?php echo esc_attr($image['alt']); ?>"
            width="700"
            height="502"
          >
        </figure>
        <?php endif; ?>
    </div>
    <img class="about-message__decoration" loading="lazy" decoding="async" src="<?php echo get_template_directory_uri(); ?>/assets/images/top/eventTora.png" alt="" width="403" height="415">
  </section>

  <!-- 企業情報ブロック -->
  <?php get_template_part('components/CompanyInfo', null, [
    'id' => 'company-info'
  ]); ?>
</main>

<?php get_footer();?>