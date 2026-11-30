/* ===== Bater ponto: câmera real (quando permitida) + registro no servidor ===== */
const video    = document.getElementById('video');
const moldura  = document.getElementById('moldura');
const anel     = document.getElementById('anel');
const iconeCam = document.getElementById('iconeCamera');
const mensagem = document.getElementById('mensagem');
const botao    = document.getElementById('btnBater');
const formBater = document.getElementById('formBater');
const aviso    = document.getElementById('aviso');

const dado = (id) => document.getElementById(id);
const paraMin = (h) => { const [a, b] = h.split(':').map(Number); return a * 60 + b; };
const abertura = Date.now();
const horaServidor = document.querySelector('[data-agora]').dataset.agora;   // hora do PHP (Brasília)
const minutosAgora = () => paraMin(horaServidor) + Math.floor((Date.now() - abertura) / 60000);
const paraHora = (min) => String(Math.floor(min / 60)).padStart(2, '0') + ':' + String(min % 60).padStart(2, '0');

/* ---- câmera ---- */
async function ligarCamera() {
  if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
    return semCamera('Este navegador não permite acessar a câmera. Usando o modo demonstração.');
  }
  try {
    const fluxo = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'user' }, audio: false });
    video.srcObject = fluxo;
    video.classList.remove('hidden');
    iconeCam.classList.add('hidden');
  } catch (erro) {
    semCamera('Câmera não liberada. Você ainda pode bater o ponto no modo demonstração.');
  }
}
function semCamera(texto) {
  aviso.textContent = texto;
  aviso.classList.remove('hidden');
}

/* ---- painel lateral ---- */
function atualizarPainel(hoje) {
  dado('pEntrada').textContent = hoje.entrada || '--:--';
  dado('pSaida').textContent   = hoje.saida || '--:--';

  let minutos = 0;
  if (hoje.entrada) {
    const fim = hoje.saida ? paraMin(hoje.saida) : minutosAgora();
    minutos = Math.max(0, fim - paraMin(hoje.entrada));
    if (minutos > 360) minutos -= 120;
  }
  dado('pHoras').textContent = paraHora(minutos);
}

/* ---- eventos ---- */
formBater.addEventListener('submit', (evento) => {
  evento.preventDefault();
  if (botao.disabled) return;

  botao.disabled = true;
  moldura.classList.add('scan');                     // efeito de varredura
  anel.classList.replace('border-mata', 'border-verde');
  mensagem.textContent = 'Reconhecendo rosto…';
  setTimeout(() => formBater.submit(), 1400);
});

atualizarPainel({ entrada: dado('pEntrada').textContent.trim().replace('--:--', ''), saida: dado('pSaida').textContent.trim().replace('--:--', '') });
ligarCamera();
