<?php
/**
 * イベントブロック
 * 使用例：
 * <?php get_template_part('components/EventBlock'); ?>
 */
?>
<div class="event-block__content">
    <!-- ====== 最新イベント（1件） ====== -->
    <div class="event-block__card">
        <?php
        $latest_event = new WP_Query([
        'post_type'      => 'event',
        'posts_per_page' => 1,
        'orderby'        => 'date',
        'order'          => 'DESC',
        ]);
        if ( $latest_event->have_posts() ) :
        while ( $latest_event->have_posts() ) :
            $latest_event->the_post();

            // 抜粋を末尾の"..."を除いて88文字に制限
            $excerpt = get_the_excerpt();
            $excerpt = mb_substr( $excerpt, 0, 100 ) . '…';

            // ✅ イベント期間フィールドの取得
            $event_period = get_field('event_period');
            if ($event_period && isset($event_period['event_starts'], $event_period['event_ends'])) {
                $start_date = $event_period['event_starts'];
                $end_date   = $event_period['event_ends'];
                $event_info = "{$start_date}~{$end_date}";
            } else {
                $event_info = '無期限';
            }

            get_template_part('components/EventCard', null, [
            'tag'   => 'h3',
            'title' => get_the_title(),
            'text'  => $excerpt,
            'info'  => $event_info,
            'url'   => get_permalink(),
            'img'   => get_the_post_thumbnail_url( get_the_ID(), 'medium' )
            ]);

        endwhile;
        wp_reset_postdata();
        endif;
        ?>
    </div>

    <!-- ====== イベントリスト（最新から2番目以降3件） ====== -->
    <div class="event-block__list">
        <?php
        $event_list = new WP_Query([
        'post_type'      => 'event',
        'posts_per_page' => 3,
        'offset'         => 1, // 最新1件を除外
        'orderby'        => 'date',
        'order'          => 'DESC',
        ]);
        if ( $event_list->have_posts() ) :
        while ( $event_list->have_posts() ) :
            $event_list->the_post();

            // カスタムフィールド(仮)
           $event_period = get_field('event_period');
            if ($event_period && isset($event_period['event_starts'], $event_period['event_ends'])) {
                $start_date = $event_period['event_starts'];
                $end_date   = $event_period['event_ends'];
                $event_info = "{$start_date}~{$end_date}";
            } else {
                $event_info = '無期限';
            }

            // 抜粋を88文字に制限
            $excerpt = get_the_excerpt();
            $excerpt = mb_substr( $excerpt, 0, 88 ) . '…';
            get_template_part('components/EventListItem', null, [
            'tag'   => 'h3',
            'title' => get_the_title(),
            'text'  => $excerpt,
            'info'  => $event_info,
            'url'   => get_permalink(),
            'img'   => get_the_post_thumbnail_url( get_the_ID(), 'medium' )
            ]);
        endwhile;
        wp_reset_postdata();
        endif;
        ?>
    </div>

    <!-- ====== SP専用リスト（最新4件） ====== -->
    <div class="event-block__list-sp">
        <?php
        $event_list_sp = new WP_Query([
        'post_type'      => 'event',
        'posts_per_page' => 4,
        'orderby'        => 'date',
        'order'          => 'DESC',
        ]);
        if ( $event_list_sp->have_posts() ) :
        while ( $event_list_sp->have_posts() ) :
            $event_list_sp->the_post();

            // カスタムフィールド(仮)
            $event_info = '2025.07.21〜2025.08.3';

            // 抜粋を88文字に制限
            $excerpt = get_the_excerpt();
            $excerpt = mb_substr( $excerpt, 0, 88 ) . '…';
            get_template_part('components/EventListItem', null, [
            'tag'   => 'h3',
            'title' => get_the_title(),
            'text'  => $excerpt,
            'info'  => $event_info,
            'url'   => get_permalink(),
            'img'   => get_the_post_thumbnail_url( get_the_ID(), 'medium' )
            ]);
        endwhile;
        wp_reset_postdata();
        endif;
        ?>
    </div>
</div>