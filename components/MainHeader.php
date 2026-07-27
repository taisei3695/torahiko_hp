<?php

/**
 * メインのヘッダー
 */
?>
<header class="header">

  <div class="header-inner">

    <!-- ロゴ -->
    <a class="header-logo" href="<?php echo esc_url(home_url('/')); ?>">
      <img class="header-logo__img" loading="lazy" decoding="async" src="<?php echo get_template_directory_uri(); ?>/assets/images/public/logoBloack.png" alt="<?php bloginfo('name'); ?>" width="150" height="38">
    </a>

    <!-- グローバルメニュー -->
    <nav class="header-nav">
      <ul class="header-menu-list">
        <li class="header-menu-list__item">
          <a href="<?php echo home_url('/about'); ?>" class="header-menu-list__link js-menu-toggle" data-target="about">
            虎彦について
            <img class="header-menu-list__arrow" loading="lazy" decoding="async" src="<?php echo get_template_directory_uri(); ?>/assets/images/public/downwardBlackArrow.svg" alt="" width="17" height="13">
          </a>
        </li>
        <li class="header-menu-list__item">
          <a href="<?php echo home_url('/product-guide'); ?>" class="header-menu-list__link js-menu-toggle" data-target="product">
            商品一覧
            <img class="header-menu-list__arrow" loading="lazy" decoding="async" src="<?php echo get_template_directory_uri(); ?>/assets/images/public/downwardBlackArrow.svg" alt="" width="17" height="13">
          </a>
        </li>
        <li class="header-menu-list__item">
          <a href="https://shop.cake-cake.net/torahiko/index.phtml" class="header-menu-list__link">
            オンラインショップ
          </a>
        </li>
        <li class="header-menu-list__item">
          <a href="<?php echo home_url('/anko'); ?>" class="header-menu-list__link">
            あんこを知る
          </a>
        </li>
        <li class="header-menu-list__item">
          <a href="<?php echo home_url('/lowcarb'); ?>" class="header-menu-list__link">
            低糖質を知る
          </a>
        </li>
        <li class="header-menu-list__item">
          <a href="<?php echo get_post_type_archive_link('event'); ?>" class="header-menu-list__link">
            虎彦サロン・イベントについて
          </a>
        </li>
        <li class="header-menu-list__item">
          <a href="<?php echo get_post_type_archive_link('news'); ?>" class="header-menu-list__link">
            お知らせ
          </a>
        </li>
        <li class="header-menu-list__item">
          <a href="<?php echo home_url('/wholesale'); ?>" class="header-menu-list__link">
            企業の方へ
          </a>
        </li>
        <li class="header-menu-list__item">
          <a href="<?php echo home_url('/contact'); ?>" class="header-menu-list__link">
            お問い合わせ
          </a>
        </li>
      </ul>
    </nav>

    <div class="header-sp-block">
      <div class="header-sp-block__links">
        <a href="https://shop.cake-cake.net/torahiko/index.phtml" target="_blank">
          <!-- オンラインショップ -->
          <img loading="lazy" decoding="async" src="<?php echo get_template_directory_uri(); ?>/assets/images/public/shoppingCartBlack.svg" alt="ショッピングカートアイコン" width="15" height="15">
        </a>
        <a href="<?php echo home_url('/contact'); ?>">
          <!-- お問い合わせ -->
          <img loading="lazy" decoding="async" src="<?php echo get_template_directory_uri(); ?>/assets/images/public/emailBlack.svg" alt="手紙アイコン" width="15" height="15">
        </a>
      </div>
      <!-- ハンバーガーボタン -->
      <button
        class="hamburger-icon"
        aria-label="メニューを開く">
        <svg width="20" height="13" viewBox="0 0 20 13" fill="none" xmlns="http://www.w3.org/2000/svg">
          <line y1="0.5" x2="20" y2="0.5" stroke="black" />
          <line y1="6.5" x2="20" y2="6.5" stroke="black" />
          <line y1="12.5" x2="20" y2="12.5" stroke="black" />
        </svg>
      </button>
    </div>

  </div><!-- /.header-inner -->

  <!-- ============================= -->
  <!-- サブメニューエリア -->
  <!-- ============================= -->
  <div class="header-dropdown" data-dropdown="about">
    <div class="header-dropdown__inner">
      <div class="header-dropdown__section">
        <p class="header-dropdown__title">虎彦について</p>
        <ul class="header-dropdown__list header-dropdown__list--flex">
          <li><a href="<?php echo home_url('/about/#about-message'); ?>">社長のメッセージ</a></li>
          <li><a href="<?php echo home_url('/about/#about-history'); ?>">虎彦の歴史</a></li>
          <li><a href="<?php echo home_url('/about/#company-info'); ?>">企業情報</a></li>
        </ul>
      </div>
    </div>

    <ul class="header-dropdown__side">
      <li>
        <a href="https://shop.cake-cake.net/torahiko/index.phtml" target="_blank">
          <img class="header-dropdown__side-icon" loading="lazy" decoding="async" src="<?php echo get_template_directory_uri(); ?>/assets/images/public/shoppingCart.svg" alt="ショッポングカートアイコン" width="18" height="18">
          オンラインショップ
        </a>
      </li>
      <li>
        <a href="<?php echo home_url('/contact'); ?>">
          <img class="header-dropdown__side-icon" loading="lazy" decoding="async" src="<?php echo get_template_directory_uri(); ?>/assets/images/public/email.svg" alt="手紙アイコン" width="18" height="18">
          お問い合わせ
        </a>
      </li>
    </ul>
  </div>

  <div class="header-dropdown" data-dropdown="product">
    <div class="header-dropdown__inner">

      <div class="header-dropdown__section">
        <p class="header-dropdown__title">商品ラインナップ</p>
        <?php
        wp_nav_menu([
          'theme_location' => 'products',
          'container' => false,
          'menu_class' => 'header-dropdown__list',
          'fallback_cb' => false
        ]);
        ?>
      </div>

      <div class="header-dropdown__section">
        <p class="header-dropdown__title">用途から選ぶ</p>
        <?php
        wp_nav_menu([
          'theme_location' => 'product-info',
          'container' => false,
          'menu_class' => 'header-dropdown__list header-dropdown__list--flex',
          'fallback_cb' => false
        ]);
        ?>
      </div>

    </div>

    <ul class="header-dropdown__side">
      <li>
        <a href="https://shop.cake-cake.net/torahiko/index.phtml" target="_blank">
          <img class="header-dropdown__side-icon" loading="lazy" decoding="async" src="<?php echo get_template_directory_uri(); ?>/assets/images/public/shoppingCart.svg" alt="" width="18" height="18">
          オンラインショップ
        </a>
      </li>
      <li>
        <a href="<?php echo home_url('/contact'); ?>">
          <img class="header-dropdown__side-icon" loading="lazy" decoding="async" src="<?php echo get_template_directory_uri(); ?>/assets/images/public/email.svg" alt="" width="18" height="18">
          お問い合わせ
        </a>
      </li>
    </ul>
  </div>

  <!-- ============================= -->
  <!-- SPメニューエリア(ハンバーガーメニュー) -->
  <!-- ============================= -->
  <nav class="header-sp-menu">
    <div class="header-sp-menu-top">
      <button
        class="hamburger-icon"
        aria-label="メニューを閉じる">
        <svg width="20" height="12" viewBox="0 0 20 12" fill="none" xmlns="http://www.w3.org/2000/svg">
          <line x1="1.25457" y1="11.1736" x2="18.2155" y2="0.575247" stroke="black" />
          <line x1="1.26496" y1="0.575976" x2="18.2259" y2="11.1744" stroke="black" />
        </svg>
      </button>
    </div>

    <div class="header-sp-menu__inner">

      <!-- ============================= -->
      <!-- 虎彦について -->
      <!-- ============================= -->
      <div class="header-sp-menu__details">
        <div class="header-sp-menu__link header-sp-menu__summary">
          <a href="<?php echo home_url('/about'); ?>">虎彦について</a>
          <img class="header-sp-menu__arrow" loading="lazy" decoding="async"
            src="<?php echo get_template_directory_uri(); ?>/assets/images/public/leftPointingBlackArrow.svg"
            alt=""
            width="7" height="3">
        </div>
        <div class="header-sp-menu__content">
          <div class="header-sp-menu__section">
            <p class="header-sp-menu__title">虎彦とは</p>
            <div class="header-sp-menu__links">
              <a href="<?php echo home_url('/about/#about-message'); ?>">社長のメッセージ</a>
              <a href="<?php echo home_url('/about/#about-history'); ?>">虎彦の歴史</a>
              <a href="<?php echo home_url('/about/#company-info'); ?>">企業情報</a>
            </div>
          </div>
        </div>
      </div>

      <!-- ============================= -->
      <!-- 商品一覧 -->
      <!-- ============================= -->
      <div class="header-sp-menu__details">
        <div class="header-sp-menu__link header-sp-menu__summary">
          <a href="<?php echo home_url('/product-guide'); ?>">商品一覧</a>
          <img class="header-sp-menu__arrow" loading="lazy" decoding="async"
            src="<?php echo get_template_directory_uri(); ?>/assets/images/public/leftPointingBlackArrow.svg"
            alt=""
            width="7" height="3">
        </div>

        <div class="header-sp-menu__content">

          <div class="header-sp-menu__section">
            <p class="header-sp-menu__title">商品ラインナップ</p>
            <?php
            wp_nav_menu([
              'theme_location' => 'products',
              'container' => false,
              'menu_class' => 'header-sp-menu__links',
              'fallback_cb' => false
            ]);
            ?>

          </div>

          <div class="header-sp-menu__section">
            <p class="header-sp-menu__title">用途から選ぶ</p>
            <?php
            wp_nav_menu([
              'theme_location' => 'product-info',
              'container' => false,
              'menu_class' => 'header-sp-menu__links',
              'fallback_cb' => false
            ]);
            ?>
          </div>

        </div>
      </div>

      <!-- ============================= -->
      <!-- 通常リンク -->
      <!-- ============================= -->
      <a href="https://shop.cake-cake.net/torahiko/index.phtml" class="header-sp-menu__link" target="_blank">
        オンラインショップ
        <img class="header-sp-menu__arrow" loading="lazy" decoding="async"
          src="<?php echo get_template_directory_uri(); ?>/assets/images/public/leftPointingBlackArrow.svg"
          alt="ページを見る矢印" width="7" height="3">
      </a>

      <a href="<?php echo home_url('/anko'); ?>" class="header-sp-menu__link">
        あんこを知る
        <img class="header-sp-menu__arrow" loading="lazy" decoding="async"
          src="<?php echo get_template_directory_uri(); ?>/assets/images/public/leftPointingBlackArrow.svg"
          alt="ページを見る矢印" width="7" height="3">
      </a>

      <a href="<?php echo home_url('/lowcarb'); ?>" class="header-sp-menu__link">
        低糖質を知る
        <img class="header-sp-menu__arrow" loading="lazy" decoding="async"
          src="<?php echo get_template_directory_uri(); ?>/assets/images/public/leftPointingBlackArrow.svg"
          alt="ページを見る矢印" width="7" height="3">
      </a>

      <a href="<?php echo get_post_type_archive_link('event'); ?>" class="header-sp-menu__link">
        虎彦サロン・イベントについて
        <img class="header-sp-menu__arrow" loading="lazy" decoding="async"
          src="<?php echo get_template_directory_uri(); ?>/assets/images/public/leftPointingBlackArrow.svg"
          alt="ページを見る矢印" width="7" height="3">
      </a>

      <a href="<?php echo home_url('/news'); ?>" class="header-sp-menu__link">
        お知らせ
        <img class="header-sp-menu__arrow" loading="lazy" decoding="async"
          src="<?php echo get_template_directory_uri(); ?>/assets/images/public/leftPointingBlackArrow.svg"
          alt="ページを見る矢印" width="7" height="3">
      </a>

      <a href="<?php echo home_url('/wholesale'); ?>" class="header-sp-menu__link">
        企業の方へ
        <img class="header-sp-menu__arrow" loading="lazy" decoding="async"
          src="<?php echo get_template_directory_uri(); ?>/assets/images/public/leftPointingBlackArrow.svg"
          alt="ページを見る矢印" width="7" height="3">
      </a>

      <!-- ============================= -->
      <!-- 下部リンク（固定2つ） -->
      <!-- ============================= -->
      <a href="https://shop.cake-cake.net/torahiko/index.phtml" class="header-sp-menu__link" target="_blank">
        <img class="header-sp-menu__icon"
          loading="lazy" decoding="async"
          src="<?php echo get_template_directory_uri(); ?>/assets/images/public/shoppingCart.svg"
          alt="ショッピングカートアイコン" width="18" height="18">
        オンラインショップ
      </a>

      <a href="<?php echo home_url('/contact'); ?>" class="header-sp-menu__link">
        <img class="header-sp-menu__icon"
          loading="lazy" decoding="async"
          src="<?php echo get_template_directory_uri(); ?>/assets/images/public/email.svg"
          alt="手紙アイコン" width="15" height="15">
        お問い合わせ
      </a>

      <a href="<?php echo home_url('/contact-company'); ?>" class="header-sp-menu__link">
        <img class="header-sp-menu__icon"
          loading="lazy" decoding="async"
          src="<?php echo get_template_directory_uri(); ?>/assets/images/public/company.svg"
          alt="会社アイコン" width="15" height="15">
        法人向けお問い合わせ
      </a>

    </div>

  </nav>
</header>

<div class="overlay"></div>