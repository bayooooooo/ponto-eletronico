/* ===== Histórico: filtros, resumo e ajuste manual ===== */
const JORNADA = 480;
const DIAS = ['Dom', 'Seg', 'Ter', 'Qua', 'Qui', 'Sex', 'Sáb'];
const ROTULOS = { andamento: 'Em andamento', extra: 'Hora extra', completo: 'Jornada completa', pendente: 'A compensar' };
const ESTILOS = {   // cada situação ganha cores da paleta (manipulação de CSS)
  andamento: 'bg-verde text-white',
  extra: 'bg-noite text-verde',
  completo: 'bg-verde/20 text-mata',
  pendente: 'bg-white text-black border border-black/30',
};

const tabela   = document.getElementById('tabela');
const corpo    = document.getElementById('corpoTabela');
const vazio    = document.getElementById('vazio');
const fPeriodo = document.getElementById('filtroPeriodo');
const fSit     = document.getElementById('filtroSituacao');
const fBusca   = document.getElementById('filtroBusca');
const HOJE = tabela.dataset.hoje;
const MES  = tabela.dataset.mes;

/* ---------- funções de apoio ---------- */
function paraMin(hora) { const [h, m] = hora.split(':').map(Number); return h * 60 + m; }
function paraHora(min) { return String(Math.floor(min / 60)).padStart(2, '0') + ':' + String(min % 60).padStart(2, '0'); }

function calcular(entrada, saida) {                 // mesma regra do PHP
  let total = Math.max(0, paraMin(saida) - paraMin(entrada));
  if (total > 360) total -= 120;
  return total;
}
function classificar(min) {
  if (min >= JORNADA + 15) return 'extra';
  if (min >= JORNADA - 15) return 'completo';
  return 'pendente';
}
function diaSemana(dataISO) { return DIAS[new Date(dataISO + 'T12:00:00').getDay()]; }
function formatarData(dataISO) { const [, m, d] = dataISO.split('-'); return d + '/' + m; }
function diasAtras(dataISO) { return Math.round((new Date(HOJE + 'T12:00:00') - new Date(dataISO + 'T12:00:00')) / 86400000); }

function pintarBadges() {
  corpo.querySelectorAll('tr').forEach((tr) => {
    const badge = tr.querySelector('[data-badge]');
    badge.className = 'badge inline-block rounded-full px-3 py-1 text-sm font-bold ' + ESTILOS[tr.dataset.situacao];
  });
}

/* ---------- filtros ---------- */
function aplicarFiltros() {
  const periodo = fPeriodo.value;
  const sit     = fSit.value;
  const busca   = fBusca.value.trim().toLowerCase();

  let dias = 0, total = 0;
  corpo.querySelectorAll('tr').forEach((tr) => {               // percorre todas as linhas
    const data = tr.dataset.data;
    let mostrar = true;

    if (periodo === 'mes'  && !data.startsWith(MES)) mostrar = false;
    if (periodo === '7'    && diasAtras(data) > 6)   mostrar = false;
    if (sit !== 'todos'    && tr.dataset.situacao !== sit) mostrar = false;
    if (busca && !(tr.dataset.dia.toLowerCase().includes(busca) || formatarData(data).includes(busca))) mostrar = false;

    tr.classList.toggle('hidden', !mostrar);
    if (mostrar) {
      dias++;
      total += Number(tr.dataset.minutos);
    }
  });
  vazio.classList.toggle('hidden', dias > 0);
  tabela.classList.toggle('hidden', dias === 0);
  atualizarResumo(dias, total);
}

function atualizarResumo(dias, total) {
  document.getElementById('resDias').textContent  = dias;
  document.getElementById('resTotal').textContent = paraHora(total);
  document.getElementById('resMedia').textContent = dias ? paraHora(Math.round(total / dias)) : '00:00';
  const pct = dias ? Math.min(100, Math.round(total / (dias * JORNADA) * 100)) : 0;
  document.getElementById('resMeta').textContent = pct + '%';
  document.getElementById('barraMeta').style.width = pct + '%';
}

[fPeriodo, fSit].forEach((el) => el.addEventListener('change', aplicarFiltros));
fBusca.addEventListener('input', aplicarFiltros);
document.getElementById('limpar').addEventListener('click', () => {
  fPeriodo.value = 'mes'; fSit.value = 'todos'; fBusca.value = '';
  aplicarFiltros();
});

