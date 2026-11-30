<?php
/** HISTÓRICO — tabela com filtros, resumo e formulário de ajuste manual (JS). */
require_once __DIR__ . '/includes/auth.php';
$pagina = 'historico';

$hojeData = date('Y-m-d');
$mesAtual = date('Y-m');
include __DIR__ . '/includes/layout_ini.php';
?>
<div class="cartao p-4 sm:p-8">
  <div class="flex flex-wrap items-center gap-4">
    <h1 class="mr-auto text-3xl font-bold sm:text-4xl">Histórico</h1>
  </div>

  <div class="mt-6 grid gap-8 xl:grid-cols-[minmax(0,1fr)_21rem]">
    <section aria-label="Registros de ponto">
      <!-- filtros -->
      <form id="filtros" class="grid gap-3 sm:grid-cols-[auto_auto_1fr_auto]" onsubmit="return false">
        <label class="relative block">
          <span class="sr-only">Período</span>
          <select id="filtroPeriodo" class="campo appearance-none !py-2.5 pr-11 font-bold">
            <option value="mes">Este mês</option>
            <option value="7">Últimos 7 dias</option>
            <option value="tudo">Tudo</option>
          </select>
          <span
            class="pointer-events-none absolute right-3 top-1/2 -translate-y-1/2"><?= icone('seta-baixo', 'h-5 w-5') ?></span>
        </label>
        <label class="relative block">
          <span class="sr-only">Situação</span>
          <select id="filtroSituacao" class="campo appearance-none !py-2.5 pr-11">
            <option value="todos">Todas as situações</option>
            <option value="extra">Hora extra</option>
            <option value="completo">Jornada completa</option>
            <option value="pendente">A compensar</option>
            <option value="andamento">Em andamento</option>
          </select>
          <span
            class="pointer-events-none absolute right-3 top-1/2 -translate-y-1/2"><?= icone('seta-baixo', 'h-5 w-5') ?></span>
        </label>
        <label class="relative block">
          <span class="sr-only">Buscar por dia ou data</span>
          <span
            class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-black/50"><?= icone('lupa', 'h-5 w-5') ?></span>
          <input id="filtroBusca" type="search" class="campo !py-2.5 pl-11" placeholder="Buscar dia">
        </label>
        <button id="limpar" type="button"
          class="rounded-xl border border-black/30 px-4 py-2.5 hover:bg-gelo focus-visible:ring-2 focus-visible:ring-verde">Limpar</button>
      </form>

      <!-- tabela -->
      <div class="mt-4 overflow-x-auto">
        <table id="tabela" class="w-full min-w-[34rem] border-separate border-spacing-y-2" data-hoje="<?= $hojeData ?>"
          data-mes="<?= $mesAtual ?>">
          <thead class="text-left font-jeju text-base text-black/60">
            <tr>
              <th class="px-4 pb-1 font-normal">Dia</th>
              <th class="px-4 pb-1 font-normal">Entrada</th>
              <th class="px-4 pb-1 font-normal">Saída</th>
              <th class="px-4 pb-1 font-normal">Horas</th>
              <th class="px-4 pb-1 font-normal">Situação</th>
              <th class="w-8"></th>
            </tr>
          </thead>
          <tbody id="corpoTabela">
            <?php foreach ($historico as $r): ?>
              <?php
              $min = calcularTrabalhado($r['entrada'], $r['saida']);
              $andamento = ($r['saida'] === null);
              $sit = classificarDia($min, $andamento);
              $ehHoje = ($r['data'] === $hojeData);
              $rotuloDia = $ehHoje ? 'Hoje' : nomeDiaSemana($r['data']);
              ?>
              <tr
                class="bg-gelo [&>td:first-child]:rounded-l-xl [&>td:last-child]:rounded-r-xl transition-colors hover:bg-cinza"
                data-data="<?= $r['data'] ?>" data-minutos="<?= $min ?>" data-situacao="<?= $sit ?>"
                data-dia="<?= nomeDiaSemana($r['data']) ?>">
                <td class="px-4 py-3">
                  <p class="text-xl font-bold leading-tight"><?= $rotuloDia ?></p>
                  <p class="font-num text-sm text-black/60"><?= date('d/m', strtotime($r['data'])) ?></p>
                </td>
                <td class="px-4 py-3 font-num text-lg"><?= $r['entrada'] ?></td>
                <td class="px-4 py-3 font-num text-lg"><?= $r['saida'] ?? '—' ?></td>
                <td class="px-4 py-3 font-num text-2xl font-bold text-mata"><?= minutosParaHora($min) ?></td>
                <td class="px-4 py-3"><span class="badge inline-block rounded-full px-3 py-1 text-sm font-bold"
                    data-badge><?= rotuloSituacao($sit) ?></span></td>
                <td></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
        <p id="vazio" class="hidden rounded-xl bg-gelo px-4 py-8 text-center">Nenhum registro encontrado. Tente outro
          período ou limpe os filtros.</p>
      </div>

      <!-- resumo -->
      <div class="mt-4 grid gap-4 rounded-xl border border-black/20 p-4 sm:grid-cols-3" aria-live="polite">
        <div>
          <p class="font-jeju text-black/60">Dias listados</p>
          <p id="resDias" class="font-num text-3xl font-bold">0</p>
        </div>
        <div>
          <p class="font-jeju text-black/60">Total trabalhado</p>
          <p id="resTotal" class="font-num text-3xl font-bold">00:00</p>
        </div>
        <div>
          <p class="font-jeju text-black/60">Média por dia</p>
          <p id="resMedia" class="font-num text-3xl font-bold">00:00</p>
        </div>
        <div class="sm:col-span-3">
          <div class="mb-1 flex justify-between text-sm"><span>Meta de 8h por dia</span><span id="resMeta"
              class="font-num font-bold">0%</span></div>
          <div class="h-2.5 overflow-hidden rounded-full bg-cinza">
            <div id="barraMeta" class="h-full w-0 rounded-full bg-verde transition-all duration-500"></div>
          </div>
        </div>
      </div>
    </section>

    <!-- ajuste manual -->
    <aside class="h-fit rounded-xl border border-black/20 bg-papel p-5" aria-labelledby="tituloAjuste">
      <h2 id="tituloAjuste" class="text-2xl font-bold">Ajuste manual</h2>
      <p class="mt-1 text-black/70">Esqueceu de bater o ponto? Registre o dia aqui.</p>
      <form id="formAjuste" class="mt-5 space-y-4" novalidate>
        <div>
          <label for="ajData" class="rotulo !text-lg">Data</label>
          <input id="ajData" type="date" class="campo" max="<?= $hojeData ?>">
        </div>
        <div class="grid grid-cols-2 gap-3">
          <div><label for="ajEntrada" class="rotulo !text-lg">Entrada</label><input id="ajEntrada" type="time"
              class="campo"></div>
          <div><label for="ajSaida" class="rotulo !text-lg">Saída</label><input id="ajSaida" type="time" class="campo">
          </div>
        </div>
        <div>
          <label for="ajMotivo" class="rotulo !text-lg">Motivo</label>
          <select id="ajMotivo" class="campo">
            <option>Esquecimento</option>
            <option>Trabalho externo</option>
            <option>Falha no sistema</option>
          </select>
        </div>
        <p id="ajErro" class="erro-msg hidden" role="alert"></p>
        <button type="submit" class="btn-verde w-full !text-lg">Adicionar registro</button>
      </form>
    </aside>
  </div>
</div>
<?php
$scripts = ['historico.js'];
include __DIR__ . '/includes/layout_fim.php';
