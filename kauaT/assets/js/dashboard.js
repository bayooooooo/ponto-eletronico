/* ===== Início: anima o gráfico e atualiza "Horas de hoje" em tempo real ===== */

// Barras crescem até a altura calculada no PHP (manipulação de CSS)
requestAnimationFrame(() => {
  document.querySelectorAll('.barra').forEach((barra, i) => {
    setTimeout(() => { barra.style.height = barra.dataset.altura + '%'; }, 80 * i);
  });
});

// Mesma regra do PHP (calcularTrabalhado): desconta 2h de almoço se passar de 6h
// Parte da hora que o PHP mandou (data-agora) e soma o tempo decorrido na página,
// assim PHP e JavaScript sempre concordam, mesmo se o relógio do navegador for diferente.
const aberturaDaPagina = Date.now();
function minutosAgora(horaServidor) {
  const [h, m] = horaServidor.split(':').map(Number);
  return h * 60 + m + Math.floor((Date.now() - aberturaDaPagina) / 60000);
}
function minutosTrabalhados(entrada, horaServidor) {
  const [h, m] = entrada.split(':').map(Number);
  let total = Math.max(0, minutosAgora(horaServidor) - (h * 60 + m));
  if (total > 360) total -= 120;
  return total;
}
function paraHora(min) {
  return String(Math.floor(min / 60)).padStart(2, '0') + ':' + String(min % 60).padStart(2, '0');
}

const cartaoHoras = document.getElementById('horasHoje');
if (cartaoHoras && cartaoHoras.dataset.entrada) {
  const atualizar = () => { cartaoHoras.textContent = paraHora(minutosTrabalhados(cartaoHoras.dataset.entrada, cartaoHoras.dataset.agora)); };
  atualizar();
  setInterval(atualizar, 15000);
}
