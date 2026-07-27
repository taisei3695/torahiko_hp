<?php
/**
 * トップページ
 */
?>

<?php get_header(); ?>
<main class="main">
   <?php
    $front_id = get_option('page_on_front');
    $image_pairs = get_post_meta($front_id, 'custom_image_pairs', true);

    if (!empty($image_pairs) && is_array($image_pairs)) :
    ?>
    <div class="top-fv-slider">
        <!-- <h1 class="top-fv__heading">
            テストテキスト
        </h1> -->
        <div class="swiper top-fv-swiper">
        <div class="swiper-wrapper">
            <?php foreach ($image_pairs as $pair) :
            $pc_id = isset($pair['pc']) ? intval($pair['pc']) : 0;
            $sp_id = isset($pair['sp']) ? intval($pair['sp']) : 0;
            $pc_url = $pc_id ? wp_get_attachment_image_url($pc_id, 'full') : '';
            $sp_url = $sp_id ? wp_get_attachment_image_url($sp_id, 'full') : '';

            // 安全のため両方とも空ならスキップ
            if (!$pc_url && !$sp_url) continue;
            ?>
            <div class="swiper-slide">
                <picture>
                <?php if ($sp_url): ?>
                    <source srcset="<?php echo esc_url($sp_url); ?>" media="(max-width: 768px)">
                <?php endif; ?>
                <?php
                // SPがない場合はPC画像をモバイルでもそのまま使う
                $fallback_url = $pc_url ? $pc_url : $sp_url;
                ?>
                <img src="<?php echo esc_url($fallback_url); ?>" alt="FV画像" width="1440" height="760" loading="lazy">
                </picture>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="swiper-pagination"></div>
        </div>
    </div>
    <?php endif; ?>

     <?php
    $news_query = new WP_Query([
        'post_type'      => 'news',
        'posts_per_page' => 3,
        'orderby'        => 'date',
        'order'          => 'DESC',
    ]);

    if ( $news_query->have_posts() ) :
    ?>
    <section class="top-news">
        <div class="top-news__inner">
            <?php 
            get_template_part('components/Heading', null, [
                'text'  => 'お知らせ',
                'class' => 'top-news__heading',
            ]);
            ?>

            <div class="top-news__list">
            <?php
                while ($news_query->have_posts()) :
                    $news_query->the_post();

                    get_template_part('components/NewsListItem', null, [
                        'tag'       => 'h3',
                        'time'      => get_the_date('Y.m.d'),
                        'datetime'  => get_the_date('c'),
                        'title'     => get_the_title(),
                        'url'       => get_permalink(),
                    ]);
                endwhile;
                wp_reset_postdata();
            ?>
            </div>

            <?php 
            get_template_part('components/GradationButton', null, [
                'text'  => 'お知らせ一覧を見る',
                'url'   => '/news',
                'class' => 'top-news__button',
            ]);
            ?>
        </div>
    </section>
    <?php endif; ?>


    <div class="top-bg-paper">
        <?php
        // =========================================
        // ACF で選ばれた投稿を取得
        // =========================================
        $limited_post = get_field('limited_item');

        if ($limited_post): // ← 投稿が選ばれている場合だけ以下を出力
            $post_id = $limited_post->ID;

            // SP画像
            $img_sp = get_field('page_hero_img_sp', $post_id);

            // PCサムネイル
            $img_pc = get_the_post_thumbnail_url($post_id, 'full');

            // タイトル
            $title = get_the_title($post_id);

            // 説明文
            $description = wpautop(get_the_content(null, false, $limited_post));

            // ボタンURL
            $shop_url = get_field('product_page', $post_id);
        ?>

        <section class="top-limited-time">
            <div class="top-limited-time__inner">
                <div class="top-limited-time__content">
                    <div class="top-limited-time__body">
                        <div class="top-limited-time__info">

                            <?php 
                            get_template_part('components/InfoBox', null, [
                                'text'  => '期間限定商品',
                            ]);
                            ?>

                            <?php 
                            get_template_part('components/Heading', null, [
                                'text'  => esc_html($title),
                                'class' => 'top-limited-time__heading',
                            ]); 
                            ?>

                            <p class="top-limited-time__description">
                                <?php echo $description; ?>
                            </p>
                        </div>

                        <?php 
                        get_template_part('components/GradationButton', null, [
                            'text' => 'オンラインショップを見る',
                            'url'  => esc_url($shop_url),
                            'target_blank' => true
                        ]);
                        ?>
                    </div>
                </div>

                <picture class="top-limited-time__img">
                    <?php if ($img_sp): ?>
                        <source srcset="<?php echo esc_url($img_sp['url']); ?>" media="(max-width: 768px)">
                    <?php endif; ?>

                    <img loading="lazy" decoding="async"
                        src="<?php echo esc_url($img_pc); ?>"
                        alt="<?php echo esc_attr($title); ?>"
                        width="700" height="502">
                </picture>
            </div>
        </section>

        <?php endif; ?>


        <!-- <section class="top-anko">
            <div class="top-anko__inner">

                <div class="top-anko__content">
                    <div class="top-ankoe__body">
                        <div class="top-anko__info">
                            </?php 
                            get_template_part('components/Heading', null, [
                                // 'tag'   => 'h2',  
                                // 'type'  => 'h2',
                                'text'  => '和菓子の命は餡',
                                'class' => 'top-ankoe__heading',
                            ]); 
                            ?>
                            <p class="top-anko__description">
                                餡子についてのこだわりが入ります。餡子についてのこだわりが入ります。餡子についてのこだわりが入ります。餡子についてのこだわりが入ります。
                            </p> 
                        </div>
                        </?php get_template_part('components/GradationButton', null, [
                        'text'   => 'あんこを知る',
                        'url'    => '/anko',
                        'class'  => 'top-anko__button',
                        ]); 
                        ?>
                    </div>
                </div>

                <picture>
                    <source srcset="</?php echo get_template_directory_uri(); ?>/assets/images/top/topAnkoPc.png" media="(max-width: 768px)">
                    <img class="top-anko__img" loading="lazy" decoding="async" src="</?php echo get_template_directory_uri(); ?>/assets/images/top/topAnkoPc.png" alt="あんこを知る" width="700" height="502">
                </picture>

            </div>
        </section> -->
    </div>

    <?php
    $posts1 = get_field('top_slider_posts1');
    $show_price1 = get_field('top_slider_show_price1');

    $posts2 = get_field('top_slider_posts2');
    $show_price2 = get_field('top_slider_show_price2');

    $archive1 = get_field('top_slider_archive');

    // それぞれのスライダーの有無
    $has_slider1 = !empty($posts1);
    $has_slider2 = !empty($posts2);
    $has_slider3 = !empty($archive1);
    ?>

    <?php if ($has_slider1 || $has_slider2) : ?>

    <section class="top-shop">
        <!-- <picture class="top-shop__img">
            <source srcset="</?php echo get_template_directory_uri(); ?>/assets/images/top/shopTopImgsSp.jpg" media="(max-width: 768px)">
            <img loading="lazy" decoding="async" src="</?php echo get_template_directory_uri(); ?>/assets/images/top/shopTopImgPc.png" alt="風の菓子虎彦" width="700" height="502">
        </picture> -->

        <div class="top-shop__inner">

            <?php if ($has_slider1) : ?>
                <div class="top-shop__top">
                    <?php get_template_part('components/Heading', null, [
                        'text'  => 'おすすめ商品',
                        'class' => 'top-shop__heading',
                    ]); ?>

                    <div class="top-shop__slider-block">
                        <?php
                        $slides1 = build_slider_data($posts1, $show_price1);
                        get_template_part('components/ProductSlider', null, [
                            'slides' => $slides1,
                            'class' => 'top-shop-slider',
                        ]);
                        ?>
                    </div>
                </div>
            <?php endif; ?>

            <?php if ($has_slider2) : ?>
                <div class="top-shop__bottom">
                    <?php get_template_part('components/Heading', null, [
                        'text'  => '人気商品',
                        'class' => 'top-shop__heading',
                    ]); ?>

                    <div class="top-shop__slider-block">
                        <?php
                        $slides2 = build_slider_data($posts2, $show_price2);
                        get_template_part('components/ProductSlider', null, [
                            'slides' => $slides2,
                            'class' => 'top-shop-slider',
                        ]);
                        ?>
                    </div>
                </div>
            <?php endif; ?>

            <?php if ($has_slider3) : ?>
                <div class="top-shop__bottom">
                    <?php get_template_part('components/Heading', null, [
                        'text'  => '用途から選ぶ',
                        'class' => 'top-shop__heading',
                    ]); ?>

                    <div class="top-shop__slider-block">
                        <?php
                        $slides3 = build_slider_data($archive1, false, true);  // ← 第3引数にtrue
                        get_template_part('components/ProductSlider', null, [
                            'slides' => $slides3,  // ← $archive1ではなく$slides3
                            'class' => 'top-shop-slider',
                        ]);
                        ?>
                    </div>
                </div>
            <?php endif; ?>

            <?php get_template_part('components/GradationButton', null, [
                'text'  => 'オンラインショップを見る',
                'url'   => 'https://shop.cake-cake.net/torahiko/index.phtml',
                'class' => 'top-shop__button'
            ]); ?>

        </div>
    </section>

    <?php endif; ?>


    <section class="top-product">
        <div class="top-product__inner">
            <?php 
            get_template_part('components/Heading', null, [
                // 'tag'   => 'h2',  
                // 'type'  => 'h2',
                'text'  => '商品一覧',
                'class' => 'top-product__heading',
            ]); 
            ?>
            <div class="top-product__list">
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
                        'class' => 'top-product__item',
                    ]);
                }
            }
            ?>
            </div>
        </div>
        <img class="top-product-decoration" loading="lazy" decoding="async" src="<?php echo get_template_directory_uri(); ?>/assets/images/top/topProductTora.png" alt="" width="317" height="268">
    </section>

    <section class="top-about-as">

        <picture class="top-about-as__img">
            <source srcset="<?php echo get_template_directory_uri(); ?>/assets/images/top/aboutAsSp.jpg" media="(max-width: 768px)">
            <img class="" loading="lazy" decoding="async" src="<?php echo get_template_directory_uri(); ?>/assets/images/public/store.png" alt="虎彦について" width="700" height="502">
        </picture>
        <div class="top-about-as__inner">
            <div class="top-about-as__body">
                <?php 
                get_template_part('components/Heading', null, [
                    // 'tag'   => 'h2',  
                    // 'type'  => 'h2',
                    'text'  => '虎彦について',
                    'class' => 'top-about-as__heading',
                ]); 
                ?>
                <p class="top-about-as__description">
                    延岡には、全国各地がそうであるように、ここにしかない歴史や伝統文化、郷土の偉人、そして絶景のスポットがあります。<br>
                    弊店は、これらをテーマの郷土銘菓を数多く作っています。それが弊店の第一の特徴だと思っています。<br>
                    お菓子は人様から人様へと贈られることも多く、その都度郷土の光をお届けできるものと考えているからです。郷土愛から生まれた銘菓を、どうぞご賞味ください。<br>
                </p>
            </div>
            <?php get_template_part('components/GradationButton', null, [
            'text' => '虎彦について',
            'url'  => '/about',
            'class' => 'top-news__button',
            // 'target_blank' => true
            ]); 
            ?>
        </div>
    </section>

   <?php
    // 事前にイベント投稿があるかどうかだけチェック
    $event_query = new WP_Query([
        'post_type'      => 'event',
        'posts_per_page' => 1,      // 有無だけ知りたいので1件だけ取得
        'orderby'        => 'date',
        'order'          => 'DESC',
    ]);
    if ( $event_query->have_posts() ) : 
    ?>

    <section class="top-event">
        <div class="top-event__inner">

            <?php 
            get_template_part('components/Heading', null, [
                'text'  => 'イベント情報',
                'class' => 'top-event__heading',
            ]); 
            ?>

            <!-- イベント情報 -->
            <?php get_template_part('components/EventBlock'); ?>

            <!-- ====== 一覧ボタン ====== -->
            <?php 
            get_template_part('components/GradationButton', null, [
                'text'  => '一覧を見る',
                'url'   => '/event',
                'class' => 'top-event__button',
            ]); 
            ?>

        </div>

        <img class="top-event-decoration" loading="lazy" decoding="async"
            src="<?php echo get_template_directory_uri(); ?>/assets/images/top/eventTora.png"
            alt="" width="403" height="415">
    </section>

    <?php 
    endif;
    wp_reset_postdata();
    ?>


</main>

 <?php get_template_part('components/InstagramPop'); ?>

<?php get_footer();?>
