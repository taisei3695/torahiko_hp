<?php
/**
 * イベントカード
 *
 * 使用例：
 * get_template_part('components/Card', null, [
 *   'tag'       => 'h3',
 *   'text'      => 'イベントの概要テキスト',
 *   'info'      => '2025.07.21~2025.08.31', // 開催期間（カスタムフィールド値など）
 *   'title'     => '夏の特別イベント開催！',
 *   'url'       => '/event/summer/',
 *   'img'       => get_template_directory_uri() . '/assets/images/event/sample.jpg',
 * ]);
 */

$tag   = $args['tag']   ?? 'h3';
$title = $args['title'] ?? '';
$info  = $args['info']  ?? '';
$text  = $args['text']  ?? '';
$url   = $args['url']   ?? '#';
$img   = $args['img']   ?: get_template_directory_uri() . '/assets/images/top/topProductTora.png';
?>

<div class="event-card">
  <a class="event-card__link" href="<?php echo esc_url($url); ?>">
  <div class="event-card__img">
    <img
      loading="lazy"
      decoding="async"
      src="<?php echo esc_url($img); ?>"
      alt="<?php echo esc_attr($title); ?>"
      width="360"
      height="360"
    >
  </div>
    <div class="event-card__info">
      <<?php echo esc_html($tag); ?> class="event-card__title">
        <?php echo esc_html($title); ?>
      </<?php echo esc_html($tag); ?>>
      <?php 
        // InfoBoxコンポーネントを呼び出し
        get_template_part('components/InfoBox', null, [
          'text'  => '開催期間',
          'text2' => $info,
        ]);
      ?>
      <?php if (!empty($text)) : ?>
        <p class="event-card__description">
          <?php echo esc_html($text); ?>
        </p>
      <?php endif; ?>
    </div>
  </a>
</div>
