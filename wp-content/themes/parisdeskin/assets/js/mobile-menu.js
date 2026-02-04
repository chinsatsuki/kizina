document.addEventListener('DOMContentLoaded', function() {
  const openBtn  = document.querySelector('.mobile-menu-toggle');
  const closeBtn = document.querySelector('.mobile-menu-close');
  const overlay  = document.querySelector('.mobile-menu-overlay');
  if (!openBtn || !closeBtn || !overlay) return;

  openBtn.addEventListener('click',  () => overlay.classList.add('open'));
  closeBtn.addEventListener('click', () => overlay.classList.remove('open'));
  overlay.addEventListener('click', e => {
    if (e.target === overlay) {
      overlay.classList.remove('open');
    }
  });
});
