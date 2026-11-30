(() => {
  'use strict';

  // Menus acessíveis: abre um submenu por vez e fecha ao clicar fora ou pressionar Esc.
  const toggles = Array.from(document.querySelectorAll('.menu-dropdown__toggle'));
  const closeMenus = (except = null) => {
    toggles.forEach(toggle => {
      const item = toggle.closest('.menu-dropdown');
      if (!item || toggle === except) return;
      item.classList.remove('is-open');
      toggle.setAttribute('aria-expanded', 'false');
    });
  };

  toggles.forEach(toggle => {
    toggle.addEventListener('click', event => {
      event.preventDefault();
      const item = toggle.closest('.menu-dropdown');
      if (!item) return;
      const willOpen = !item.classList.contains('is-open');
      closeMenus(toggle);
      item.classList.toggle('is-open', willOpen);
      toggle.setAttribute('aria-expanded', String(willOpen));
    });
  });

  document.addEventListener('click', event => {
    if (!event.target.closest('.menu-dropdown')) closeMenus();
  });
  document.addEventListener('keydown', event => {
    if (event.key === 'Escape') closeMenus();
  });

  // Realça o destino atual na navegação inferior, sem depender de bibliotecas.
  const currentFile = (window.location.pathname.split('/').pop() || 'index.php').toLowerCase();
  document.querySelectorAll('.velary-mobile-nav a, .mobile-bottom-nav a').forEach(link => {
    const href = (link.getAttribute('href') || '').split('?')[0].split('#')[0].toLowerCase();
    if (href && href === currentFile) {
      link.classList.add('is-active', 'active');
      link.setAttribute('aria-current', 'page');
    }
  });
})();
