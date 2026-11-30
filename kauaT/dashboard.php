<?php

require_once __DIR__ . '/includes/auth.php';

$pagina = 'inicio';


$hoje = $_SESSION['hoje'];
$andamento = ($hoje['entrada'] !== null && $hoje['saida'] === null);
$minHoje = calcularTrabalhado($hoje['entrada'], $hoje['saida']);
$banco = saldoBancoHoras($historico);
$semana = minutosDaSemana($historico);          
$nomesDias = ['Seg', 'Ter', 'Qua', 'Qui', 'Sex', 'Sáb', 'Dom'];
$hojeIndice = (int) date('N') - 1;

$totalSemana = 0;
$diasTrabalhados = 0;
foreach ($semana as $min) {                       
  $totalSemana += $min;
  if ($min > 0) {
    $diasTrabalhados++;
  }
}
$primeiroNome = explode(' ', $usuario['nome'])[0];

$cards = [
  ['Horas de hoje', minutosParaHora($minHoje), 'Trabalhadas', 'horasHoje'],
  ['Entradas', (string) ($hoje['entrada'] !== null ? 1 : 0), 'Hoje', ''],
  ['Saídas', (string) ($hoje['saida'] !== null ? 1 : 0), 'Hoje', ''],
  ['Banco de horas', minutosParaHora($banco, true), 'Saldo total', ''],
];
$eixo = ['10h', '8h', '6h', '4h', '2h', '0h'];

include __DIR__ . '/includes/layout_ini.php';
?>
<div class="flex flex-wrap items-center justify-between gap-4">
  <h1 class="text-3xl font-bold sm:text-4xl">Bem vindo, <?= e($primeiroNome) ?>!</h1>
  <a href="ponto.php" class="btn-verde !py-2.5 !text-lg"><?= icone('digital', 'h-6 w-6') ?> Bater ponto</a>
</div>

<section class="mt-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-4" aria-label="Resumo de hoje">
  <?php foreach ($cards as [$rotulo, $valor, $legenda, $id]): ?>
    <article class="cartao flex flex-col items-center justify-between px-4 py-6 text-center">
      <h2 class="font-jeju text-xl text-black/70"><?= $rotulo ?></h2>
      <p class="my-5 font-num text-5xl font-bold" <?= $id ? 'id="' . $id . '"' : '' ?>   <?= ($id && $andamento) ? 'data-entrada="' . e($hoje['entrada']) . '" data-agora="' . date('H:i') . '"' : '' ?>><?= $valor ?></p>
      <p class="font-jeju text-lg text-black/60"><?= $legenda ?></p>
    </article>
  <?php endforeach; ?>
</section>

<section class="cartao mt-4 p-5 sm:p-6" aria-labelledby="tituloSemana">
  <div class="flex flex-wrap items-baseline justify-between gap-2">
    <h2 id="tituloSemana" class="text-2xl font-bold">Resumo da semana</h2>
    <p class="font-jeju text-black/60">Total: <strong
        class="font-num text-black"><?= minutosParaHora($totalSemana) ?></strong> em <?= $diasTrabalhados ?>
      <?= $diasTrabalhados === 1 ? 'dia' : 'dias' ?></p>
  </div>

  <div class="relative mt-6 h-80 pl-12">
    <div class="absolute inset-y-0 left-12 right-0 bottom-14 top-3 flex flex-col justify-between" aria-hidden="true">
      <?php foreach ($eixo as $rotuloEixo): ?>
        <div class="relative h-0 border-t border-black/25"><span
            class="absolute right-full top-0 -translate-y-1/2 pr-3 font-num text-sm text-black/70"><?= $rotuloEixo ?></span>
        </div>
      <?php endforeach; ?>
    </div>
    <div class="absolute bottom-14 left-12 right-0 top-3 grid grid-cols-7 gap-2 sm:gap-4">
      <?php foreach ($semana as $i => $min): ?>
        <?php $pct = min(100, round($min / 600 * 100)); ?>
        <div class="flex h-full items-end justify-center">
          <div class="barra h-0 w-full max-w-[3.5rem] rounded-t-md <?= $i === $hojeIndice ? 'bg-verde' : 'bg-mata' ?>"
            data-altura="<?= $pct ?>" title="<?= $nomesDias[$i] ?>: <?= minutosParaHora($min) ?>" role="img"
            aria-label="<?= $nomesDias[$i] ?>: <?= minutosParaHora($min) ?> trabalhadas"></div>
        </div>
      <?php endforeach; ?>
    </div>
    <div class="absolute bottom-0 left-12 right-0 grid grid-cols-7 gap-2 text-center sm:gap-4">
      <?php foreach ($nomesDias as $i => $dia): ?>
        <div class="<?= $i === $hojeIndice ? 'font-bold' : '' ?>">
          <p class="text-base sm:text-lg"><?= $dia ?></p>
          <p class="font-num text-xs text-black/60"><?= $semana[$i] > 0 ? minutosParaHora($semana[$i]) : '--:--' ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php
$scripts = ['dashboard.js'];
include __DIR__ . '/includes/layout_fim.php';
