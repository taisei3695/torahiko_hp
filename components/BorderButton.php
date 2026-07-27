<?php
/**
 * 長方形ボタン
 *
 * 使用例：
 * get_template_part('components/BorderButton', null, [
 *   'text' => '虎彦について',
 *   'url'  => /about,
 *   'class' => 'class-name',
 *   'target_blank' => true // 外部リンク用
 * ]);
 */

$text  = $args['text']  ?? '';
$url   = $args['url']   ?? '#';
$class = $args['class'] ?? '';
$target_blank = $args['target_blank'] ?? false;

// URLが外部リンクか内部リンクかを判定
if ($url && !preg_match('/^(https?:)?\/\//', $url)) {
  // 相対パスなら home_url() を付与
  $url = home_url($url);
}

// target, rel を条件で付与
$target_attr = $target_blank ? ' target="_blank" rel="noopener noreferrer"' : '';
?>

<a class="bor-btn <?php echo esc_attr($class); ?>"
   href="<?php echo esc_url($url); ?>"<?php echo $target_attr; ?>>
  <span class="bor-btn-text"><?php echo esc_html($text); ?></span>
  <svg class="bor-btn__icon" width="9" height="14" viewBox="0 0 9 14" fill="none" xmlns="http://www.w3.org/2000/svg">
    <path d="M0.707031 0.707153L6.70703 6.70715L0.707031 12.7072" stroke="#B29360" stroke-width="2"/>
  </svg>
</a>
