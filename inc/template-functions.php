<?php
// ===============================================
// # パンくずリスト
// ===============================================
function custom_breadcrumb($args = []) {
    $separator = $args['separator'] ?? ' <div>/</div> ';
    $home_text = $args['home_text'] ?? 'home';
    $show_json  = $args['json'] ?? false;

    $breadcrumb = [];
    
    // ホーム
    $breadcrumb[] = [
        'text' => $home_text,
        'url'  => home_url('/')
    ];


    /* =========================================================
     *  🔽 追加①：News 詳細ページ
     * ========================================================= */
    if (is_singular('news')) {

        $breadcrumb[] = [
            'text' => 'お知らせについて',
            'url'  => get_post_type_archive_link('news')
        ];

        $breadcrumb[] = [
            'text' => get_the_title(),
            'url'  => ''
        ];
    }

    /* =========================================================
     *  🔽 追加②：Event 詳細ページ
     * ========================================================= */
    elseif (is_singular('event')) {

        $breadcrumb[] = [
            'text' => 'イベントについて',
            'url'  => get_post_type_archive_link('event')
        ];

        $breadcrumb[] = [
            'text' => get_the_title(),
            'url'  => ''
        ];
    }

    /* =========================================================
     *  🔽 追加③：商品カテゴリページ（taxonomy-product_category）
     *      → 固定ページ「product-guide」を親にする
     * ========================================================= */
    elseif (is_tax('product_category')) {

        // 商品について（固定ページ）
        $guide = get_page_by_path('product-guide'); // ← スラッグ確認
        if ($guide) {
            $breadcrumb[] = [
                'text' => $guide->post_title,
                'url'  => get_permalink($guide->ID)
            ];
        }

        // カテゴリ名
        $breadcrumb[] = [
            'text' => single_term_title('', false),
            'url'  => ''
        ];
    }

    /* =========================================================
     *  固定ページ（あなたの元コード）
     * ========================================================= */
    elseif (is_page()) {
        global $post;
        if ($post->post_parent) {
            $ancestors = array_reverse(get_post_ancestors($post->ID));
            foreach ($ancestors as $ancestor) {
                $breadcrumb[] = [
                    'text' => get_the_title($ancestor),
                    'url'  => get_permalink($ancestor)
                ];
            }
        }
        $breadcrumb[] = [
            'text' => get_the_title(),
            'url'  => ''
        ];
    }

    /* =========================================================
     *  タグ（元コード）
     * ========================================================= */
    elseif (is_tag()) {
        $breadcrumb[] = [
            'text' => single_tag_title('', false),
            'url'  => ''
        ];
    }

    /* =========================================================
     *  アーカイブ（元コード）
     * ========================================================= */
    elseif (is_archive()) {
        $breadcrumb[] = [
            'text' => post_type_archive_title('', false),
            'url'  => ''
        ];
    }
    /* =========================================================
     *  カテゴリ + 投稿（あなたの元コード）
     * ========================================================= */
    elseif (is_category() || is_single()) {
        $categories = get_the_category();
        if ($categories) {
            $cat = $categories[0];
            $breadcrumb[] = [
                'text' => $cat->name,
                'url'  => get_category_link($cat->term_id)
            ];
        }
        if (is_single()) {
            $breadcrumb[] = [
                'text' => get_the_title(),
                'url'  => ''
            ];
        }
    }

    /* =========================================================
     *  HTML 出力（元コード）
     * ========================================================= */
    $html = '<nav class="breadcrumb" aria-label="パンくずリスト">';
    $html .= '<div class="breadcrumb__inner">';
    foreach ($breadcrumb as $i => $item) {
        if ($item['url']) {
            $html .= '<a class="breadcrumb__link" href="' . esc_url($item['url']) . '">' . esc_html($item['text']) . '</a>';
        } else {
            $html .= '<span class="breadcrumb__current" >' . esc_html($item['text']) . '</span>';
        }
        if ($i < count($breadcrumb) - 1) {
            $html .= $separator;
        }
    }
    $html .= '</div>';
    $html .= '</nav>';

    echo $html;

    /* =========================================================
     *  JSON-LD（元コード）
     * ========================================================= */
    if ($show_json) {
        $json = [
            "@context" => "https://schema.org",
            "@type" => "BreadcrumbList",
            "itemListElement" => []
        ];
        foreach ($breadcrumb as $i => $item) {
            $json['itemListElement'][] = [
                "@type" => "ListItem",
                "position" => $i + 1,
                "name" => $item['text'],
                "item" => $item['url'] ?: ''
            ];
        }
        echo '<script type="application/ld+json">' . wp_json_encode($json) . '</script>';
    }
}


// ===============================================
// # スライダーのデータを生成
// ===============================================
function build_slider_data($posts, $show_price = false, $use_acf_image = false) {
    if (empty($posts)) return [];

    $slides = [];

    foreach ($posts as $post_item) {

        if (is_int($post_item)) {
            $post = get_post($post_item);
        } elseif (is_object($post_item)) {
            $post = $post_item;
        } else {
            continue;
        }

        if (!$post) continue;

        $post_id = $post->ID;

        $img = '';

        if ($use_acf_image) {
            $acf_img = get_field('slider_image', $post_id);
            
            if (is_array($acf_img)) {
                $img = $acf_img['url'] ?? '';
            } else {
                $img = $acf_img ?? '';
            }
        }

        if (empty($img)) {
            $img = get_the_post_thumbnail_url($post_id, 'large');
        }

        // 価格（非表示なら null）
        $price = $show_price ? get_field('product_price', $post_id) : null;

       // EC 商品ページ（別サイト URL）
        $acf_url = get_field('product_page', $post_id);

        if (!empty($acf_url)) {
            // ACFにURLが設定されていればそちらを使用
            $url = $acf_url;
        } else {
            // なければ投稿のパーマリンクを product-category に置き換えて使用
            $permalink = get_permalink($post_id);
            $url = str_replace('/product-page/', '/product-category/', $permalink);
        }

        $slides[] = [
            'title' => get_the_title($post_id),
            'price' => $price,
            'img'   => $img,
            'url'   => $url ?: '#',
        ];
    }

    return $slides;
}


// 商品カテゴリー・タグの一覧を全件表示
add_action('pre_get_posts', function($query) {
    if (is_admin() || !$query->is_main_query()) {
        return;
    }

    // 商品カテゴリー または 商品タグ のアーカイブなら
    if ($query->is_tax('product_category')) {
        $query->set('posts_per_page', -1); // 全件表示
    }
});