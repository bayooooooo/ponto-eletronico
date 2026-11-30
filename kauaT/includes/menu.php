<div class="px-8 pb-6 pt-8 border-b border-white/20">
  <p class="font-num text-4xl font-bold leading-none text-white">E-</p>
  <p class="font-num text-5xl font-bold italic leading-none text-verde -mt-0.5">Ponto</p>
</div>
<nav class="mt-8 flex flex-col gap-2 px-4" aria-label="Menu principal">
  <a href="dashboard.php"
     class="flex items-center gap-4 rounded-xl px-4 py-3 text-lg text-white transition <?= $pagina === 'inicio' ? 'bg-mata font-bold' : 'hover:bg-white/10' ?>">
    <?= icone('home', 'h-8 w-8 shrink-0') ?>
    <span>Inicial</span>
  </a>

  <a href="ponto.php"
     class="flex items-center gap-4 rounded-xl px-4 py-3 text-lg text-white transition <?= $pagina === 'ponto' ? 'bg-mata font-bold' : 'hover:bg-white/10' ?>">
    <?= icone('digital', 'h-8 w-8 shrink-0') ?>
    <span>Ponto</span>
  </a>

  <a href="historico.php"
     class="flex items-center gap-4 rounded-xl px-4 py-3 text-lg text-white transition <?= $pagina === 'historico' ? 'bg-mata font-bold' : 'hover:bg-white/10' ?>">
    <?= icone('historico', 'h-8 w-8 shrink-0') ?>
    <span>Histórico</span>
  </a>

  <a href="logout.php"
     class="mt-4 flex items-center gap-4 rounded-xl px-4 py-3 text-lg text-white transition hover:bg-white/10">
    <?= icone('sair', 'h-8 w-8 shrink-0') ?>
    <span>Sair</span>
  </a>
</nav>
