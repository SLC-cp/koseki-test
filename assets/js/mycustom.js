// WordPress標準のjQueryはnoConflictモードのため、グローバルの $ は使えない。
// 必ず jQuery(function ($) { ... }) で囲んで $ をローカル引数として受け取る。
jQuery(function ($) {

  // ドロワー（SPハンバーガーメニュー）
  $('.drawer').drawer({
    iscroll: {
      mouseWheel: false,
      iscroll: { freeScroll: true }
    }
  });

  // floatingNav（スクロールで追従バナーを出し入れ）
  $(window).on('scroll', function () {
    if ($(this).scrollTop() > 300) {
      $('.floatingNav').slideDown(600);
    } else {
      $('.floatingNav').slideUp(600);
    }
  });

  // ドロワー内の親メニュータップでサブメニューを開閉
  $('.js-menu__item__link').each(function () {
    $(this).on('click', function () {
      $(this).toggleClass('on');
      $('+.submenu', this).slideToggle();
      return false;
    });
  });

  // SP幅のみスライダーを有効化
  // bxSliderは院内ツアーページだけで読み込むため、未ロードのページでは何もしない（2026-10-20）
  if (window.matchMedia('(max-width: 559px)').matches && $.fn.bxSlider && $('.slider').length) {
    $('.slider').bxSlider({
      auto: false,
      centerMode: true,
      minSlides: 1,
      maxSlides: 3,
      slideWidth: 300,
      slideMargin: 20,
      pager: true,
      controls: true,
      responsive: true,
    });
  }

});
