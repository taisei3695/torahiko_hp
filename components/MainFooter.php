<?php

/**
 * メインのフッター
 */
?>

<footer class="footer">
  <div class="footer-inner">
    <div class="footer-left">
      <!-- ロゴ -->
      <a class="footer-logo" href="<?php echo esc_url(home_url('/')); ?>">
        <img class="footer-logo__img" loading="lazy" decoding="async" src="<?php echo get_template_directory_uri(); ?>/assets/images/public/logoWhite.png" alt="<?php bloginfo('name'); ?>" width="240" height="61">
      </a>
      <div class="footer-sns">
        <!-- facebook -->
        <a class="footer-sns__link" href="https://www.facebook.com/kazenokashi.torahiko" target="_blank">
          <img loading="lazy" decoding="async" src="<?php echo get_template_directory_uri(); ?>/assets/images/public/FacebookIcon.svg" alt="Facebook" width="38" height="38">
        </a>
        <!-- instagram -->
        <a class="footer-sns__link" href="https://www.instagram.com/kazenokashi_torahiko" target="_blank">
          <img loading="lazy" decoding="async" src="<?php echo get_template_directory_uri(); ?>/assets/images/public/InstagramIcon.svg" alt="Instagram" width="38" height="38">
        </a>
      </div>
    </div>
    <nav class="footer-menu">
      <!-- ============================= -->
      <!-- 虎彦について -->
      <!-- ============================= -->
      <details class="footer-menu__details">
        <summary class="footer-menu__link footer-menu__summary">
          <p>虎彦について</p>
          <img class="footer-menu__arrow" loading="lazy" decoding="async"
            src="<?php echo get_template_directory_uri(); ?>/assets/images/public/downwardWhiteArrow.svg"
            alt=""
            width="7" height="3">
        </summary>
        <div class="footer-menu__content">
          <a href="<?php echo home_url('/about'); ?>" class="footer-menu__title">虎彦とは？</a>
          <div class="footer-menu__section">
            <div class="footer-menu__links">
              <a href="<?php echo home_url('/about/#about-message'); ?>">社長のメッセージ</a>
              <a href="<?php echo home_url('/about/#about-history'); ?>">虎彦の歴史</a>
              <a href="<?php echo home_url('/about/#about-material'); ?>">原材料について</a>
            </div>
          </div>
        </div>
      </details>

      <!-- ============================= -->
      <!-- 用途から選ぶ -->
      <!-- ============================= -->
      <details class="footer-menu__details">
        <summary class="footer-menu__link footer-menu__summary">
          用途から選ぶ
          <img class="footer-menu__arrow" loading="lazy" decoding="async"
            src="<?php echo get_template_directory_uri(); ?>/assets/images/public/downwardWhiteArrow.svg"
            alt=""
            width="7" height="3">
        </summary>

        <div class="footer-menu__content">

          <div class="footer-menu__section">
            <!-- <a href="</?php echo home_url('/product-guide'); ?>" class="footer-menu__title">用途から選ぶ</a> -->
            <?php
            wp_nav_menu([
              'theme_location' => 'product-info',
              'container' => false,
              'menu_class' => 'footer-menu__links',
              'fallback_cb' => false
            ]);
            ?>
          </div>

        </div>

      </details>

      <!-- ============================= -->
      <!-- 商品ラインナップ -->
      <!-- ============================= -->
      <details class="footer-menu__details">
        <summary class="footer-menu__link footer-menu__summary">
          商品ラインナップ
          <img class="footer-menu__arrow" loading="lazy" decoding="async"
            src="<?php echo get_template_directory_uri(); ?>/assets/images/public/downwardWhiteArrow.svg"
            alt=""
            width="7" height="3">
        </summary>

        <div class="footer-menu__content">

          <div class="footer-menu__section">

            <?php
            wp_nav_menu([
              'theme_location' => 'products',
              'container' => false,
              'menu_class' => 'footer-menu__links',
              'fallback_cb' => false
            ]);
            ?>
          </div>

        </div>
      </details>

      <!-- ============================= -->
      <!-- 通常リンク -->
      <!-- ============================= -->
      <div class="footer-menu__group">

        <a href="<?php echo home_url('/anko'); ?>" class="footer-menu__link">あんこを知る</a>

        <a href="<?php echo home_url('/salon-event'); ?>" class="footer-menu__link">
          虎彦サロン・イベントについて
        </a>

        <a href="<?php echo home_url('/news'); ?>" class="footer-menu__link">
          お知らせ
        </a>

        <a href="<?php echo home_url('/wholesale'); ?>" class="footer-menu__link">
          企業の方へ
        </a>
      </div>

      <div class="footer-menu__group">
        <a href="https://shop.cake-cake.net/torahiko/index.phtml" class="footer-menu__link footer-menu__link--fs-12" target="_blank">
          <img class="footer-menu__icon"
            loading="lazy" decoding="async"
            src="<?php echo get_template_directory_uri(); ?>/assets/images/public/shoppingCartWhite.svg"
            alt="ショッピングカートアイコン" width="18" height="18">
          オンラインショップ
        </a>

        <a href="<?php echo home_url('/contact'); ?>" class="footer-menu__link footer-menu__link--fs-12">
          <img class="footer-menu__icon"
            loading="lazy" decoding="async"
            src="<?php echo get_template_directory_uri(); ?>/assets/images/public/emailWhite.svg"
            alt="手紙アイコン" width="18" height="18">
          お問い合わせ
        </a>

        <a href="<?php echo home_url('/contact-company'); ?>" class="footer-menu__link footer-menu__link--fs-12">
          <img class="footer-menu__icon"
            loading="lazy" decoding="async"
            src="<?php echo get_template_directory_uri(); ?>/assets/images/public/companyWhite.svg"
            alt="会社アイコン" width="18" height="18">
          法人向けお問い合わせ
        </a>
      </div>

    </nav>
  </div>
</footer>