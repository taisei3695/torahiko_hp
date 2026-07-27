<?php
/**
 * 商品カテゴリー／タグ 共通テンプレート
 */
get_header();

get_template_part('components/Breadcrumbs');

$term = get_queried_object(); // 現在のタームオブジェクト
$term_name = esc_html($term->name);

// 「商品について」セクション用の固定ページ（product_page）を取得
// タームスラッグと同じスラッグを持つ product_page を探す想定
$product_page = get_page_by_path($term->slug, OBJECT, 'product_page');

// 商品紹介分カスタムフィールド
$product_description = get_field('product_description', $product_page->ID);
?>

<main class="main">

  <?php
  // ページヒーロー画像を固定ページのアイキャッチから取得
  $hero_img = '';
  $hero_img_sp = '';

  if ($product_page) {
    $hero_img = get_the_post_thumbnail_url($product_page->ID, 'full');

    // ACFでスマホ版ヒーロー画像を設定している場合
    $acf_hero_sp = get_field('page_hero_img_sp', $product_page->ID);
    if ($acf_hero_sp) {
      $hero_img_sp = is_array($acf_hero_sp) ? $acf_hero_sp['url'] : $acf_hero_sp;
    }
  }

  // PageHero呼び出し
  get_template_part('components/PageHero', null, [
    'title'   => $term_name,
    'img'     => $hero_img,
    'img_sp'  => $hero_img_sp,
  ]);
  ?>

  <?php if (have_posts()) : ?>
  <!-- 商品一覧セクション -->
  <section class="product-archive">
    <div class="product-archive__inner">
      <?php 
        get_template_part('components/Heading', null, [
          'text'  => $term_name . '一覧',
          'class' => 'product-archive__heading',
        ]); 
      ?>

      <?php if($product_description): ?>
      <p class="product-archive__description"><?php echo nl2br(esc_html($product_description)); ?></p>
      <?php endif; ?>

      <div class="product-archive__list">
        <?php while (have_posts()) : the_post(); ?>
          <?php
            // 商品外部リンクURL（ACFフィールド）
            $product_url = get_field('product_page');

            // 本文（整形付き）
            $content = apply_filters('the_content', get_the_content());

            // 保存方法の出力制御
            $show_preserve  = get_field('show_preserve');
            $preserve_types = get_field('preserve_types') ?: [];

          ?>
          <?php
            get_template_part('components/ProductCard', null, [
              'img'   => get_the_post_thumbnail_url(get_the_ID(), 'medium') ?: get_template_directory_uri() . '/assets/images/common/noimage.png',
              'title' => get_the_title(),
              'text'  => $content,
              'url'   => $product_url,
              'preserve' => [
                'show_preserve'  => $show_preserve,
                'preserve_types' => $preserve_types,
              ],
            ]);
          ?>
        <?php endwhile; ?>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <?php
  // 商品についてセクション
  if ($product_page) :
    $product_content = apply_filters('the_content', $product_page->post_content);
    if (trim(strip_tags($product_content)) !== '') : // 内容が空でなければ表示
  ?>
  <section class="product-about">
    <div class="product-about__inner">
      <?php 
        // ACFから見出しを取得（固定ページ側）
        $acf_heading = get_field('product_about_heading', $product_page->ID);

        // 見出しテキストを決定
        $heading_text = $acf_heading ?: $term_name . 'について';
        get_template_part('components/Heading', null, [
          'type'  => 'h2',
          'text'  => $heading_text,
          'class' => 'product-about__heading',
        ]); 
      ?>
      <div class="product-about__body">
        <?php echo $product_content; ?>
      </div>

        <?php get_template_part('components/GradationButton', null, [
        'text' => 'オンラインショップを見る',
        'url'  => 'https://shop.cake-cake.net/torahiko/',
        'class' => 'product-about__button',
        'target_blank' => true // 外部リンクならtrue
        ]); ?>

    </div>
  </section>
  <?php 
    endif;
  endif;
  ?>

</main>

<?php get_footer(); ?>
