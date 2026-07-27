<?php
// single-product_page.php
header('X-Robots-Tag: noindex, nofollow');
global $wp_query;
$wp_query->set_404();
status_header(404);
get_template_part(404);
exit();
