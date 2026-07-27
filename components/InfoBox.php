<?php
/**
 * ゴールドの情報ボックス
 *
 * 使用例：
 * get_template_part('components/InfoBox', null, [
 *   'text'  => '開催期間',
 *   'text2' => '2025.07.21~2025.08.31',
 *   'class' => 'class-name',
 * ]);
 */

$text  = $args['text']  ?? '';
$text2 = $args['text2'] ?? '';
$class = $args['class'] ?? '';
?>

<p class="info-box <?php echo esc_attr($class); ?>">
  <?php if ($text) : ?>
    <span class="info-box__text"><?php echo esc_html($text); ?></span>
  <?php endif; ?>

  <?php if ($text2) : ?>
    <span class="info-box__text"><?php echo esc_html($text2); ?></span>
  <?php endif; ?>
</p>
