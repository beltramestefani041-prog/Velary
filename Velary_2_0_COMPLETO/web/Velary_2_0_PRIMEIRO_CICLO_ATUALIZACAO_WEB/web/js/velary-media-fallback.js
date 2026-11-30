(() => {
  'use strict';
  const scriptUrl = document.currentScript && document.currentScript.src
    ? document.currentScript.src
    : new URL('js/velary-media-fallback.js', document.baseURI).href;
  const fallbackUrl = new URL('../img/velary-imagem-indisponivel.svg', scriptUrl).href;

  function useFallback(img) {
    if (!(img instanceof HTMLImageElement) || img.dataset.velaryFallbackApplied === '1') return;
    img.dataset.velaryFallbackApplied = '1';
    const picture = img.closest('picture');
    if (picture) picture.querySelectorAll('source').forEach(source => source.removeAttribute('srcset'));
    img.classList.add('velary-imagem-substituida');
    img.src = fallbackUrl;
    if (!img.alt || img.alt.trim() === '') img.alt = 'Ilustração de apoio do Velary';
    img.title = img.title || 'Ilustração de apoio do Velary';
  }

  function watchImages(root = document) {
    root.querySelectorAll('img').forEach(img => {
      img.addEventListener('error', () => useFallback(img), { once: true });
      if (img.complete && img.naturalWidth === 0 && img.getAttribute('src')) useFallback(img);
    });
  }

  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', () => watchImages());
  else watchImages();

  // O fallback visual também é aplicado a imagens adicionadas posteriormente pela interface.
  const observer = new MutationObserver(records => {
    records.forEach(record => record.addedNodes.forEach(node => {
      if (node instanceof HTMLImageElement) {
        node.addEventListener('error', () => useFallback(node), { once: true });
        if (node.complete && node.naturalWidth === 0 && node.getAttribute('src')) useFallback(node);
      } else if (node instanceof Element) watchImages(node);
    }));
  });
  observer.observe(document.documentElement, { childList: true, subtree: true });
})();
