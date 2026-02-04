/* js/app.js */
(function ($) {
  $(function () {
    const $win = $(window);
    const $html = $('html, body');
    const $navi = $('nav.g_navi');
    const $menuBtn = $('.navbar_toggle');
    const $menu = $('.menu');
    const $topBtn = $('#page-top').hide();

    // 1)
    function onScroll() {
      $navi.toggleClass('scrolled', window.scrollY > 0);
      $win.scrollTop() > 100 ? $topBtn.fadeIn() : $topBtn.fadeOut();
    }
    onScroll();
    $win.on('scroll', onScroll);

    // 2)
    $menuBtn.on('click', function () {
      $(this).toggleClass('open');
      $menu.toggleClass('open');

      const expanded = $(this).attr('aria-expanded') === 'true';
      $(this).attr('aria-expanded', !expanded);
    });

    // 3)
    $topBtn.on('click', function (e) {
      e.preventDefault();
      $html.animate({ scrollTop: 0 }, 500);
    });

    // 4)
    $('a[href^="#"]').on('click', function (e) {
      const href = $(this).attr('href');
      const $tgt = href === '#' || href === '' ? $('html') : $(href);
      if (!$tgt.length) return;
      e.preventDefault();
      const headerH = $navi.outerHeight() || 0;
      $html.animate({ scrollTop: $tgt.offset().top - headerH }, 400, 'swing');
    });

    // 5) AOS
    if (window.AOS) AOS.init();
  });
})(jQuery);
