<?php
// アーカイブページへのURL（productは単体では使いません）
// echo get_post_type_archive_link('news');    // /news/
// echo get_post_type_archive_link('event');   // /event/

function torahiko_register_post_types()
{

    // ----------------------
    // Products
    // ----------------------
    $labels_product = array(
        'name'               => '商品',
        'singular_name'      => 'product',
        'menu_name'          => '商品',
        'add_new'            => '新規追加',
        'add_new_item'       => '新しい商品を追加',
        'edit_item'          => '商品を編集',
        'new_item'           => '新商品',
        'view_item'          => '商品を見る',
        'all_items'          => '全商品',
        'search_items'       => '商品を検索',
        'not_found'          => '商品は見つかりません',
        'not_found_in_trash' => 'ゴミ箱に商品はありません',
    );

    $args_product = array(
        'labels'             => $labels_product,
        'public'             => true,
        'has_archive'        => false,
        'rewrite'            => array('slug' => 'product'),
        'menu_position'      => 5,
        'menu_icon'          => 'dashicons-cart',
        'supports'           => array('title', 'editor', 'thumbnail', 'excerpt'),
        'show_in_rest'       => true,
    );

    register_post_type('product', $args_product);

    // Productカテゴリー（hierarchical = false）
    register_taxonomy(
        'product_category',
        'product',
        array(
            'labels' => array(
                'name' => '商品カテゴリー',
                'singular_name' => '商品カテゴリー',
            ),
            'hierarchical' => false,
            'show_in_rest' => true,
            'rewrite' => array('slug' => 'product-category'),
        )
    );

    // Productタグ（hierarchical = false）
    // register_taxonomy(
    //     'product_tag',
    //     'product',
    //     array(
    //         'labels' => array(
    //             'name' => '商品タグ',
    //             'singular_name' => '商品タグ',
    //         ),
    //         'hierarchical' => false,
    //         'show_in_rest' => true,
    //         'rewrite' => array('slug' => 'product-tag'),
    //     )
    // );

    // ----------------------
    // News
    // ----------------------
    $labels_news = array(
        'name' => 'お知らせについて',
        'singular_name' => 'news',
        'menu_name' => 'お知らせ',
        'add_new' => '新規追加',
        'add_new_item' => '新しいお知らせを追加',
        'edit_item' => 'お知らせを編集',
        'new_item' => '新お知らせ',
        'view_item' => 'お知らせを見る',
        'all_items' => '全お知らせ',
        'search_items' => 'お知らせを検索',
        'not_found' => 'お知らせは見つかりません',
        'not_found_in_trash' => 'ゴミ箱にお知らせはありません',
    );

    $args_news = array(
        'labels' => $labels_news,
        'public' => true,
        'has_archive' => true,
        'rewrite' => array('slug' => 'news'),
        'menu_position' => 7,
        'menu_icon' => 'dashicons-admin-site',
        'supports' => array('title', 'editor', 'thumbnail', 'excerpt'),
        'show_in_rest' => true,
    );

    register_post_type('news', $args_news);

    // Newsカテゴリー
    register_taxonomy(
        'news_category',
        'news',
        array(
            'labels' => array('name' => 'お知らせカテゴリー'),
            'hierarchical' => true,
            'show_in_rest' => true,
            'rewrite' => array('slug' => 'news-category'),
        )
    );

    // Newsタグ
    register_taxonomy(
        'news_tag',
        'news',
        array(
            'labels' => array('name' => 'お知らせタグ'),
            'hierarchical' => false,
            'show_in_rest' => true,
            'rewrite' => array('slug' => 'news-tag'),
        )
    );

    // ----------------------
    // Events
    // ----------------------
    $labels_event = array(
        'name' => 'イベントについて',
        'singular_name' => 'event',
        'menu_name' => 'イベントについて',
        'add_new' => '新規追加',
        'add_new_item' => '新しいイベントを追加',
        'edit_item' => 'イベントを編集',
        'new_item' => '新イベント',
        'view_item' => 'イベントを見る',
        'all_items' => '全イベント',
        'search_items' => 'イベントを検索',
        'not_found' => 'イベントは見つかりません',
        'not_found_in_trash' => 'ゴミ箱にイベントはありません',
    );

    $args_event = array(
        'labels' => $labels_event,
        'public' => true,
        'has_archive' => true,
        'rewrite' => array('slug' => 'event'),
        'menu_position' => 6,
        'menu_icon' => 'dashicons-calendar-alt',
        'supports' => array('title', 'editor', 'thumbnail', 'excerpt'),
        'show_in_rest' => true,
    );

    register_post_type('event', $args_event);

    // Eventカテゴリー
    register_taxonomy(
        'event_category',
        'event',
        array(
            'labels' => array('name' => 'イベントカテゴリー'),
            'hierarchical' => true,
            'show_in_rest' => true,
            'rewrite' => array('slug' => 'event-category'),
        )
    );

    // Eventタグ
    register_taxonomy(
        'event_tag',
        'event',
        array(
            'labels' => array('name' => 'イベントタグ'),
            'hierarchical' => false,
            'show_in_rest' => true,
            'rewrite' => array('slug' => 'event-tag'),
        )
    );
}
add_action('init', 'torahiko_register_post_types');

// 商品セクション用カスタム固定ページ
function torahiko_register_product_pages()
{
    $labels = array(
        'name'          => '商品一覧ページ',
        'singular_name' => '商品一覧ページ',
        'menu_name'     => '商品一覧ページ',
        'add_new'       => '新規追加',
        'add_new_item'  => '新しい商品ページを追加',
        'edit_item'     => '商品一覧ページを編集',
        'new_item'      => '新商品ページ',
        'view_item'     => '商品一覧ページを見る',
        'all_items'     => '全商品一覧ページ',
    );

    $args = array(
        'labels'             => $labels,
        'public'             => true,
        'publicly_queryable' => true,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'menu_position'      => 20,
        'menu_icon'          => 'dashicons-products',
        'capability_type'    => 'page',
        'hierarchical'       => true,
        'supports'           => array('title', 'editor', 'thumbnail', 'excerpt'),
        'has_archive'        => false,
        'show_in_rest'       => true,
        'rewrite'            => array('slug' => 'product-page'),
    );

    register_post_type('product_page', $args);
}
add_action('init', 'torahiko_register_product_pages');
