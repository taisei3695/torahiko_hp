<?php
$image_pc = $attributes['imagePc']['url'] ?? '';
$image_sp = $attributes['imageSp']['url'] ?? '';
$layout   = $attributes['layout'] ?? 'left';
$content  = $attributes['content'] ?? '';
?>

<div class="media-text-custom layout-<?php echo esc_attr($layout); ?>">
  <div class="media-text-custom__image">
    <?php if ($image_pc || $image_sp): ?>
      <picture>
        <?php if ($image_sp): ?>
          <source media="(max-width: 768px)" srcset="<?php echo esc_url($image_sp); ?>">
        <?php endif; ?>
        <?php if ($image_pc): ?>
          <img src="<?php echo esc_url($image_pc); ?>" alt="">
        <?php endif; ?>
      </picture>
    <?php endif; ?>
  </div>
  <p class="media-text-custom__content">
    <?php echo wp_kses_post($content); ?>
  </p>
</div>
