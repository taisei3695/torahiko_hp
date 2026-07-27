<?php
/**
 * 見出しコンポーネント
 *
 * 使用例：
 * get_template_part('components/Heading', null, [
 *   'tag'   => 'h2',          // 任意: h2, h3など
 *   'type'  => 'h2',        // デザインタイプ: h2, h3など
 *   'text'  => 'オンラインショップを見る',
 *   'class' => 'is-large',    // 追加クラス
 * ]);
 */

$tag   = $args['tag']   ?? 'h2';   // デフォルトはh2
$type  = $args['type']  ?? 'h2'; // デザインタイプ
$text  = $args['text']  ?? '';
$class = $args['class'] ?? '';
?>

<<?php echo esc_html($tag); ?> class="heading-<?php echo esc_attr($type); ?> <?php echo esc_attr($class); ?>">
  <?php echo wp_kses_post($text); ?>
</<?php echo esc_html($tag); ?>>
