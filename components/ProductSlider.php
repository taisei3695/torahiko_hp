<?php
/**
 * 商品スライダー
 */

$slides = $args['slides'] ?? [];
$extra_class = $args['class'] ?? '';
$type = $args['type'] ?? 'default';
$is_column = ($type === 'sp-column');

?>

<div class="product-slider-wrapper product-slider-wrapper-<?php echo esc_attr($type); ?>">
  <div class="swiper product-slider <?php echo esc_attr($extra_class); ?>">
    <div class="swiper-wrapper">
      <?php foreach ($slides as $slide) : ?>
        <div class="swiper-slide">
          <?php
            // 安全に is_column を追加
            $slide_args = $slide;
            $slide_args['is_column'] = $is_column;
            get_template_part('components/SlideItem', null, $slide_args);
          ?>
        </div>
      <?php endforeach; ?>
    </div>


  </div>
    <!-- ページネーションやナビボタン -->
    <div class="swiper-pagination"></div>
  
    <div class="swiper-button-prev">
      <svg width="46" height="46" viewBox="0 0 46 46" fill="none" xmlns="http://www.w3.org/2000/svg">
        <rect x="45.5" y="45.5" width="45" height="45" rx="22.5" transform="rotate(-180 45.5 45.5)" stroke="#111111"/>
        <path d="M27 23L19.5 23M19.5 23L22.3125 26M19.5 23L22.3125 20" stroke="#111111" stroke-linecap="round" stroke-linejoin="round"/>
      </svg>
    </div>
    <div class="swiper-button-next">
      <svg width="46" height="46" viewBox="0 0 46 46" fill="none" xmlns="http://www.w3.org/2000/svg">
        <rect x="0.5" y="0.5" width="45" height="45" rx="22.5" stroke="#111111"/>
        <path d="M19 23L26.5 23M26.5 23L23.6875 20M26.5 23L23.6875 26" stroke="#111111" stroke-linecap="round" stroke-linejoin="round"/>
      </svg>
    </div>

</div>
