<?php
/**
 * イベントリストアイテム
 *
 * 使用例：
 * get_template_part('components/EventListItem', null, [
 *   'tag'       => 'h3',
 *   'text'      => 'イベントの概要テキスト',
 *   'info'      => '2025.07.21〜2025.08.31', // 開催期間（カスタムフィールド値など）
 *   'title'     => '夏の特別イベント開催！',
 *   'url'       => '/event/summer/',
 *   'img'       => get_template_directory_uri() . '/assets/images/event/sample.jpg',
 * ]);
 */

$tag   = $args['tag']   ?? 'h3';
$title = $args['title'] ?? '';
$info  = $args['info']  ?? '2025.07.21~2025.08.31';
$text  = $args['text']  ?? '';
$url   = $args['url']   ?? '#';
$img   = $args['img']   ?: get_template_directory_uri() . '/assets/images/top/topProductTora.png';
?>

<div class="event-list-item">
  <a class="event-list-item__link" href="<?php echo esc_url($url); ?>">
  <div class="event-list-item__img">
    <img
      loading="lazy"
      decoding="async"
      src="<?php echo esc_url($img); ?>"
      alt="<?php echo esc_attr($title); ?>"
      width="700"
      height="500"
    >
  </div>
    <div class="event-list-item__info">
      <<?php echo esc_html($tag); ?> class="event-list-item__title">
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
        <p class="event-list-item__description">
          <?php echo esc_html($text); ?>
        </p>
      <?php endif; ?>
    </div>
  </a>
</div>
