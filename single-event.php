<?php
/**
 * イベント詳細
 */

?>
<?php
$no_img_url = get_template_directory_uri() . '/assets/images/public/noImg.png';
$thumb_url  = has_post_thumbnail()
  ? get_the_post_thumbnail_url(get_the_ID(), 'full')
  : $no_img_url;


// ✅ イベント期間フィールドの取得
$event_period = get_field('event_period');
if ($event_period && isset($event_period['event_starts'], $event_period['event_ends'])) {
    $start_date = $event_period['event_starts'];
    $end_date   = $event_period['event_ends'];
    $event_info = "{$start_date}~{$end_date}";
} else {
    $event_info = '無期限';
}
?>
<?php get_header(); ?>

<?php get_template_part('components/Breadcrumbs'); ?>

<main class="main">
  <article class="s-event">
    <div class="s-event__inner">
      
      <header class="s-event__header">
        <?php 
        // 見出し
        get_template_part('components/Heading', null, [
          'tag'   => 'h1',
          'type'  => 'h1',
          'text'  => get_the_title(),
          'class' => 's-event__heading',
        ]);
        ?>

      <?php 
        // InfoBoxコンポーネントを呼び出し
        get_template_part('components/InfoBox', null, [
          'text'  => '開催期間',
          'text2' =>  $event_info,
          'class' =>  's-event__info-box',
        ]);
      ?>
      </header>

      <div class="s-event__body">
        
        <figure class="s-event__thumb">
          <img
            src="<?php echo esc_url($thumb_url); ?>"
            alt="<?php echo esc_attr(get_the_title()); ?>"
            width="880"
            height="451"
            loading="lazy"
            decoding="async"
          >
        </figure>

        <div class="s-event__content">
          <?php the_content(); ?>
        </div>
      </div>
    </div>
  </article>
  <div class="s-event-footer">
    <div class="s-event-footer__inner">

      <?php get_template_part('components/GradationButton', null, [
      'text' => 'お問合せ',
      'url'  => '/contact',
      'class' => 's-event-footer__bor-button'
      ]); 
      ?>

      <!-- ===== 前後の記事リンク ===== -->
      <?php
      $prev_post = get_previous_post();
      $next_post = get_next_post();

      get_template_part('components/PaginationNav', null, [
        'prev' => !empty($prev_post) ? [
          'url'  => get_permalink($prev_post->ID),
          'text' => '前の<span class="pc-only">イベント</span><span class="sp-only-inline">ページ</span>を見る',
        ] : null,
        'next' => !empty($next_post) ? [
          'url'  => get_permalink($next_post->ID),
          'text' => '次の<span class="pc-only">イベント</span><span class="sp-only-inline">ページ</span>を見る',
        ] : null,
      ]);
      ?>

      <?php get_template_part('components/BorderButton', null, [
      'text' => 'イベント一覧に戻る',
      'url'  => '/event',
      'class' => 's-event-footer__button'
      ]); 
      ?>
    </div>
  </div>
</main>

<?php get_footer(); ?>
