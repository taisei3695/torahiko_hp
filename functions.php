<?php
// ファイルの読み込みなど設定する部分
require get_template_directory() . '/inc/enqueue.php';
// テーマサポート・メニュー登録など
require get_template_directory() . '/inc/setup.php';
// カスタム投稿タイプなどの設定
require get_template_directory() . '/inc/custom-post-types.php';
// オリジナルのカスタムフィールドを設定(ループフィールドなど)
require get_template_directory() . '/inc/custom-field.php';
// ブックパターン登録
// require get_template_directory() . '/inc/block-patterns.php';
// コンタクトフォーム用
require get_template_directory() . '/inc/contact-form.php';
// フロント側ロジック
require get_template_directory() . '/inc/template-functions.php';
