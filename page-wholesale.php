<?php

/**
 * 卸販売
 */
?>

<?php get_header(); ?>

<?php get_template_part('components/Breadcrumbs'); ?>

<main class="main">
  <?php
  get_template_part('components/PageHero', null, [
    'title' => get_the_title(),
    'is_archive' => true,
  ]);
  ?>

  <section class="wholesale-about">
    <div class="wholesale-about__inner">
      <?php
      get_template_part('components/Heading', null, [
        // 'tag'   => 'h3',  
        // 'type'  => 'h3',
        'text'  => '私達の想い',
        'class' => '',
      ]);
      ?>
      <p class="wholesale-about__description">
        虎彦では、単に”モノ”としてお菓子をお届けするのではなく、その時間に寄り添う価値を大切に
        しています。形として残るものではなく、その場で味わっていただくことで生まれる幸福感、そ
        してそのひとときが記憶として心に残ることこそが、私たちの目指すお菓子づくりです。<br><br>
        企業様の周年行事や記念の場においても、お菓子を通してその瞬間の空気や想いを共有し、参加
        された皆様の記憶に残る体験をご提供したいと考えております。「あの時のお菓子、美味しかっ
        たね」と思い出していただけるような、記憶に残る価値づくりを大切にしながら、ひとつひとつ
        丁寧にお作りしております。
      </p>
    </div>
  </section>

  <!-- こだわり製法 -->
  <section class="wholesale-pride">
    <div class="wholesale-pride__inner">
      <?php
      get_template_part('components/Heading', null, [
        // 'tag'   => 'h2',  
        // 'type'  => 'h2',
        'text'  => '法人様向けお取引のご案内<br class="sp-only">（卸販売・OEM<br class="sp-only">・大口注文について）',
        'class' => 'wholesale-pride__heading',
      ]);
      ?>

      <ol class="wholesale-pride__body">
        <li class="wholesale-pride-item">
          <figure class="wholesale-pride-item__img">
            <img loading="lazy" decoding="async" src="<?php echo get_template_directory_uri(); ?>/assets/images/p-wholesale/wholesalePride01.jpg" alt="" width="266" height="266">
          </figure>
          <div class="wholesale-pride-item__body">
            <p class="wholesale-pride-item__number">01 <br class="sp-only">卸販売について</p>
            <p class="wholesale-pride-item__description">
              全国各地のスーパー様、百貨店様、デパート、専門店様など、多くの企業様に向けた卸販売を行っております。定番商品である和菓子をはじめ、季節ごとの限定商品や催事向け商品など、売り場に合わせた商品展開が可能です。<br>
              当社の商品は、素材の持ち味を活かしたやさしい甘さと、どなたにも親しみやすい味わいが特長で、幅広い年齢層のお客様にご支持いただいております。個包装の商品も多く、陳列や販売がしやすい点もご好評いただいております。<br>
              また、催事販売やフェア、季節イベントに合わせた商品提案も行っており、「売れる売場づくり」を意識したサポートも可能です。販売数量や納品スケジュールについても柔軟に対応いたしますので、初めてのお取引でも安心してご相談ください。<br>
              ※商品一覧やイメージは下記写真をご参照ください。
            </p>
          </div>
        </li>

        <li class="wholesale-pride-item">
          <figure class="wholesale-pride-item__img">
            <img loading="lazy" decoding="async" src="<?php echo get_template_directory_uri(); ?>/assets/images/p-wholesale/wholesalePride02.jpg" alt="" width="266" height="266">
          </figure>
          <div class="wholesale-pride-item__body">
            <p class="wholesale-pride-item__number">02 <br class="sp-only">OEM製造について<br class="sp-only">（どら焼き・羊羹を中心に）</p>
            <p class="wholesale-pride-item__description">
              虎企業様・団体様のオリジナル商品開発として、OEM製造を積極的に行っております。特に、どら焼き・羊羹に関しては、これまでの豊富な実績とノウハウを活かし、多様なご要望に対応可能です。<br>
              単なる製造にとどまらず、企業様の想いやブランドイメージを形にする“企画提案型OEM”を強みとしており、周年記念や創立記念、社内イベント、ノベルティなど、さまざまな用途に応じた商品づくりを行っております。<br>
              例）<br><br>
              ・オリジナルロゴ入りどら焼き（焼印対応 ※焼印費用：デザインにより3～5万円程度）<br>
              ・企業カラーやコンセプトに合わせたパッケージデザイン<br>
              ・記念品・ノベルティ・地域限定商品としての企画開発<br>
              ・原材料や味のカスタマイズ<br><br>
              など、企画段階から製造・納品まで一貫してサポートいたします。<br>
              さらに、用途に応じた特製掛け紙（オリジナル熨斗）の作成にも対応しており、企業名や記念ロゴ、メッセージを入れた特別仕様でのご提供が可能です。受け取られた方の印象に残る、唯一無二の贈り物としてご活用いただけます。<br>
              虎彦では、モノを残すのではなく、お菓子を通してその場で味わう幸福感と、行事のひとときが記憶として心に残る価値を大切にしています。「あの時のお菓子が印象に残っている」と思い出していただけるような商品づくりを目指し、一つひとつ丁寧にお作りしております。<br>
              「他にはないオリジナル商品を作りたい」「企業としての想いを形にしたい」といったご要望に対し、菓子製造のプロとして最適なご提案をさせていただきます。小ロットからのご相談も可能ですので、まずはお気軽にお問い合わせください。
            </p>
          </div>
        </li>

        <li class="wholesale-pride-item">
          <figure class="wholesale-pride-item__img">
            <img loading="lazy" decoding="async" src="<?php echo get_template_directory_uri(); ?>/assets/images/p-wholesale/wholesalePride03.jpg" alt="" width="266" height="266">
          </figure>
          <div class="wholesale-pride-item__body">
            <p class="wholesale-pride-item__number">03 <br class="sp-only">企業様でのご利用（福利厚生・贈答・大口注文）</p>
            <p class="wholesale-pride-item__description">
              虎彦のお菓子は、企業様のさまざまなシーンでもご利用いただいております。<br><br>
              ・社員様向けの福利厚生（おやつ・休憩時間のお菓子）<br>
              ・来客時のお茶菓子<br>
              ・周年記念や社内イベントでの配布<br>
              ・御中元・御歳暮などの季節の贈答品<br>
              ・取引先様へのご挨拶・手土産<br>
              ・会葬御礼や記念品などの大口注文<br><br>
              個包装で配布しやすく、日持ちにも配慮した商品が多いため、企業様でのご利用にも適しております。また、用途に応じた詰め合わせやご予算に応じたご提案も可能です。<br>
              熨斗（のし）や包装につきましても、用途に応じた表書き・名入れに対応しておりますので、フォーマルな場面でも安心してご利用いただけます。<br>
            </p>
          </div>
        </li>
      </ol>

    </div>
    <img class="wholesale-pride__decoration" loading="lazy" decoding="async" src="<?php echo get_template_directory_uri(); ?>/assets/images/top/eventTora.png" alt="" width="403" height="415">
  </section>

  <!-- 虎彦の強み -->
  <!-- <section class="wholesale-strengths">
    <div class="wholesale-strengths__inner">
      <?php
      get_template_part('components/Heading', null, [
        'tag'   => 'h2',
        'type'  => 'h2',
        'text'  => '虎彦の強み',
        'class' => 'wholesale-strengths__heading',
      ]);
      ?>

      <ul class="wholesale-strengths__body">
        <li class="wholesale-strengths-item">
          <figure class="wholesale-strengths-item__img">
            <img loading="lazy" decoding="async" src="<?php echo get_template_directory_uri(); ?>/assets/images/p-wholesale/wholesaleStrengths01.png" alt="" width="330" height="206">
          </figure>
          <h3 class="wholesale-strengths-item__heading">
            強みに関するテキスト
          </h3>
          <p class="wholesale-strengths-item__description">
            商品の説明が入ります。商品の説明が入ります。商品の説明が入ります。商品の説明が入ります。商品の説明が入ります。商品の説明が入ります。商品の説明が入ります。商品の説明が入ります。商品の説明が入ります。商品の説明が入ります。商品の説明が入ります。
          </p>
        </li>


        <li class="wholesale-strengths-item">
          <figure class="wholesale-strengths-item__img">
            <img loading="lazy" decoding="async" src="<?php echo get_template_directory_uri(); ?>/assets/images/p-wholesale/wholesaleStrengths02.png" alt="" width="330" height="206">
          </figure>
          <h3 class="wholesale-strengths-item__heading">
            強みに関するテキスト
          </h3>
          <p class="wholesale-strengths-item__description">
            商品の説明が入ります。商品の説明が入ります。商品の説明が入ります。商品の説明が入ります。商品の説明が入ります。商品の説明が入ります。商品の説明が入ります。商品の説明が入ります。商品の説明が入ります。商品の説明が入ります。商品の説明が入ります。
          </p>
        </li>


        <li class="wholesale-strengths-item">
          <figure class="wholesale-strengths-item__img">
            <img loading="lazy" decoding="async" src="<?php echo get_template_directory_uri(); ?>/assets/images/p-wholesale/wholesaleStrengths03.png" alt="" width="330" height="206">
          </figure>
          <h3 class="wholesale-strengths-item__heading">
            強みに関するテキスト
          </h3>
          <p class="wholesale-strengths-item__description">
            商品の説明が入ります。商品の説明が入ります。商品の説明が入ります。商品の説明が入ります。商品の説明が入ります。商品の説明が入ります。商品の説明が入ります。商品の説明が入ります。商品の説明が入ります。商品の説明が入ります。商品の説明が入ります。
          </p>
        </li>

      </ul>
    </div>
  </section> -->

  <!-- 原材料についてコンポーネント -->
  <div class="wholesale-bg-paper">
    <?php get_template_part('components/AboutMaterial'); ?>
  </div>

  <!-- 取扱商品について -->
  <?php
  $page_posts  = get_field('page_slider_posts');
  $show_price  = get_field('page_slider_show_price');
  $page_slides = build_slider_data($page_posts, $show_price);
  ?>

  <?php if (!empty($page_slides)) : ?>
    <section class="wholesale-product">
      <div class="wholesale-product__inner">
        <?php
        get_template_part('components/Heading', null, [
          'tag'   => 'h2',
          'type'  => 'h2',
          'text'  => '取扱商品について',
          'class' => 'wholesale-product__heading',
        ]);
        ?>

        <div class="wholesale-product__body">
          <?php
          get_template_part('components/ProductSlider', null, [
            'slides' => $page_slides,
            'class'  => 'top-shop-slider',
            'type'   => 'triple',
          ]);
          ?>
        </div>
      </div>
    </section>
  <?php endif; ?>

  <!-- お問い合わせはこちらから -->
  <section class="contact-section">
    <div class="contact-section__inner">
      <?php
      get_template_part('components/Heading', null, [
        'tag'   => 'h2',
        'type'  => 'h1',
        'text'  => 'お問い合わせは<br class="sp-only">こちらから',
        'class' => 'contact-section__heading',
      ]);
      ?>
      <p class="contact-section__description">
        卸販売・OEM製造・大口注文に関するご相談は、下記お問い合わせフォームより承っております。<br>
        内容を確認後、担当者よりご連絡させていただきます。<br>
        虎彦では、お取引の規模に関わらず、一つひとつのご相談に丁寧に向き合うことを大切にしております。<br>
        「まずは話を聞いてみたい」「こんな商品は作れるだろうか」といった段階でも構いません。<br>
        貴社の目的やご要望に寄り添いながら、最適なご提案をさせていただきます。<br>
        担当：営業部長　吉弘和泉<br>
        ※通常、1〜3営業日以内にご返信いたします。
      </p>
      <?php get_template_part('components/GradationButton', null, [
        'text' => '法人向けお問い合わせ',
        'url'  => '/contact-company',
        'class' => 'contact-section__button'
      ]);
      ?>

    </div>
  </section>
</main>

<?php get_footer(); ?>