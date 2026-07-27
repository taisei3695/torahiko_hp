<?php
/**
 * コンポーネント: 前後ナビゲーション
 *
 * 使用例:
 * get_template_part('components/PaginationNav', null, [
 *   'prev' => [
 *     'url'  => get_permalink(get_previous_post()->ID ?? null),
 *     'text' => '前のお知らせを見る',
 *   ],
 *   'next' => [
 *     'url'  => get_permalink(get_next_post()->ID ?? null),
 *     'text' => '次のお知らせを見る',
 *   ],
 * ]);
 */

$prev = $args['prev'] ?? null;
$next = $args['next'] ?? null;
?>

<?php if ($prev || $next): ?>
  <nav class="pagination-nav" aria-label="前後の移動ナビゲーション">
    <?php if (!empty($prev['url'])): ?>
      <a href="<?php echo esc_url($prev['url']); ?>" class="pagination-nav__button pagination-nav__button--prev">
        <span class="pagination-nav__text">
          <?php echo wp_kses_post($prev['text'] ?? '前へ'); ?>
        </span>
        <svg class="pagination-nav__icon" width="46" height="46" viewBox="0 0 46 46" fill="none" xmlns="http://www.w3.org/2000/svg">
          <rect x="0.5" y="0.5" width="45" height="45" rx="22.5" stroke="#9B9B9B"/>
          <path d="M27 23H19.5M19.5 23L22.3125 20M19.5 23L22.3125 26" stroke="#9B9B9B" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
      </a>
    <?php endif; ?>

    <?php if (!empty($next['url'])): ?>
      <a href="<?php echo esc_url($next['url']); ?>" class="pagination-nav__button pagination-nav__button--next">
        <span class="pagination-nav__text">
          <?php echo wp_kses_post($next['text'] ?? '次へ'); ?>
        </span>
        <svg class="pagination-nav__icon" width="46" height="46" viewBox="0 0 46 46" fill="none" xmlns="http://www.w3.org/2000/svg">
          <rect x="0.5" y="0.5" width="45" height="45" rx="22.5" stroke="#9B9B9B"/>
          <path d="M19 23L26.5 23M26.5 23L23.6875 20M26.5 23L23.6875 26" stroke="#9B9B9B" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
      </a>
    <?php endif; ?>
  </nav>
<?php endif; ?>
