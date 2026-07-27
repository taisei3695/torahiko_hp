<?php
/**
 * パンくずリスト
 * 使用例：
 * <?php get_template_part('components/breadcrumb'); ?>
 */

if (function_exists('custom_breadcrumb')) {
    custom_breadcrumb([
        'separator' => '/',
        'home_text' => 'home',
        'json' => true
    ]);
}
?>