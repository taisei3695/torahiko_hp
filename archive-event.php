<?php
/**
 * 虎彦サロン・イベントについて(一覧)
 */
?>
<?php get_header(); ?>

<?php get_template_part('components/Breadcrumbs'); ?>

<main class="main">
    <?php
    get_template_part('components/PageHero', null, [
        'title' => '虎彦サロン・イベント<br class="sp-only">について',
        'is_archive' => true,
    ]);
    ?>

    <section class="a-event">
        <div class="a-event__inner">

            <!-- ====== 投稿リスト（8件ずつ） ====== -->
            <div class="a-event__list">
                <?php
                // 現在のページ番号を取得
                $paged = get_query_var('paged') ? get_query_var('paged') : 1;

                // 投稿を8件ずつ取得
                $event_query = new WP_Query([
                    'post_type'      => 'event',
                    'posts_per_page' => 8,
                    'orderby'        => 'date',
                    'order'          => 'DESC',
                    'paged'          => $paged,
                ]);

                if ($event_query->have_posts()) :
                    while ($event_query->have_posts()) :
                        $event_query->the_post();

                         // 抜粋を末尾の"..."を除いて88文字に制限
                        $excerpt = get_the_excerpt();
                        $excerpt = mb_substr($excerpt, 0, 100) . '…';

                        // ✅ イベント期間フィールドの取得
                        $event_period = get_field('event_period');
                        if ($event_period && isset($event_period['event_starts'], $event_period['event_ends'])) {
                            $start_date = $event_period['event_starts'];
                            $end_date   = $event_period['event_ends'];
                            $event_info = "{$start_date}~{$end_date}";
                        } else {
                            $event_info = '無期限';
                        }


                        get_template_part('components/EventListItem', null, [
                            'tag'   => 'h3',
                            'title' => get_the_title(),
                            'text'  => $excerpt,
                            'info'  => $event_info,
                            'url'   => get_permalink(),
                            'img'   => get_the_post_thumbnail_url(get_the_ID(), 'medium')
                        ]);
                    endwhile;
                    wp_reset_postdata();
                else :
                    echo '<p>イベントはまだありません。</p>';
                endif;
                ?>
            </div>

            <?php
            $max_page = $event_query->max_num_pages;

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
