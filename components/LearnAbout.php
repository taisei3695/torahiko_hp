<?php
/**
 * Learn About コンポーネント
 *
 * 使用例:
 * $learn_about_sections = [
 *     [
 *         'layout'      => 'column gap-32', // 'column gap-32', 'column', 'row', 'row-reverse', 'row-reverse sp-column-reverse  text-img-text' など
 *         'image'       => get_template_directory_uri() . '/assets/images/LearnAbout/LearnAbout5.png', // PC画像URL（必須）
 *         'image_sp'    => get_template_directory_uri() . '/assets/images/LearnAbout/LearnAbout5Sp.png', // SP画像URL（任意）
 *         'sp_aspect'   => false,             // true にすると learn-about__img--sp-aspect-375-320 が付く
 *         'text_top'    => '上段テキスト',
 *         'text_bottom' => '下段テキスト',    // 無ければ省略可
 *     ],
 *     [
 *         'layout'      => 'column',
 *         'image'       => get_template_directory_uri() . '/assets/images/LearnAbout/LearnAbout4.png',
 *         // 'image_sp' => '', // 省略可（SP画像なし）
 *         'sp_aspect'   => true,
 *         'text_top'    => '上段テキスト',
 *         // 'text_bottom' => '下段テキスト', // 省略可
 *     ],
 *     [
 *         'layout'      => 'column text-img-text',
 *         'image'       => get_template_directory_uri() . '/assets/images/LearnAbout/LearnAbout4.png',
 *         'image_sp'    => get_template_directory_uri() . '/assets/images/LearnAbout/LearnAbout4Sp.png',
 *         'sp_aspect'   => true,
 *         'text_top'    => '上段テキスト',
 *         'text_bottom' => '下段テキスト',
 *     ],
 * ];
 * get_template_part('components/LearnAbout', null, ['sections' => $learn_about_sections]);
 */

function mytheme_render_learn_about(array $sections) {
    if (empty($sections)) return;

    echo '<div class="learn-about"><div class="learn-about__inner">';

    foreach ($sections as $section) {

        // -----------------------------
        // 受け取りデータ
        // -----------------------------
        $layout      = !empty($section['layout']) ? $section['layout'] : 'column';
        $image_pc    = !empty($section['image']) ? esc_url($section['image']) : '';
        $image_sp    = !empty($section['image_sp']) ? esc_url($section['image_sp']) : '';
        $sp_aspect   = !empty($section['sp_aspect']);
        $text_top    = !empty($section['text_top']) ? $section['text_top'] : '';
        $text_bottom = !empty($section['text_bottom']) ? $section['text_bottom'] : '';

        // -----------------------------
        // layout modifier class 生成
        // -----------------------------
        $layout_parts = array_filter(array_map('trim', explode(' ', $layout)));

        $layout_modifiers = '';
        foreach ($layout_parts as $part) {
            if ($part === 'text-img-text') continue; // ★ 除外
            $layout_modifiers .= ' learn-about__block--' . esc_attr($part);
        }

        echo '<div class="learn-about__block' . $layout_modifiers . '">';

        // -----------------------------
        // レイアウト分岐
        // -----------------------------

        // ① text → image → text の特殊レイアウト
        if ($layout === 'column text-img-text') {

            // 上段テキスト
            if ($text_top) {
                echo '<p class="learn-about__text">' . wp_kses_post($text_top) . '</p>';
            }

            // 画像
            if ($image_pc) {
                echo '<figure class="learn-about__img' . ($sp_aspect ? ' learn-about__img--sp-aspect-375-320' : '') . '">';
                echo '<picture class="learn-about__img-picture">';
                if ($image_sp) {
                    echo '<source srcset="' . $image_sp . '" media="(max-width: 768px)">';
                }
                echo '<img src="' . $image_pc . '" alt="" loading="lazy" decoding="async">';
                echo '</picture>';
                echo '</figure>';
            }

            // 下段テキスト
            if ($text_bottom) {
                echo '<p class="learn-about__text">' . wp_kses_post($text_bottom) . '</p>';
            }

        } else {
            // ② 通常レイアウト

            // 画像
            if ($image_pc) {
                echo '<figure class="learn-about__img' . ($sp_aspect ? ' learn-about__img--sp-aspect-375-320' : '') . '">';
                echo '<picture class="learn-about__img-picture">';
                if ($image_sp) {
                    echo '<source srcset="' . $image_sp . '" media="(max-width: 768px)">';
                }
                echo '<img src="' . $image_pc . '" alt="" loading="lazy" decoding="async">';
                echo '</picture>';
                echo '</figure>';
            }

            // 上段テキスト
            if ($text_top) {
                echo '<p class="learn-about__text">' . wp_kses_post($text_top) . '</p>';
            }

            // 下段テキスト
            if ($text_bottom) {
                echo '<p class="learn-about__text">' . wp_kses_post($text_bottom) . '</p>';
            }
        }

        echo '</div>'; // .learn-about__block
    }

    echo '</div></div>'; // .learn-about__inner, .learn-about
}

