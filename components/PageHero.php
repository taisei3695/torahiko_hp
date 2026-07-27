<?php
/**
 * 下層FVコンポーネント
 *
 * 使用例：
 * get_template_part('components/PageHero', null, [
 *   'title' => '虎彦について',
 *   'is_archive' => true,
 *    以下は別に画像を用意する場合
 *   'img' => 'https://example.com/hero_pc.jpg',
 *   'img_sp' => 'https://example.com/hero_sp.jpg',
 * ]);
 */

$title  = $args['title'] ?? '';
$is_archive = $args['is_archive'] ?? false;
$post_id = get_queried_object_id();

// ★ 外部から明示的に渡された画像（最優先）
$img_arg   = $args['img']   ?? '';
$img_sp_arg = $args['img_sp'] ?? '';

// ACFの値を取得
$acf_sp = function_exists('get_field') ? get_field('page_hero_img_sp', $post_id) : '';

// アイキャッチ（通常ページ用）
$thumbnail = (!$is_archive) ? get_the_post_thumbnail_url($post_id, 'full') : '';

$default_pc = get_template_directory_uri() . '/assets/images/public/pageHeroDefaultPc.jpg';
$default_sp = get_template_directory_uri() . '/assets/images/public/pageHeroDefaultSp.jpg';

// ACF返り値が配列だったらURLを抽出
if (is_array($acf_sp) && isset($acf_sp['url'])) {
  $acf_sp = $acf_sp['url'];
}

// ===============================
// 優先順位ロジック
// 1. 引数で指定された画像
// 2. アイキャッチ or ACF
// 3. デフォルト画像
// ===============================
if ($img_arg || $img_sp_arg) {
  $img   = $img_arg ?: $img_sp_arg;
  $imgSp = $img_sp_arg ?: $img_arg;
} elseif ($thumbnail && !$acf_sp) {
  $img   = $thumbnail;
  $imgSp = $thumbnail;
} elseif (!$thumbnail && $acf_sp) {
  $img   = $acf_sp;
  $imgSp = $acf_sp;
} elseif ($thumbnail && $acf_sp) {
  $img   = $thumbnail;
  $imgSp = $acf_sp;
} else {
  $img   = $default_pc;
  $imgSp = $default_sp;
}

$class = 'page-hero';
if ($is_archive) {
  $class .= ' page-hero--archive';
}
?>

<div class="<?php echo esc_attr($class); ?>">
  <picture class="page-hero__img">
    <source srcset="<?php echo esc_url($imgSp); ?>" media="(max-width: 768px)">
    <img
      loading="lazy"
      decoding="async"
      src="<?php echo esc_url($img); ?>"
      alt="<?php echo esc_attr($title); ?>"
      width="1440"
      height="480"
    >
  </picture>
  <div class="page-hero__inner">
    <h1 class="page-hero__title"><?php echo wp_kses_post($title); ?></h1>
  </div>
</div>
