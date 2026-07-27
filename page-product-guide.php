<?php
/**
 * 商品について
 */
?>

<?php get_header(); ?>

<?php
// カスタムフィールド読み込み
 $description = get_field('product_guide_slider_description');
?>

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
            'class' => 'product-guide-about__header',
        ]); 
        ?>
        <div class="product-guide-about__list">
            <?php
            // 表示するページIDを判定
            if (is_front_page()) {
                $target_id = get_option('page_on_front'); // TOPページ
            } elseif (is_page('product-guide')) {
                $target_id = get_the_ID(); // product-guideページ
            } else {
                return; // 対象外ページなら処理しない
            }

            // カスタムフィールド取得
            $rows = get_field('pcs_sort', $target_id);

            if ($rows) {
                foreach ($rows as $row) {

                    // 表示OFFのものはスキップ
                    if (empty($row['enabled'])) continue;

                    $slug = $row['slug'];
                    if (!$slug) continue;

                    // ターム取得
                    $term = get_term_by('slug', $slug, 'product_category');
                    if (!$term || is_wp_error($term)) continue;
                    $term_id = $term->term_id;

                    // タイトル ACF優先
                    $custom_title = get_field('product_category_card_title', 'product_category_' . $term_id);
                    $title = $custom_title ?: $term->name;

                    // 説明
                    $text = wp_kses_post(term_description($term_id, 'product_category'));

                    // 画像
                    $field = get_field('product_category_img', 'product_category_' . $term_id);
                    $img = '';
                    if ($field) {
                        if (is_array($field) && !empty($field['url'])) {
                            $img = $field['url'];
                        } elseif (is_numeric($field)) {
                            $img = wp_get_attachment_url($field);
                        } elseif (is_string($field)) {
                            $img = $field;
                        }
                    }

                    // URL
                    $url = get_term_link($term);
                    if (is_wp_error($url)) $url = '#';

                    // カード読み込み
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
            }
            ?>
        </div>
    </div>
  </section>

    <?php
    $page_posts = get_field('page_slider_posts');
    $show_price = get_field('page_slider_show_price');
    $page_slides = build_slider_data($page_posts, $show_price);
    ?>

    <?php if (!empty($page_slides)) : ?>
    <section class="product-guide-limited">
    <div class="product-guide-limited__inner">
        
        <div class="product-guide-limited__body">
            <?php 
            get_template_part('components/Heading', null, [
                'text'  => '限定商品や季節の商品',
                'class' => '',
            ]); 
            ?>

            <?php if (!empty($description)) : ?>
            <p class="product-guide-limited__description">
                <?php echo nl2br(esc_html($description)); ?>
            </p>
            <?php endif; ?>
        </div>

        <div class="product-guide-limited__slider">
            <?php
            get_template_part('components/ProductSlider', null, [
                'slides' => $page_slides,
                'class' => '',
            ]);
            ?>
        </div>

    </div>
    </section>
    <?php endif; ?>
</main>

<?php get_footer();?>
