<?php
function torahiko_menu_setup() {
  add_theme_support('title-tag');
  add_theme_support('post-thumbnails');
  register_nav_menus([
    'products' => '取扱商品',
    'product-info' => '商品情報',
  ]);
}
add_action('after_setup_theme', 'torahiko_menu_setup');

// メニューURLを置き換え
function replace_product_page_to_category($atts, $item, $args) {

  if (isset($atts['href']) && str_contains($atts['href'], '/product-page/')) {
    $atts['href'] = str_replace('/product-page/', '/product-category/', $atts['href']);
  }

  return $atts;
}

add_filter('nav_menu_link_attributes', 'replace_product_page_to_category', 10, 3);

// product-page にアクセスしたら product-category に転送
function redirect_product_page_to_category() {

  if (is_singular('product-page')) {

    $post = get_queried_object();

    if ($post) {
      wp_redirect(home_url('/product-category/' . $post->post_name . '/'));
      exit;
    }

  }

}

add_action('template_redirect', 'redirect_product_page_to_category');

// class NonClickableParent_Walker extends Walker_Nav_Menu {
//   function start_el(&$output, $item, $depth = 0, $args = array(), $id = 0) {
//     $classes = empty($item->classes) ? array() : (array) $item->classes;
//     $has_children = in_array('menu-item-has-children', $classes);

//     $output .= '<li class="' . implode(' ', $classes) . '">';

//     if ($has_children && $depth === 0) {
//       // 子を持つ場合はリンクなしのテキストだけ
//       $output .= '<p>' . esc_html($item->title) . '</p>';
//     } else {
//       // 通常リンク
//       $output .= '<a href="' . esc_url($item->url) . '">' . esc_html($item->title) . '</a>';
//     }
//   }
// }

// /contact/thanks と /contact-company/thanks を /thanks にマッピング
function my_add_thanks_rewrite_rules() {
    add_rewrite_rule(
        '^contact/thanks/?$',
        'index.php?pagename=thanks',
        'top'
    );
    add_rewrite_rule(
        '^contact-company/thanks/?$',
        'index.php?pagename=thanks',
        'top'
    );
}
add_action('init', 'my_add_thanks_rewrite_rules');


// ページのパーマリンクを維持したまま動かすためのフラッシュ
function my_flush_rewrite_rules() {
    flush_rewrite_rules();
}
add_action('after_switch_theme', 'my_flush_rewrite_rules');

// 商品詳細ページのクロールを制限
add_action('wp_head', function() {
    if (is_singular('product')) {
        echo '<meta name="robots" content="noindex, nofollow">';
    }
});


// 商品詳細ページにアクセスすると一覧にリダイレクト
add_action('template_redirect', function() {
    if (is_singular('product')) {
        wp_redirect(home_url('/product-guide/'), 301);
        exit;
    }
});