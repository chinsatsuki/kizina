document.addEventListener('DOMContentLoaded', function() {
  // スライドショーの処理
  const track   = document.querySelector('.slider-track');
  const nextBtn = document.querySelector('.slider-next');
  const items   = document.querySelectorAll('.pickup-item');
  const total   = items.length;
  const visible = 3;
  let index     = 0;

  nextBtn.addEventListener('click', () => {
    index = (index + 1) % (total - visible + 1);
    const shift = index * (items[0].clientWidth + 24);
    track.style.transform = `translateX(-${shift}px)`;
  });

  // モバイルメニューオーバーレイの制御
  const menuBtn    = document.getElementById('menu-toggle');
  const icon       = document.getElementById('menu-toggle-icon');
  const mobileMenu = document.getElementById('mobile-menu');
  const closeBtn   = document.getElementById('menu-close');

  if (menuBtn && icon && mobileMenu && closeBtn) {
    const openSrc  = menuBtn.dataset.openIcon;
    const closeSrc = menuBtn.dataset.closeIcon;

    // メニュー開閉の共通処理
    function toggleMenu(open) {
      if (open) {
        mobileMenu.classList.add('open');
        menuBtn.setAttribute('aria-expanded', 'true');
        menuBtn.setAttribute('aria-label', 'メニューを閉じる');
        icon.src = closeSrc;
        icon.alt = 'メニューを閉じる';
      } else {
        mobileMenu.classList.remove('open');
        menuBtn.setAttribute('aria-expanded', 'false');
        menuBtn.setAttribute('aria-label', 'メニューを開く');
        icon.src = openSrc;
        icon.alt = 'メニューを開く';
      }
    }

    // ハンバーガーボタンをクリックしたとき
    menuBtn.addEventListener('click', () => {
      const isOpen = menuBtn.getAttribute('aria-expanded') === 'true';
      toggleMenu(!isOpen);
    });

    // オーバーレイ内の閉じるボタンをクリックしたとき
    closeBtn.addEventListener('click', () => {
      toggleMenu(false);
    });
  }
});
