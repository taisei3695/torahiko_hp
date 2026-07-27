// assets/js/main.js
jQuery(function ($) {
  // =====================================================
  // スクロール系
  // =====================================================
  // ヘッダーの高さを取得
  const header = document.querySelector("#header");
  const headerHeight = header ? header.offsetHeight : 0;

  // 汎用スクロール関数
  function smoothScrollTo(targetSelector) {
    const target = document.querySelector(targetSelector);
    if (target) {
      const position =
        target.getBoundingClientRect().top + window.scrollY - headerHeight;

      window.scrollTo({
        top: position,
        behavior: "smooth",
      });

      history.pushState(null, "", targetSelector);
    }
  }

  // ヘッダー追従時に背景色を追加
  $(function () {
    const $header = $(".header");

    if ($header.length === 0) return;

    $(window).on("scroll", function () {
      if ($(this).scrollTop() > 10) {
        $header.addClass("is-fixed ");
      } else {
        $header.removeClass("is-fixed ");
      }
    });
  });

  // =====================================================
  // Swiper初期化
  // =====================================================
  // topのfv
  const swiper = new Swiper(".top-fv-swiper", {
    loop: true, // ループ
    speed: 1500, // 少しゆっくり(デフォルトは300)
    effect: "fade", // フェード
    autoplay: {
      // 自動再生
      delay: 4000, // 2秒後に次のスライド
      disableOnInteraction: false, // 矢印をクリックしても自動再生を止めない
    },
    // ページネーション
    pagination: {
      el: ".top-fv-swiper .swiper-pagination",
      clickable: true,
    },
  });

  // =====================================================
  // 商品スライダー 初期化
  // =====================================================
  document.querySelectorAll(".product-slider-wrapper").forEach((wrapper) => {
    const slider = wrapper.querySelector(".product-slider");
    const paginationEl = wrapper.querySelector(".swiper-pagination");
    const nextEl = wrapper.querySelector(".swiper-button-next");
    const prevEl = wrapper.querySelector(".swiper-button-prev");

    // フラグ検出
    const isTriple = wrapper.classList.contains(
      "product-slider-wrapper-triple"
    );
    const isColumn = wrapper.classList.contains(
      "product-slider-wrapper-sp-column"
    );

    // SP用設定
    const spOpts = {
      slidesPerView: isColumn ? 1 : 2, // SP: 縦スライドは1スライドに4枚
      slidesPerGroup: isColumn ? 1 : 2,
      loop: false,
      grid: isColumn
        ? { rows: 4, fill: "row" } // SP縦4枚
        : { rows: 1, fill: "row" }, // 通常2x1
      spaceBetween: 16,
      pagination: paginationEl ? { el: paginationEl, clickable: true } : false,
      navigation: {
        nextEl: nextEl || null,
        prevEl: prevEl || null,
      },
    };

    // PC用ブレークポイント
    const breakpoints = {
      768: {
        slidesPerView: isTriple ? 3 : 4,
        slidesPerGroup: isTriple ? 3 : 4,
        spaceBetween: isTriple ? 68 : 36,
        loop: true,
        grid: { rows: 1 }, // 横1行スライド
        pagination: false,
      },
    };

    // 初期化
    new Swiper(slider, Object.assign({}, spOpts, { breakpoints }));
  });

  // =====================================================
  // ヘッダーメニュー系
  // =====================================================
  // overlayを代入
  const $overlay = $(".overlay");
  // =====================================================
  // PCドロップダウンメニュー
  // =====================================================
  const $dropdowns = $(".header-dropdown");
  const $menuToggles = $(".js-menu-toggle");

  // 開く・閉じる関数
  const openDropdown = ($toggle, $dropdown) => {
    $dropdowns.removeClass("is-open");
    $menuToggles.removeClass("is-open");
    $dropdown.addClass("is-open");
    $toggle.addClass("is-open");
    $overlay.addClass("is-active");
  };

  const closeAllDropdowns = () => {
    $dropdowns.removeClass("is-open");
    $menuToggles.removeClass("is-open");
    $overlay.removeClass("is-active");
  };

  // ホバーで開く・閉じる
  $menuToggles.each(function () {
    const $this = $(this);
    const target = $this.data("target");
    const $targetDropdown = $(`.header-dropdown[data-dropdown="${target}"]`);

    // 親メニュー or ドロップダウンのどちらかにマウスが乗っている間は開いたまま
    $this.add($targetDropdown).hover(
      function () {
        openDropdown($this, $targetDropdown);
      },
      function () {
        // マウスが両方から離れたら閉じる
        setTimeout(() => {
          if (!$this.is(":hover") && !$targetDropdown.is(":hover")) {
            closeAllDropdowns();
          }
        }, 50); // 少し遅延させると移動中の誤閉じを防げます
      }
    );
  });

  // 外クリックで閉じる
  // $(document).on("click", function (e) {
  //   const $t = $(e.target);
  //   if (!$t.closest(".header-inner, .header-dropdown").length) {
  //     closeAllDropdowns();
  //   }
  // });

  // =====================================================
  // SPハンバーガーメニュー
  // =====================================================
  const $spMenu = $(".header-sp-menu");
  const $spOpenBtn = $(".header .hamburger-icon"); // 開く
  const $spCloseBtn = $(".header-sp-menu-top .hamburger-icon"); // 閉じる
  const $body = $("body");

  const openSpMenu = () => {
    $spMenu.removeClass("is-close").addClass("is-open");
    $body.addClass("is-fixed");
    $overlay.addClass("is-active");
  };

  const closeSpMenu = () => {
    $spMenu.removeClass("is-open").addClass("is-close");
    $body.removeClass("is-fixed");
    $overlay.removeClass("is-active");
  };

  $spOpenBtn.on("click", function (e) {
    e.preventDefault();
    openSpMenu();
  });

  $spCloseBtn.on("click", function (e) {
    e.preventDefault();
    closeSpMenu();
  });

  $(".header-sp-menu__inner a").on("click", function () {
    closeSpMenu();
  });

  // 外クリックで閉じる
  $(document).on("click", function (e) {
    const $t = $(e.target);
    if (
      $spMenu.hasClass("is-open") &&
      !$t.closest(".header-sp-menu, .hamburger-icon").length
    ) {
      closeSpMenu();
    }
  });

  // =====================================================
  // 外クリック・overlayクリックで閉じる
  // =====================================================
  $(document).on("click", function (e) {
    const $t = $(e.target);

    // SPメニュー外クリック
    if (
      $spMenu.hasClass("is-open") &&
      !$t.closest(".header-sp-menu, .hamburger-icon").length
    ) {
      closeSpMenu();
    }

    // ドロップダウン外クリック
    if (
      $dropdowns.hasClass("is-open") &&
      !$t.closest(".header-inner, .header-dropdown").length
    ) {
      closeAllDropdowns();
    }
  });

  // overlayクリックで全閉じ
  $overlay.on("click", function () {
    closeSpMenu();
    closeAllDropdowns();
  });

  // =====================================================
  // Escキーで全閉じ（SP優先）
  // =====================================================
  $(document).on("keydown", function (e) {
    if (e.key === "Escape" || e.keyCode === 27) {
      if ($spMenu.hasClass("is-open")) {
        closeSpMenu();
      } else {
        closeAllDropdowns();
      }
    }
  });

  // =====================================================
  // リサイズ時の状態リセット（任意）
  // =====================================================
  $(window).on("resize", function () {
    if (window.matchMedia("(min-width: 768px)").matches) {
      closeSpMenu();
    }
  });

  // instagram-popを消す
  $(window).on("scroll", function () {
    const scrollTop = $(window).scrollTop();
    const windowHeight = $(window).height();
    const documentHeight = $(document).height();

    if (scrollTop + windowHeight >= documentHeight) {
      $(".js-instagram-target").addClass("is-hidden");
    } else {
      $(".js-instagram-target").removeClass("is-hidden");
    }
  });
});
