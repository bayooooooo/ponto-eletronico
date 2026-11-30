<?php

require_once __DIR__ . '/includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $acao = $_POST['acao'] ?? '';
    if ($acao === 'bater') {
        $batida = registrarBatida();
        if ($batida['tipo'] === 'entrada') {
            $_SESSION['mensagem_ponto'] = 'Entrada registrada às ' . $batida['hora'] . '.';
        } elseif ($batida['tipo'] === 'saida') {
            $_SESSION['mensagem_ponto'] = 'Saída registrada às ' . $batida['hora'] . '.';
        } 
    } elseif ($acao === 'reiniciar') {
        $_SESSION['hoje'] = ['entrada' => null, 'saida' => null];
        $_SESSION['mensagem_ponto'] = 'Jornada de hoje reiniciada.';
    } else {
        http_response_code(400);
        exit('Ação inválida.');
    }

    header('Location: ponto.php');
    exit;
}

$pagina = 'ponto';

$hoje   = $_SESSION['hoje'];
$mensagemPonto = $_SESSION['mensagem_ponto'] ?? '';
unset($_SESSION['mensagem_ponto']);
include __DIR__ . '/includes/layout_ini.php';
?>
<h1 class="text-3xl font-bold sm:text-4xl">Bater ponto</h1>
<?php if ($mensagemPonto !== ''): ?>
  <p class="mt-4 rounded-xl border border-mata bg-verde/10 px-4 py-3 text-mata" role="status"><?= e($mensagemPonto) ?></p>
<?php endif; ?>

<div class="mt-6 grid gap-6 xl:grid-cols-[minmax(0,1fr)_22rem]">
  <section class="cartao p-4 sm:p-6">
    
    <div id="moldura" class="relative aspect-video overflow-hidden rounded-3xl bg-gradient-to-br from-[#b99d7a] via-[#6b5d4d] to-[#b99d7a] shadow-inner">
      <video id="video" class="absolute inset-0 hidden h-full w-full -scale-x-100 object-cover" autoplay playsinline muted></video>

      <div id="anel" class="absolute left-1/2 top-1/2 aspect-square h-[78%] -translate-x-1/2 -translate-y-1/2 rounded-full border-[10px] border-mata transition-colors sm:border-[16px]"></div>
      <span id="iconeCamera" class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 text-black/80"><?= icone('camera', 'h-14 w-14 sm:h-24 sm:w-24') ?></span>

      
      <span class="absolute left-4 top-4 h-10 w-10 rounded-tl-sm border-l-4 border-t-4 border-white sm:left-6 sm:top-6 sm:h-14 sm:w-14"></span>
      <span class="absolute right-4 top-4 h-10 w-10 rounded-tr-sm border-r-4 border-t-4 border-white sm:right-6 sm:top-6 sm:h-14 sm:w-14"></span>
      <span class="absolute bottom-4 left-4 h-10 w-10 rounded-bl-sm border-b-4 border-l-4 border-white sm:bottom-6 sm:left-6 sm:h-14 sm:w-14"></span>
      <span class="absolute bottom-4 right-4 h-10 w-10 rounded-br-sm border-b-4 border-r-4 border-white sm:bottom-6 sm:right-6 sm:h-14 sm:w-14"></span>
    </div>

    <div class="mt-6 text-center">
      <p id="mensagem" class="text-xl sm:text-2xl" aria-live="polite"><span class="text-mata">Aproxime</span> o rosto da câmera!</p>
      <form id="formBater" method="post" action="ponto.php">
        <input type="hidden" name="acao" value="bater">
        <button id="btnBater" type="submit" class="btn-verde mt-5 min-w-64 !rounded-2xl !not-italic">
          <?= icone('digital', 'h-9 w-9') ?> <span id="rotuloBtn">Bater ponto</span>
        </button>
      </form>
      <p id="aviso" class="mt-3 hidden text-sm text-black/60"></p>
    </div>
  </section>

  <aside class="cartao h-fit p-5 sm:p-6" aria-labelledby="tituloBatidas" data-agora="<?= date('H:i') ?>">
    <h2 id="tituloBatidas" class="text-2xl font-bold">Batidas de hoje</h2>
    <dl class="mt-5 space-y-4">
      <div class="flex items-center justify-between rounded-xl bg-gelo px-4 py-3"><dt class="font-jeju text-lg text-black/70">Entrada</dt><dd id="pEntrada" class="font-num text-2xl font-bold text-mata"><?= $hoje['entrada'] ?? '--:--' ?></dd></div>
      <div class="flex items-center justify-between rounded-xl bg-gelo px-4 py-3"><dt class="font-jeju text-lg text-black/70">Saída</dt><dd id="pSaida" class="font-num text-2xl font-bold text-mata"><?= $hoje['saida'] ?? '--:--' ?></dd></div>
      <div class="flex items-center justify-between rounded-xl bg-gelo px-4 py-3"><dt class="font-jeju text-lg text-black/70">Trabalhadas</dt><dd id="pHoras" class="font-num text-2xl font-bold"><?= minutosParaHora(calcularTrabalhado($hoje['entrada'], $hoje['saida'])) ?></dd></div>
    </dl>
    <form method="post" action="ponto.php" class="mt-6">
      <input type="hidden" name="acao" value="reiniciar">
      <button type="submit" class="text-sm link-verde !font-normal">Reiniciar jornada de hoje (demonstração)</button>
    </form>
  </aside>
</div>

<?php
$scripts = ['ponto.js'];
include __DIR__ . '/includes/layout_fim.php';
