<?php
/**
 * お知らせ詳細
 */

?>
<?php
$no_img_url = get_template_directory_uri() . '/assets/images/public/noImg.png';
$thumb_url  = has_post_thumbnail()
  ? get_the_post_thumbnail_url(get_the_ID(), 'full')
  : $no_img_url;
?>
<?php get_header(); ?>

<?php get_template_part('components/Breadcrumbs'); ?>

<main class="main">
  <article class="s-news">
    <div class="s-news__inner">
      
      <header class="s-news__header">
        <?php 
        // 見出し
        get_template_part('components/Heading', null, [
          'tag'   => 'h1',
          'type'  => 'h1',
          'text'  => get_the_title(),
          'class' =>  's-news__info-box',
        ]);
        ?>

        <time class="s-news__date"
              datetime="<?php echo esc_attr(get_the_date('c')); ?>">
          <?php echo esc_html(get_the_date('Y.m.d')); ?>
        </time>
      </header>

      <div class="s-news__body">
        
        <figure class="s-news__thumb">
          <img
            src="<?php echo esc_url($thumb_url); ?>"
            alt="<?php echo esc_attr(get_the_title()); ?>"
            width="880"
            height="451"
            loading="lazy"
            decoding="async"
          >
        </figure>

        <div class="s-news__content">
          <?php the_content(); ?>
        </div>
      </div>
    </div>
  </article>
  <div class="s-news-footer">
    <div class="s-news-footer__inner">
      <!-- ===== 前後の記事リンク ===== -->
      <?php
      $prev_post = get_previous_post();
      $next_post = get_next_post();

      get_template_part('components/PaginationNav', null, [
        'prev' => !empty($prev_post) ? [
          'url'  => get_permalink($prev_post->ID),
          'text' => '前の<span class="pc-only">お知らせ</span><span class="sp-only-inline">ページ</span>を見る',
        ] : null,
        'next' => !empty($next_post) ? [
          'url'  => get_permalink($next_post->ID),
          'text' => '次の<span class="pc-only">お知らせ</span><span class="sp-only-inline">ページ</span>を見る',
        ] : null,
      ]);
      ?>

      <?php get_template_part('components/BorderButton', null, [
      'text' => 'お知らせ一覧に戻る',
      'url'  => '/news',
      'class' => 's-news-footer__button'
      ]); 
      ?>
    </div>
  </div>
</main>

<?php get_footer(); ?>
