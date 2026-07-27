<?php
/**
 * Learn About（〇〇について知る）ブロックパターン登録（画像置換対応・WP6.2対応）
 */

// function mytheme_register_learn_about_patterns() {

//     // ===============================
//     // カテゴリ登録
//     // ===============================
//     register_block_pattern_category(
//         'learn-about',
//         [ 'label' => '〇〇について知るセクション' ]
//     );

//     // ===============================
//     // 画像IDを自動取得 or 登録
//     // ===============================
//     $image_names = [
//         'LearnAbout1.png',
//         'LearnAbout2.png',
//         'LearnAbout3.png',
//         'LearnAbout4.png',
//         'LearnAbout5.png',
//     ];

//     $image_ids = [];
//     foreach ($image_names as $img_name) {
//         $file_path = get_template_directory() . '/assets/images/LearnAbout/' . $img_name;
//         $file_url  = get_template_directory_uri() . '/assets/images/LearnAbout/' . $img_name;

//         $query = new WP_Query([
//             'post_type'      => 'attachment',
//             'post_status'    => 'inherit',
//             'posts_per_page' => 1,
//             'title'          => pathinfo($img_name, PATHINFO_FILENAME),
//         ]);
//         $attachment = $query->have_posts() ? $query->posts[0] : null;

//         if (!$attachment && file_exists($file_path)) {
//             $filetype = wp_check_filetype(basename($file_path), null);
//             $attachment_data = [
//                 'guid'           => $file_url,
//                 'post_mime_type' => $filetype['type'],
//                 'post_title'     => pathinfo($img_name, PATHINFO_FILENAME),
//                 'post_content'   => '',
//                 'post_status'    => 'inherit'
//             ];
//             $attach_id = wp_insert_attachment($attachment_data, $file_path);
//             require_once(ABSPATH . 'wp-admin/includes/image.php');
//             $attach_data = wp_generate_attachment_metadata($attach_id, $file_path);
//             wp_update_attachment_metadata($attach_id, $attach_data);
//             $image_ids[$img_name] = $attach_id;
//         } else {
//             $image_ids[$img_name] = $attachment ? $attachment->ID : 0;
//         }
//     }

//     // ===============================
//     // 5パターン登録
//     // ===============================
//     $patterns = [

//         // ① column + gap-32
//         'learn-about-column-gap' => [
//             'title' => 'Learn About（縦並び・gap-32）',
//             'content' => '
//                 <!-- wp:group {"className":"learn-about__block learn-about__block--column learn-about__block--gap-32"} -->
//                 <div class="wp-block-group learn-about__block learn-about__block--column learn-about__block--gap-32">
//                     <!-- wp:image {"id":' . $image_ids['LearnAbout5.png'] . ',"sizeSlug":"large","linkDestination":"none","className":"learn-about__img is-style-picture-switch"} /-->
//                     <!-- wp:paragraph {"placeholder":"テキストを入力してください","className":"learn-about__text"} -->
//                     <p class="learn-about__text">ここにテキストを入力してください。</p>
//                     <!-- /wp:paragraph -->
//                 </div>
//                 <!-- /wp:group -->',
//         ],

//         // ② row-reverse
//         'learn-about-row-reverse' => [
//             'title' => 'Learn About（横並び・反転）',
//             'content' => '
//                 <!-- wp:group {"className":"learn-about__block learn-about__block--row-reverse"} -->
//                 <div class="wp-block-group learn-about__block learn-about__block--row-reverse">
//                     <!-- wp:image {"id":' . $image_ids['LearnAbout1.png'] . ',"sizeSlug":"large","linkDestination":"none","className":"learn-about__img is-style-picture-switch"} /-->
//                     <!-- wp:paragraph {"placeholder":"テキストを入力してください","className":"learn-about__text"} -->
//                     <p class="learn-about__text">ここにテキストを入力してください。</p>
//                     <!-- /wp:paragraph -->
//                 </div>
//                 <!-- /wp:group -->',
//         ],