/* ---------- ajuste manual ---------- */
const form   = document.getElementById('formAjuste');
const erroAj = document.getElementById('ajErro');
let ajustes  = [];

function lerArmazenado() {
  try { return JSON.parse(localStorage.getItem('eponto_ajustes') || '[]'); } catch (e) { return []; }
}
function guardar() {
  try { localStorage.setItem('eponto_ajustes', JSON.stringify(ajustes)); } catch (e) { /* sem armazenamento */ }
}

function criarLinha(r, destacar) {
  const min = calcular(r.entrada, r.saida);
  const tr = document.createElement('tr');
  tr.className = 'bg-gelo [&>td:first-child]:rounded-l-xl [&>td:last-child]:rounded-r-xl transition-colors hover:bg-cinza' + (destacar ? ' linha-nova' : '');
  tr.dataset.data = r.data;
  tr.dataset.minutos = min;
  tr.dataset.situacao = classificar(min);
  tr.dataset.dia = diaSemana(r.data);
  tr.dataset.ajuste = '1';
  tr.innerHTML =
    '<td class="px-4 py-3"><p class="text-xl font-bold leading-tight">' + diaSemana(r.data) + '</p><p class="font-num text-sm text-black/60">' + formatarData(r.data) + '</p></td>' +
    '<td class="px-4 py-3 font-num text-lg">' + r.entrada + '</td>' +
    '<td class="px-4 py-3 font-num text-lg">' + r.saida + '</td>' +
    '<td class="px-4 py-3 font-num text-2xl font-bold text-mata">' + paraHora(min) + '</td>' +
    '<td class="px-4 py-3"><span class="badge inline-block rounded-full px-3 py-1 text-sm font-bold" data-badge></span>' +
    '<p class="mt-1 text-xs text-black/60" title="Motivo do ajuste">Ajustado: ' + r.motivo + '</p></td>' +
    '<td class="pr-3"><button type="button" class="rounded-lg p-1.5 text-black/50 hover:bg-white hover:text-black focus-visible:ring-2 focus-visible:ring-verde" data-remover aria-label="Remover ajuste de ' + formatarData(r.data) + '">✕</button></td>';
  return tr;
}

function inserirOrdenado(tr) {           // mantém a lista do mais recente para o mais antigo
  const linhas = Array.from(corpo.querySelectorAll('tr'));
  const depois = linhas.find((l) => l.dataset.data < tr.dataset.data);
  corpo.insertBefore(tr, depois || null);
}

function mostrarErro(texto) {
  erroAj.textContent = texto;
  erroAj.classList.remove('hidden');
}

form.addEventListener('submit', (ev) => {
  ev.preventDefault();
  const data    = document.getElementById('ajData').value;
  const entrada = document.getElementById('ajEntrada').value;
  const saida   = document.getElementById('ajSaida').value;
  const motivo  = document.getElementById('ajMotivo').value;
  erroAj.classList.add('hidden');

  if (!data || !entrada || !saida)           return mostrarErro('Preencha a data, a entrada e a saída.');
  if (data > HOJE)                           return mostrarErro('A data não pode ser no futuro.');
  if (paraMin(saida) <= paraMin(entrada))    return mostrarErro('A saída precisa ser depois da entrada.');
  if (corpo.querySelector('tr[data-data="' + data + '"]')) return mostrarErro('Já existe um registro nesse dia.');

  const registro = { data, entrada, saida, motivo };
  ajustes.push(registro);
  guardar();
  inserirOrdenado(criarLinha(registro, true));
  pintarBadges();
  form.reset();
  aplicarFiltros();
});

corpo.addEventListener('click', (ev) => {         // delegação de evento: remover ajuste
  const botao = ev.target.closest('[data-remover]');
  if (!botao) return;
  const tr = botao.closest('tr');
  ajustes = ajustes.filter((a) => a.data !== tr.dataset.data);
  guardar();
  tr.remove();
  aplicarFiltros();
});

/* ---------- início ---------- */
ajustes = lerArmazenado().filter((a) => !corpo.querySelector('tr[data-data="' + a.data + '"]'));
ajustes.forEach((a) => inserirOrdenado(criarLinha(a, false)));
pintarBadges();
aplicarFiltros();
