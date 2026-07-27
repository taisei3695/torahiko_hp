<?php
/**
 * インデックスページ(商品について)
 * 説明：
 * productというカスタム投稿タイプがあるため
 * URLにこのproductスラッグを入れると一覧を表示しようとするが今回作っていないため
 * 404にはならずインデックステーマが使用される、そのため意味として近いproduct-guideのテーマを使用
 */
?>

<?php get_header(); ?>

<?php get_template_part('components/Breadcrumbs'); ?>

<main class="main">
  <?php
  get_template_part('components/PageHero', null, [
    'title' => '商品について',
    // 'is_archive' => true,
  ]);
  ?>
  
  <section class="product-guide-about">
    <div class="product-guide-about__inner">
        <?php 
        get_template_part('components/Heading', null, [
            // 'tag'   => 'h2',  
            // 'type'  => 'h2',
            'text'  => '商品について',
        ]); 
        ?>
        <div class="product-guide-about__list">
            <?php
            // 表示したいカテゴリの「スラッグ」を並べる
            $target_slugs = [
                'dorayaki',
                'yabure-manju',
                'yokan',
                'ayuyanamochi',
                'cheesemanju',
                'monak',
                'busse',
                'lowcarb',
            ];

            foreach ($target_slugs as $slug) {

                // スラッグからタームを取得
                $term = get_term_by('slug', $slug, 'product_category');
                if (!$term || is_wp_error($term)) continue;

                $term_id = $term->term_id;

                // タイトル ACFフィールドを優先
                $custom_title = get_field('product_category_card_title', 'product_category_' . $term_id);
                $title = $custom_title ?: $term->name;

                // 説明（HTML含むため wp_kses_post 推奨）
                $text = wp_kses_post(term_description($term_id, 'product_category'));

                // ACF画像フィールド (product_category_img)
                $field = get_field('product_category_img', 'product_category_' . $term_id);
                $img = '';

                if ($field) {
                    if (is_array($field) && !empty($field['url'])) {
                        // ACFの返り値が配列
                        $img = $field['url'];
                    } elseif (is_numeric($field)) {
                        // ACFの返り値が画像ID
                        $img = wp_get_attachment_url($field);
                    } elseif (is_string($field)) {
                        // 返り値がURL文字列
                        $img = $field;
                    }
                }

                // カテゴリ一覧ページのURL
                $url = get_term_link($term);
                if (is_wp_error($url)) $url = '#';

                // カードテンプレート読み込み（元コードのまま）
                get_template_part('components/ProductCard', null, [
                    'img'   => $img,
                    'alt'   => $title,
                    'tag'   => 'h3',
                    'title' => $title,
                    'text'  => $text,
                    'url'   => $url,
                    'class' => 'product-guide-about__list-item',
                ]);
            }
            ?>
        </div>
    </div>
  </section>

  <section class="product-guide-limited">
    <div class="product-guide-limited__inner">
      
      <div class="product-guide-limited__body">
          <?php 
          get_template_part('components/Heading', null, [
              // 'tag'   => 'h3',  
              // 'type'  => 'h3',
              'text'  => '虎彦の歴史',
              'class' => '',
          ]); 
          ?>
        <p class="product-guide-limited__description">
          テキストが入ります。テキストが入ります。テキストが入ります。テキストが入ります。テキストが入ります。テキストが入ります。テキストが入ります。テキストが入ります。テキストが入ります。テキストが入ります。テキストが入ります。
        </p>
      </div>

      <div class="product-limited__slider">
        <?php
        $dummy_slides = [
            [
                'title' => '商品名が入ります。商品名が入ります。商品名が入ります。',
                // 'price' => '3240円',
                'img'   => get_template_directory_uri() . '/assets/images/top/dummyShopTop1.png',
                'url'   => '#',
            ],
            [
                'title' => '商品名が入ります。商品名が入ります。商品名が入ります。',
                // 'price' => '3240円',
                'img'   => get_template_directory_uri() . '/assets/images/top/dummyShopTop2.png',
                'url'   => '#',
            ],
            [
                'title' => '商品名が入ります。商品名が入ります。商品名が入ります。',
                // 'price' => '3240円',
                'img'   => get_template_directory_uri() . '/assets/images/top/dummyShopTop3.png',
                'url'   => '#',
            ],
            [
                'title' => '商品名が入ります。商品名が入ります。商品名が入ります。',
                // 'price' => '3240円',
                'img'   => get_template_directory_uri() . '/assets/images/top/dummyShopTop4.png',
                'url'   => '#',
            ],

            [
                'title' => '商品名が入ります。商品名が入ります。商品名が入ります。',
                // 'price' => '3240円',
                'img'   => get_template_directory_uri() . '/assets/images/top/dummyShopTop5.png',
                'url'   => '#',
            ],
            [
                'title' => '商品名が入ります。商品名が入ります。商品名が入ります。',
                // 'price' => '3240円',
                'img'   => get_template_directory_uri() . '/assets/images/top/dummyShopTop6.png',
                'url'   => '#',
            ],
            [
                'title' => '商品名が入ります。商品名が入ります。商品名が入ります。',
                // 'price' => '3240円',
                'img'   => get_template_directory_uri() . '/assets/images/top/dummyShopTop7.png',
                'url'   => '#',
            ],
            [
                'title' => '商品名が入ります。商品名が入ります。商品名が入ります。',
                // 'price' => '3240円',
                'img'   => get_template_directory_uri() . '/assets/images/top/dummyShopTop8.png',
                'url'   => '#',
            ],
        ];
        get_template_part('components/ProductSlider', null, [
            'slides' => $dummy_slides,
            'class' => 'top-shop-slider',
        ]);
        ?>
      </div>

    </div>
  </section>
</main>

<?php get_footer();?>