//         // ③ row
//         'learn-about-row' => [
//             'title' => 'Learn About（横並び）',
//             'content' => '
//                 <!-- wp:group {"className":"learn-about__block learn-about__block--row"} -->
//                 <div class="wp-block-group learn-about__block learn-about__block--row">
//                     <!-- wp:image {"id":' . $image_ids['LearnAbout3.png'] . ',"sizeSlug":"large","linkDestination":"none","className":"learn-about__img is-style-picture-switch"} /-->
//                     <!-- wp:paragraph {"placeholder":"テキストを入力してください","className":"learn-about__text"} -->
//                     <p class="learn-about__text">ここにテキストを入力してください。</p>
//                     <!-- /wp:paragraph -->
//                 </div>
//                 <!-- /wp:group -->',
//         ],

//         // ④ sp-column-reverse
//         'learn-about-sp-column-reverse' => [
//             'title' => 'Learn About（SP反転）',
//             'content' => '
//                 <!-- wp:group {"className":"learn-about__block learn-about__block--row-reverse learn-about__block--sp-column-reverse"} -->
//                 <div class="wp-block-group learn-about__block learn-about__block--row-reverse learn-about__block--sp-column-reverse">
//                     <!-- wp:image {"id":' . $image_ids['LearnAbout2.png'] . ',"sizeSlug":"large","linkDestination":"none","className":"learn-about__img is-style-picture-switch"} /-->
//                     <!-- wp:paragraph {"placeholder":"テキストを入力してください","className":"learn-about__text"} -->
//                     <p class="learn-about__text">ここにテキストを入力してください。</p>
//                     <!-- /wp:paragraph -->
//                 </div>
//                 <!-- /wp:group -->',
//         ],

//         // ⑤ column + sp-aspect
//         'learn-about-column-sp-aspect' => [
//             'title' => 'Learn About（縦並び・SPアスペクト）',
//             'content' => '
//                 <!-- wp:group {"className":"learn-about__block learn-about__block--column"} -->
//                 <div class="wp-block-group learn-about__block learn-about__block--column">
//                     <!-- wp:paragraph {"placeholder":"テキストを入力してください","className":"learn-about__text"} -->
//                     <p class="learn-about__text">ここにテキストを入力してください。</p>
//                     <!-- /wp:paragraph -->
//                     <!-- wp:image {"id":' . $image_ids['LearnAbout4.png'] . ',"sizeSlug":"large","linkDestination":"none","className":"learn-about__img learn-about__img--sp-aspect-375-320 is-style-picture-switch"} /-->
//                     <!-- wp:paragraph {"placeholder":"テキストを入力してください","className":"learn-about__text"} -->
//                     <p class="learn-about__text">ここにテキストを入力してください。</p>
//                     <!-- /wp:paragraph -->
//                 </div>
//                 <!-- /wp:group -->',
//         ],

//     ];

//     foreach ($patterns as $name => $pattern) {
//         register_block_pattern('mytheme/' . $name, [
//             'title'       => $pattern['title'],
//             'categories'  => ['learn-about'],
//             'content'     => $pattern['content'],
//         ]);
//     }
// }
// add_action('init', 'mytheme_register_learn_about_patterns');


// // =================================================
// // render_block で picture に差し替え（管理画面置換対応）
// // =================================================
// add_filter('render_block', function ($block_content, $block) {

//     if ($block['blockName'] === 'core/image' && strpos($block_content, 'is-style-picture-switch') !== false) {
//         if (preg_match('/<img[^>]+src="([^"]+)"/', $block_content, $m)) {
//             $src = $m[1];
//             $src_sp   = preg_replace('/(\.[^.]+)$/', '-sp$1', $src);
//             $src_webp = preg_replace('/(\.[^.]+)$/', '.webp', $src);

//             $picture = '<picture class="learn-about__img-picture">
//                 <source srcset="' . esc_url($src_webp) . '" type="image/webp">
//                 <source srcset="' . esc_url($src_sp) . '" media="(max-width: 768px)">
//                 <img src="' . esc_url($src) . '" alt="">
//             </picture>';

//             $block_content = preg_replace('/<img[^>]+>/', $picture, $block_content);
//         }
//     }

//     return $block_content;
// }, 10, 2);
