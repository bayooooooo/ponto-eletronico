/* ===== Comportamentos comuns a todas as páginas ===== */

/* Menu lateral no celular (abre/fecha) */
(function () {
  const botao = document.getElementById('btnMenu');
  const menu  = document.getElementById('menuLateral');
  const fundo = document.getElementById('fundoMenu');
  if (!botao || !menu) return;

  function alternar(abrir) {
    menu.classList.toggle('-translate-x-full', !abrir);
    fundo.classList.toggle('hidden', !abrir);
    botao.setAttribute('aria-expanded', String(abrir));
  }
  botao.addEventListener('click', () => alternar(menu.classList.contains('-translate-x-full')));
  fundo.addEventListener('click', () => alternar(false));
  document.addEventListener('keydown', (ev) => { if (ev.key === 'Escape') alternar(false); });
})();

