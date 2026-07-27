<?php
/**
 * 原材料セクション（固定データ版）
 */

// 固定データ（左右で分割）
$section_id = $args['id'] ?? '';
$materials_1 = [
  [
    'img' => get_template_directory_uri() . '/assets/images/AboutMaterial/aboutMaterial1.png',
    'title' => '小豆',
    'description' => '北海道十勝の寒暖差の大きな気候で育った「エリモ種」の中でも上品な風味と柔らかさを最大限に生かし、「コク・色・香り」を併せ持つ最高級の小豆・銘柄「雅ミヤビ」を永年使用しています。
',
    'link' => [
      'url' => '/anko',
      'text' => 'あんこを知る',
    ],
  ],
  [
    'img' => get_template_directory_uri() . '/assets/images/AboutMaterial/aboutMaterial3.png',
    'title' => '小麦粉',
    'description' => '小麦粉は「チクゴイズミ」など、全て九州産の小麦粉を使用しています。',
  ],
  // [
  //   'img' => get_template_directory_uri() . '/assets/images/AboutMaterial/aboutMaterial5.png',
  //   'title' => 'もち米',
  //   'description' => '延岡産農薬不使用のもち米と九州産もち米を使用。',
  // ],
  [
    'img' => get_template_directory_uri() . '/assets/images/AboutMaterial/aboutMaterial7.png',
    'title' => '生クリーム',
    'description' => '九州産の生乳を原料に、宮崎県と熊本県の乳業メーカーで製造した乳脂肪４５％の生クリームをほど良くブレンドして使用しています。
',
  ],

  [
    'img' => get_template_directory_uri() . '/assets/images/AboutMaterial/aboutMaterial4.png',
    'title' => '米粉',
    'description' => '破れ饅頭の皮に使う米粉は「高千穂産」の米粉を、その他のさまざまな米粉は、鹿児島県のメーカーで九州米を原料に作られた米粉を使用しています。
',
  ],
  // [
  //   'img' => get_template_directory_uri() . '/assets/images/AboutMaterial/aboutMaterial9.png',
  //   'title' => 'ココアパウダー',
  //   'description' => 'オランダ・バンホーテン社のココアとスイス・マックスフェルクリン社のココア使用。',
  // ],
];

