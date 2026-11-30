(() => {
  const params = new URLSearchParams(window.location.search);
  const forceIntro = params.get('entrada') === '1';
  const path = window.location.pathname.split('/').pop().toLowerCase();
  const isHome = path === '' || path === 'index.php';
  let alreadySeen = false;
  try { alreadySeen = window.sessionStorage.getItem('velaryIntroSeen') === '1'; } catch { /* sessão indisponível */ }
  if (!forceIntro && (!isHome || alreadySeen)) return;

  params.delete('entrada');
  params.delete('destino');
  const remainingQuery = params.toString();
  const cleanUrl = `${window.location.pathname}${remainingQuery ? `?${remainingQuery}` : ''}${window.location.hash}`;
  try { window.history.replaceState(null, '', cleanUrl); } catch { /* a animação continua */ }
  try { window.sessionStorage.setItem('velaryIntroSeen', '1'); } catch { /* a abertura continua mesmo sem storage */ }

  const intro = document.getElementById('velary-intro');
  const skipButton = intro?.querySelector('.velary-intro__skip');
  if (!intro || !skipButton) return;

  const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  intro.hidden = false;
  if (typeof intro.showModal === 'function') intro.showModal();
  else intro.setAttribute('open', '');
  if (prefersReducedMotion) intro.classList.add('is-open');
  else window.requestAnimationFrame(() => intro.classList.add('is-open'));

  let finished = false;
  let timer;
  const finish = () => {
    if (finished) return;
    finished = true;
    window.clearTimeout(timer);
    intro.classList.remove('is-open');
    intro.classList.add('is-leaving');
    window.setTimeout(() => {
      if (typeof intro.close === 'function' && intro.open) intro.close();
      intro.hidden = true;
      intro.classList.remove('is-leaving');
    }, prefersReducedMotion ? 0 : 480);
  };
  skipButton.addEventListener('click', finish);
  intro.addEventListener('cancel', event => { event.preventDefault(); finish(); });
  timer = window.setTimeout(finish, prefersReducedMotion ? 700 : 2850);
})();
