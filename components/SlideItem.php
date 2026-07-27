<?php
/**
 * スライドアイテム
 */

$title = $args['title'] ?? '';
$url   = trim($args['url'] ?? '');
$img   = $args['img'] ?? get_template_directory_uri() . '/assets/images/top/topProductTora.png';
$price = $args['price'] ?? '';

// ★ sp-column 用
$is_column = $args['is_column'] ?? false;
$column_class = $is_column ? ' slide-item--column' : '';

// URL が存在するか
$is_link = !empty($url) && $url !== '#';

// URL が相対パスなら home_url() を付けて内部リンクとして扱う
if ($is_link && !preg_match('/^(https?:)?\/\//', $url)) {
  $url = home_url($url);
}

// 外部リンク判定（自サイト URL と比較）
$site_url = home_url('/');
$is_external = $is_link && strpos($url, $site_url) !== 0;

// attributes 組み立て
$attributes = '';
if ($is_link) {
  $attributes .= ' href="' . esc_url($url) . '"';

  if ($is_external) {
    $attributes .= ' target="_blank" rel="noopener noreferrer"';
  }
}

// a or div
$tag = $is_link ? 'a' : 'div';
?>

<<?php echo $tag; ?> class="slide-item<?php echo $column_class; ?>" <?php echo $attributes; ?>>

  <div class="slide-item__img">
    <img
      loading="lazy"
      decoding="async"
      src="<?php echo esc_url($img); ?>"
      alt="<?php echo esc_attr($title); ?>"
      width="248"
      height="248"
    >
  </div>

  <div class="slide-item__info">

    <?php if (!empty($title)) :
      // 半角２つ以上 or 全角スペース２つ以上で改行
      $processed_title = preg_replace('/( {2,}|　{2,})/u', "\n", $title);
    ?>
      <p class="slide-item__title">
        <?php echo nl2br(esc_html($processed_title)); ?>
      </p>
    <?php endif; ?>

    <?php if (!empty($price)) : ?>
      <p class="slide-item__price">
        <span class="slide-item__price-value"><?php echo esc_html($price); ?></span>
        <span class="slide-item__price-tax">（税込）</span>
      </p>
    <?php endif; ?>

  </div>

</<?php echo $tag; ?>>
