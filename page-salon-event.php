<?php
/**
 * サロン・イベントについて
 */

$title = get_the_title();
// 「・」で分割して改行したい場合
$title = str_replace('・', '・<br class="sp-only">', $title);
?>

<?php get_header(); ?>

<?php get_template_part('components/Breadcrumbs'); ?>

<main class="main">
    <?php
      get_template_part('components/PageHero', null, [
          'title' => $title,
      ]);
      ?>

  <div class="salon">
    <div class="salon__inner">
      <div class="salon__content">
        <figure class="salon__img">
          <img loading="lazy" decoding="async" src="<?php echo get_template_directory_uri(); ?>/assets/images/p-salon-event/salon1.jpg" alt="" width="880" height="320">
        </figure>
        <p class="salon__description">
          <!-- 虎彦・延岡幸町本店では、店内に「虎彦サロン」を開設しています。<br>
          さまざまなアートや工芸・手芸品の展示や、音楽コンサートを行っております。<br>
          展示スペースのご利用は無料です。 -->
          2006年に本店を大規模改装した際、店の奥のスペースをギャラリーサロンにしてコーヒー・紅茶・緑茶などはお接待で、ゆっくりと
          憩いのひとときを過ごしてもらおうと「虎屋サロン　現虎彦サロン」を作りました。
        </p>

        <?php get_template_part('components/GradationButton', null, [
        'text' => 'お問合せ',
        'url'  => '/contact',
        'class' => 'salon__br-button',
        ]); ?>

      </div>

      <div class="salon__content">
        <figure class="salon__img salon__img--sp-square">
          <img loading="lazy" decoding="async" src="<?php echo get_template_directory_uri(); ?>/assets/images/p-salon-event/salon2.jpg" alt="" width="880" height="320">
        </figure>
        <p class="salon__description">
        <!-- 虎彦サロンには、コーヒー、紅茶、緑茶などのお飲み物をご用意しております（無料）。<br>
        テーブル席にて、お買い求めいただいたお菓子をお召し上がりいただけます。芸術、音楽などの文化との触れ合いを、虎彦のお菓子とおいしいお茶と共にお楽しみください。 -->
        ギャラリーは、2週間毎に替わり、絵画・写真・陶芸・手芸・など多種多彩な創作活動をしている方たちの作品発表の場となっています。<br>
        使用料は無料です。当店で作者作品の紹介ポップを作成、提供します。広報は当店のSNS発信の外、地元ケーブルテレビの「ワイワイTV」と「夕刊デイリー新聞社」が毎回取材に来てくれます。
        </p>
        
      </div>

      <div class="salon__content">
        <figure class="salon__img salon__img--sp-square">
          <img loading="lazy" decoding="async" src="<?php echo get_template_directory_uri(); ?>/assets/images/p-salon-event/salon3.jpg" alt="" width="880" height="320">
        </figure>
        <p class="salon__description">
        <!-- 虎彦サロンに描かれている「見上げる壁画」は、宮崎市在住の彫刻家・奥村洋一氏の作です。<br>
        2003年10月、本店リニューアルオープンの時に第1作目を描き、その後度々描き変えて、現在は9作目を展示しています。この壁画に気づかないお客様が多く、見つけた方はビックリされます。 -->
        ★虎彦サロンでは、壁面を使った展示の外、演奏会や朗読・語りの会、落語の寄席、、、<br>など様々な「ライブ（閉店後19時以降）」のミニステージとしても活用されています。<br>
        <!-- ☆毎月11日は　イレブンJAZZ　【入鹿山悟デュオ・トリオ・カルテット】<br><br>
        19時～20時半頃　　チャージ1,000円<br><br>
        ☆春夏秋冬3か月に1回ずつ　『四季の泉』（本田　泉）のライブパフォーマンス<br>
       日にち未定　　チャージ1,000円<br><br> -->
        
        ※虎彦サロンでの展示会開催をご希望の方は、お気軽に本店へ
        お問い合わせください。

        </p>
        
      </div>
  
    </div>
  </div>
    <section class="event">
      <div  class="event__inner">
        <?php 
        get_template_part('components/Heading', null, [
            // 'tag'   => 'h2',  
            // 'type'  => 'h2',
            'text'  => 'イベント情報',
            'class' => 'event__heading',
        ]); 
        ?>
        <!-- イベント情報 -->
        <?php get_template_part('components/EventBlock'); ?>

        <?php get_template_part('components/BorderButton', null, [
        'text' => '一覧を見る',
        'url'  => '/event',
        'class' => 'event__bor-button'
        ]); 
        ?>

         <?php get_template_part('components/GradationButton', null, [
        'text' => 'お問合せ',
        'url'  =>'/contact',
            'class' => 'event__gr-button',
        ]); ?>

      </div>
    </section>
</main>

<?php get_footer();?>