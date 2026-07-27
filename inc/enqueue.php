<?php
// テーマのスクリプト・スタイル読み込み
function torahiko_enqueue_scripts() {
  $theme_dir  = get_template_directory_uri();
  $theme_path = get_template_directory();

  // === CSS ===
  // WordPressが自動で読み込むテーマの style.css（テーマ情報用）
  wp_enqueue_style(
    'theme-base-style',
    $theme_dir . '/style.css',
    array(),
    filemtime($theme_path . '/style.css')
  );

  // Swiper
  wp_enqueue_style(
    'swiper',
    $theme_dir . '/lib/swiper-bundle.min.css',
    array(),
    null
  );

  // メインのSCSSコンパイル後のCSS
  wp_enqueue_style(
    'theme-style',
    $theme_dir . '/assets/css/style.css',
    array('swiper', 'theme-base-style'),
    filemtime($theme_path . '/assets/css/style.css')
  );

  // 必要に応じて追加（任意）
  if ( file_exists( $theme_path . '/assets/css/custom.css' ) ) {
    wp_enqueue_style(
      'theme-custom-style',
      $theme_dir . '/assets/css/custom.css',
      array('theme-style'),
      filemtime($theme_path . '/assets/css/custom.css')
    );
  }

  // === JS ===
  wp_enqueue_script(
    'jQuery',
    $theme_dir . '/lib/jQuery-3.7.1.min.js',
    array(),
    null,
    true
  );

  wp_enqueue_script(
    'swiper',
    $theme_dir . '/lib/swiper-bundle.min.js',
    array(),
    null,
    true
  );

  wp_enqueue_script(
    'main-js',
    $theme_dir . '/assets/js/main.js',
    array('jquery', 'swiper'),
    filemtime($theme_path . '/assets/js/main.js'),
    true
  );
}
add_action('wp_enqueue_scripts', 'torahiko_enqueue_scripts');


add_action('init', function() {
  wp_register_script(
    'torahiko-media-text-custom-editor',
    get_theme_file_uri('inc/blocks/media-text-custom/editor.js'),
    array('wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components'),
    filemtime(get_theme_file_path('inc/blocks/media-text-custom/editor.js'))
  );

  register_block_type(
    get_theme_file_path('inc/blocks/media-text-custom'),
    array(
      'editor_script' => 'torahiko-media-text-custom-editor',
    )
  );
});

