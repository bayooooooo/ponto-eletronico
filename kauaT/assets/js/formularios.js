/* ===== Login, cadastro e "esqueci a senha": validação no navegador ===== */
const ERRO_BORDA = ['border-[#b91c1c]', 'focus:ring-[#b91c1c]/40'];
const emailValido = (v) => /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(v);

function mostrarErro(campo, texto) {
  const aviso = document.querySelector('[data-erro="' + campo.id + '"]');
  campo.classList.toggle(ERRO_BORDA[0], Boolean(texto));
  campo.setAttribute('aria-invalid', texto ? 'true' : 'false');
  if (!aviso) return;
  aviso.textContent = texto;
  aviso.classList.toggle('hidden', !texto);
}

/* ---- login: mostrar/ocultar senha e campos vazios ---- */
const formLogin = document.getElementById('formLogin');
if (formLogin) {
  const senha = document.getElementById('senha');
  const ver   = document.getElementById('verSenha');
  ver.addEventListener('click', () => {
    const mostrar = senha.type === 'password';
    senha.type = mostrar ? 'text' : 'password';
    ver.querySelector('[data-icone="mostrar"]').classList.toggle('hidden', mostrar);
    ver.querySelector('[data-icone="ocultar"]').classList.toggle('hidden', !mostrar);
    ver.setAttribute('aria-label', mostrar ? 'Ocultar senha' : 'Mostrar senha');
  });
  formLogin.addEventListener('submit', (ev) => {
    const vazio = ['login', 'senha'].map((id) => document.getElementById(id)).filter((c) => !c.value.trim());
    ['login', 'senha'].forEach((id) => document.getElementById(id).classList.remove(ERRO_BORDA[0]));
    if (vazio.length) {
      ev.preventDefault();
      vazio.forEach((c) => c.classList.add(ERRO_BORDA[0]));
      vazio[0].focus();
    }
  });
}

/* ---- esqueci a senha ---- */
const formEsqueci = document.getElementById('formEsqueci');
if (formEsqueci) {
  formEsqueci.addEventListener('submit', (ev) => {
    const campo = document.getElementById('email');
    if (!emailValido(campo.value.trim())) {
      ev.preventDefault();
      mostrarErro(campo, 'Digite um e-mail válido.');
      campo.focus();
    }
  });
}

/* ---- cadastro ---- */
const formCadastro = document.getElementById('formCadastro');
if (formCadastro) {
  const regras = {
    nome:      (v) => (v.trim().length >= 2 ? '' : 'Informe seu nome.'),
    sobrenome: (v) => (v.trim().length >= 2 ? '' : 'Informe seu sobrenome.'),
    telefone:  (v) => (v.replace(/\D/g, '').length >= 10 ? '' : 'Informe o telefone com DDD.'),
    email:     (v) => (emailValido(v.trim()) ? '' : 'Digite um e-mail válido.'),
    senha:     (v) => (v.length >= 6 ? '' : 'A senha precisa ter pelo menos 6 caracteres.'),
  };

  // máscara do telefone: (47) 91234-5678
  const tel = document.getElementById('telefone');
  tel.addEventListener('input', () => {
    const n = tel.value.replace(/\D/g, '').slice(0, 11);
    let t = n;
    if (n.length > 6)      t = '(' + n.slice(0, 2) + ') ' + n.slice(2, n.length === 11 ? 7 : 6) + '-' + n.slice(n.length === 11 ? 7 : 6);
    else if (n.length > 2) t = '(' + n.slice(0, 2) + ') ' + n.slice(2);
    tel.value = t;
  });

  // medidor de força da senha
  const senha = document.getElementById('senha');
  const barra = document.getElementById('forcaSenha');
  const texto = document.getElementById('forcaTexto');
  const niveis = ['', 'Fraca', 'Razoável', 'Boa', 'Forte'];
  senha.addEventListener('input', () => {
    const v = senha.value;
    let pontos = 0;
    if (v.length >= 6) pontos++;
    if (v.length >= 10) pontos++;
    if (/[A-Z]/.test(v) && /[a-z]/.test(v)) pontos++;
    if (/\d/.test(v) && /[^A-Za-z0-9]/.test(v)) pontos++;
    barra.style.width = (v ? Math.max(1, pontos) * 25 : 0) + '%';
    barra.style.opacity = String(0.45 + pontos * 0.14);
    texto.textContent = v ? 'Força da senha: ' + niveis[Math.max(1, pontos)] : '\u00A0';
  });

  // valida ao sair do campo e ao enviar
  Object.keys(regras).forEach((id) => {
    const campo = document.getElementById(id);
    campo.addEventListener('blur', () => { if (campo.value) mostrarErro(campo, regras[id](campo.value)); });
    campo.addEventListener('input', () => { if (campo.getAttribute('aria-invalid') === 'true') mostrarErro(campo, regras[id](campo.value)); });
  });
  formCadastro.addEventListener('submit', (ev) => {
    let primeiro = null;
    Object.keys(regras).forEach((id) => {
      const campo = document.getElementById(id);
      const msg = regras[id](campo.value);
      mostrarErro(campo, msg);
      if (msg && !primeiro) primeiro = campo;
    });
    if (primeiro) { ev.preventDefault(); primeiro.focus(); }
  });
}
