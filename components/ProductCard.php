<?php
/**
 * 商品カードコンポーネント
 *
 * 使用例：
 * get_template_part('components/ProductCard', null, [
 *   'img'   => get_template_directory_uri() . '/assets/images/top/product1.jpg',
 *   'alt'   => '商品名',
 *   'tag'   => 'h3',
 *   'title' => '代表銘菓 虎まんじゅう',
 *   'text'  => 'しっとりした皮とやさしい甘さの餡が特徴です。',
 *   'url'   => '/products/toraman/',
 *   'class' => 'top-product__item',
 * ]);
 */

$img   = $args['img']   ?? '';
$alt   = $args['alt']   ?? '';
$tag   = $args['tag']   ?? 'h3';
$title = $args['title'] ?? '';
$text  = $args['text']  ?? '';
$url   = trim($args['url'] ?? '');
$class = $args['class'] ?? '';

$is_link = !empty($url) && $url !== '#';

// -------------------------
// URL 加工 & 外部リンク判定
// -------------------------
if ($is_link && !preg_match('/^(https?:)?\/\//', $url)) {
  // 相対パスなら内部リンクとして home_url() を付ける
  $url = home_url($url);
}

$site_url = home_url('/');
$is_external = $is_link && strpos($url, $site_url) !== 0;

// a / div 切り替え
$wrapper_tag = $is_link ? 'a' : 'div';

$wrapper_attr = '';
if ($is_link) {
  $wrapper_attr .= ' href="' . esc_url($url) . '"';

  // 外部リンクなら別タブ
  if ($is_external) {
    $wrapper_attr .= ' target="_blank" rel="noopener noreferrer"';
  }
}

// 保存方法表示
$preserve_settings = $args['preserve'] ?? null;
$show_preserve = $preserve_settings['show_preserve'] ?? false;
$preserve_types = $preserve_settings['preserve_types'] ?? [];

?>

<div class="product-card <?php echo esc_attr($class); ?>">
  <<?php echo $wrapper_tag; ?> class="product-card__link"<?php echo $wrapper_attr; ?>>

    <?php if ($img) : ?>
      <figure class="product-card__img">
        <img
          src="<?php echo esc_url($img); ?>"
          alt="<?php echo esc_attr($alt ?: $title); ?>"
          loading="lazy"
          decoding="async"
          width="480"
          height="320"
        >
      </figure>
    <?php endif; ?>

    <<?php echo esc_html($tag); ?> class="product-card__title">
      <?php echo esc_html($title); ?>
    </<?php echo esc_html($tag); ?>>

    <?php if ($show_preserve && !empty($preserve_types)) : ?>
      <div class="product-card__preserve">

        <?php if (in_array('frozen', $preserve_types)) : ?>
          <p class="product-card__preserve-method product-card__preserve-method--frozen">
            冷凍
          </p>
        <?php endif; ?>

        <?php if (in_array('room', $preserve_types)) : ?>
          <p class="product-card__preserve-method product-card__preserve-method--room-temperature">
            常温
          </p>
        <?php endif; ?>

      </div>
    <?php endif; ?>

    <?php if ($text) : ?>
      <div class="product-card__description">
        <?php echo wp_kses_post($text); ?>
      </div>
    <?php endif; ?>

    <p class="product-card__btn">
      商品詳細を見る
      <svg class="product-card__btn-icon" width="5" height="8" viewBox="0 0 5 8" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M0.282837 0.283203L3.78284 3.7832L0.282837 7.2832" stroke="#b29360" stroke-width="0.8"/>
      </svg>
    </p>

  </<?php echo $wrapper_tag; ?>>
</div>