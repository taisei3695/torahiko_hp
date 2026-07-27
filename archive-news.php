<?php
/**
 * ニュース一覧
 */
?>

<?php get_header(); ?>

<?php get_template_part('components/Breadcrumbs'); ?>

<main class="main">

  <?php
  get_template_part('components/PageHero', null, [
      'title' => 'お知らせについて',
      'is_archive' => true,
  ]);
  ?>

  <section class="a-news">
    <div class="a-news__inner">
      <div class="a-news__list">
        <?php
        // 現在のページ番号を取得
        $paged = get_query_var('paged') ? get_query_var('paged') : 1;

        // 投稿を10件ずつ取得
        $news_query = new WP_Query([
          'post_type'      => 'news',
          'posts_per_page' => 10,
          'orderby'        => 'date',
          'order'          => 'DESC',
          'paged'          => $paged,
        ]);

        if ($news_query->have_posts()) :
          while ($news_query->have_posts()) :
            $news_query->the_post();

            get_template_part('components/NewsListItem', null, [
              'tag'       => 'h3',
              'time'      => get_the_date('Y.m.d'),
              'datetime'  => get_the_date('c'),
              'title'     => get_the_title(),
              'url'       => get_permalink(),
            ]);
          endwhile;
          wp_reset_postdata();
        else :
          echo '<p>お知らせはまだありません。</p>';
        endif;
        ?>
      </div>

      <?php
      // ページネーションロジックだけ自作
      $max_page = $news_query->max_num_pages;

      // 次と前のURLを計算
      $prev_url = ($paged > 1) ? get_pagenum_link($paged - 1) : '';
      $next_url = ($paged < $max_page) ? get_pagenum_link($paged + 1) : '';

      get_template_part('components/PaginationNav', null, [
        'prev' => !empty($prev_url) ? [
          'url'  => $prev_url,
          'text' => '前のページを見る',
        ] : null,
        'next' => !empty($next_url) ? [
          'url'  => $next_url,
          'text' => '次のページを見る',
        ] : null,
      ]);
      ?>

    </div>
  </section>
</main>

<?php get_footer(); ?>