$materials_2 = [
  // [
  //   'img' => get_template_directory_uri() . '/assets/images/AboutMaterial/aboutMaterial2.png',
  //   'title' => '砂糖',
  //   'description' => '常時12種類の砂糖を使い分けています。<br>（上白糖・グラニュー糖2種・白双糖（しろざらとう）・三温糖・きび糖・粉糖2種・フロストシュガー・きび糖・黒糖・和三盆糖・液糖）',
  // ],
//   [
//     'img' => get_template_directory_uri() . '/assets/images/AboutMaterial/aboutMaterial4.png',
//     'title' => '米粉',
//     'description' => '破れ饅頭の皮に使う米粉は「高千穂産」の米粉を、その他のさまざまな米粉は、鹿児島県のメーカーで九州米を原料に作られた米粉を使用しています。
// ',
//   ],
  // [
  //   'img' => get_template_directory_uri() . '/assets/images/AboutMaterial/aboutMaterial6.png',
  //   'title' => '山芋',
  //   'description' => '鹿児島県産丸芋使用',
  // ],
  // [
  //   'img' => get_template_directory_uri() . '/assets/images/AboutMaterial/aboutMaterial8.png',
  //   'title' => 'チョコレート',
  //   'description' => 'スイス・マックスフェルクリン社のクーベルチュールと、ベルギー・ベルコラーデ社のクーベルチュールを使用。',
  // ],虎彦が使い分ける甘味素材

[
    'img' => get_template_directory_uri() . '/assets/images/AboutMaterial/aboutMaterial11.jpg',
    'title' => '使い分ける甘味料<br>①砂糖（ショ糖系）',
    'description' => '上白糖・グラニュー糖（2種）・白双糖・三温糖・きび糖<br>
                      粉糖（2種）・フロストシュガー・黒糖・和三盆糖<br>
                      ※すべて主成分はショ糖<br>',
  ],
[
    'img' => get_template_directory_uri() . '/assets/images/AboutMaterial/aboutMaterial12.jpg',
    'title' => '使い分ける甘味料<br>②糖類（砂糖以外の糖質）',
    'description' => 'トレハロース・蜂蜜・米飴・水飴・液糖<br>
                      ※甘味だけでなく<br>
                      保湿・結晶防止・食感調整などに使用<br><br>',
  ],
[
    'img' => get_template_directory_uri() . '/assets/images/AboutMaterial/aboutMaterial13.jpg',
    'title' => '使い分ける甘味料<br>③機能性甘味料',
    'description' => '（低糖質・高甘味度）<br>
                      アルロース・エリスリトール・羅漢果抽出物<br>
                      ※主に低糖質菓子用<br>',
  ],
  
  [
    'img' => get_template_directory_uri() . '/assets/images/AboutMaterial/aboutMaterial2.png',
    'title' => '虎彦が甘味を使い分ける理由',
    'description' => '— 甘さにも個性があります —<br>
                      和菓子づくりにおいて、甘味は単に「甘くするための材料」ではありません。<br>
                      甘さの質、コク、余韻、口どけ。それらすべてが、甘味素材によって変わります。<br>
                      虎彦では、お菓子の個性に合わせてさまざまな甘味素材を使い分けています。<br>
                      たとえば、すっきりとした甘さが必要なときにはグラニュー糖。<br>
                      コクとやわらかな余韻を持たせたいときにはきび糖や三温糖。<br>
                      上品な和菓子には繊細な甘さの和三盆糖。<br>
                      さらに、食感や保存性を整えるために、トレハロースや水飴、米飴、蜂蜜なども用います。<br>
                      そして虎彦では、時代の要請にも応えるため、アルロースやエリスリトール、羅漢果などの<br>
                      機能性甘味料も取り入れています。<br>
                      これは「低糖質のお菓子」など、健康に配慮したお菓子づくりのためです。<br>
                      同じ甘さでも、素材が変わればお菓子の表情は大きく変わります。<br>
                      甘味を選ぶことは、味の設計をすること。<br>
                      それは、料理人が調味料を選ぶことと同じく、菓子職人の大切な仕事です。<br>
                      虎彦ではこれからも、素材一つひとつの個性を見極めながら、<br>
                      お菓子にふさわしい甘味を選び続けてまいります。<br>
                      甘さの奥にある、小さな職人のこだわりを感じていただけましたら幸いです。<br>
                      ',
  ],
];
?>

<section class="about-material" <?php echo $section_id ? 'id="' . esc_attr($section_id) . '"' : ''; ?>>
  <div class="about-material__inner">

    <?php 
    get_template_part('components/Heading', null, [
      'text'   => '原材料へのこだわり',
      'type'   => 'h2',
      'class'  => 'about-material__heading',
    ]);
    ?>

    <div class="about-material__list-wrap">
      <?php
      $material_groups = [
        $materials_1,
        $materials_2,
      ];

      foreach ($material_groups as $materials) : ?>
        <ul class="about-material__list">
          <?php foreach ($materials as $item) : 
            $img = $item['img'] ?? '';
            $title = $item['title'] ?? '';
            $description = $item['description'] ?? '';
            $link = $item['link'] ?? [];
          ?>
            <li class="material-list-item">
              <?php if ($img) : ?>
                <figure class="material-list-item__img">
                  <img 
                    loading="lazy" 
                    decoding="async"
                    src="<?php echo esc_url($img); ?>" 
                    alt="<?php echo esc_attr($title); ?>" 
                    width="160" 
                    height="160"
                  >
                </figure>
              <?php endif; ?>

              <div class="material-list-item__body">
                <?php 
                if ($title) {
                  get_template_part('components/Heading', null, [
                    'tag'  => 'h3',
                    'type' => 'h3',
                    'text' => $title,
                    'class'=> 'material-list-item__heading',
                  ]);
                }
                ?>

                <?php if ($description) : ?>
                  <p class="material-list-item__description">
                    <?php echo wp_kses_post($description); ?>
                  </p>
                <?php endif; ?>

                <?php if (!empty($link['url'])) : ?>
                  <a class="material-list-item__link" href="<?php echo home_url($link['url']); ?>">
                    <?php echo esc_html($link['text'] ?? ''); ?>
                  </a>
                <?php endif; ?>
              </div>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php endforeach; ?>
    </div>

  </div>
</section>
