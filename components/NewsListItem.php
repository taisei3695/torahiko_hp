<?php
/**
 * ニュースリストアイテム
 *
 * 使用例：
 * get_template_part('components/NewsListItem', null, [
 *   'tag'   => 'h3',
 *   'time'  => '2025.10.28',
 *   'datetime' => '2025-10-28T00:00:00+09:00',
 *   'title' => 'サイトをリニューアルしました',
 *   'url'   => '/news/renewal/',
 * ]);
 * 使用例(ループの際)：
 * get_template_part('components/NewsListItem', null, [
 *   'tag'       => 'h3',
 *   'time'      => get_the_date('Y.m.d'),
 *   'datetime'  => get_the_date('c'),
 *   'title'     => get_the_title(),
 *   'url'       => get_permalink(),
 * ]);
 */

$tag       = $args['tag']       ?? 'h3';
$time      = $args['time']      ?? '';
$datetime  = $args['datetime']  ?? '';
$title     = $args['title']     ?? '';
$url       = $args['url']       ?? '#';
?>

<div class="news-list-item">
  <a class="news-list-item__link" href="<?php echo esc_url($url); ?>">
    <div class="news-list-item__info">
      <?php if ($time) : ?>
        <time class="news-list-item__time"
              datetime="<?php echo esc_attr($datetime ?: $time); ?>">
          <?php echo esc_html($time); ?>
        </time>
      <?php endif; ?>

      <<?php echo esc_html($tag); ?> class="news-list-item__title">
        <?php echo esc_html($title); ?>
      </<?php echo esc_html($tag); ?>>
    </div>

    <svg class="news-list-item__icon" width="46" height="46" viewBox="0 0 46 46" fill="none" xmlns="http://www.w3.org/2000/svg">
      <rect x="0.5" y="0.5" width="45" height="45" rx="22.5" stroke="#111111"/>
      <path d="M19 23L26.5 23M26.5 23L23.6875 20M26.5 23L23.6875 26" stroke="#111111" stroke-linecap="round" stroke-linejoin="round"/>
    </svg>
  </a>
</div>
