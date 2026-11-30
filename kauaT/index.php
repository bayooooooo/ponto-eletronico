<?php
require_once __DIR__ . '/includes/funcoes.php';
require_once __DIR__ . '/includes/icones.php';

date_default_timezone_set('America/Sao_Paulo');

session_start();

if (!empty($_SESSION['usuario'])) {
  header('Location: dashboard.php');
  exit;
}
  
$erro = '';
$login = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $login = trim($_POST['login'] ?? '');
  $senha = $_POST['senha'] ?? '';

  if ($login === '' || $senha === '') {                       
    $erro = 'Preencha o usuário e a senha.';
  } else {
    $achado = buscarUsuario(usuariosCadastrados(), $login, $senha);
    if ($achado !== null) {
      session_regenerate_id(true);
      $_SESSION['usuario'] = [
        'nome' => $achado['nome'],
        'login' => $achado['login'],
        'email' => $achado['email'],
        'telefone' => $achado['telefone'] ?? '',
      ];
      header('Location: dashboard.php');
      exit;
    }
    $erro = 'Usuário ou senha incorretos.';
  }
}

include __DIR__ . '/includes/publico_ini.php';
?>
<h1 class="text-center text-3xl font-bold italic sm:text-4xl">Bem vindo de volta!</h1>

<?php if (isset($_GET['cadastro'])): ?>
  <p class="mt-6 rounded-xl border border-mata bg-verde/10 px-4 py-3 text-mata" role="status">Cadastro feito! Entre com
    seu e-mail e senha.</p>
<?php endif; ?>
<?php if (isset($_GET['saiu'])): ?>
  <p class="mt-6 rounded-xl bg-gelo px-4 py-3" role="status">Você saiu da sua conta.</p>
<?php endif; ?>
<?php if ($erro !== ''): ?>
  <p class="mt-6 rounded-xl border border-[#b91c1c]/40 bg-[#b91c1c]/5 px-4 py-3 font-bold text-[#b91c1c]" role="alert">
    <?= e($erro) ?></p>
<?php endif; ?>

<form id="formLogin" method="post" action="index.php" class="mt-8 space-y-6" novalidate>
  <div>
    <label for="login" class="rotulo">Usuário ou e-mail</label>
    <input id="login" name="login" type="text" class="campo" placeholder="admin"
      value="<?= e($login) ?>" required>
  </div>
  <div>
    <label for="senha" class="rotulo italic">senha</label>
    <div class="relative">
      <input id="senha" name="senha" type="password"  class="campo pr-14"
        placeholder="••••••••••••" required>
      <button type="button" id="verSenha"
        class="absolute right-2 top-1/2 -translate-y-1/2 rounded-lg p-2 text-black/60 hover:text-black focus-visible:ring-2 focus-visible:ring-verde"
        aria-label="Mostrar senha">
        <span data-icone="mostrar"><?= icone('olho', 'h-6 w-6') ?></span>
        <span data-icone="ocultar" class="hidden"><?= icone('olho-off', 'h-6 w-6') ?></span>
      </button>
    </div>
    <div class="mt-2 text-right"><a href="esqueci.php" class="text-sm link-verde">Esqueci minha senha</a></div>
  </div>
  <button type="submit" class="btn-verde w-full">Entrar</button>
</form>

<p class="mt-8 text-center text-sm font-bold italic sm:text-base">Ainda não tem uma conta? <a href="cadastro.php"
    class="link-verde">Cadastre-se aqui.</a></p>
<?php
$scripts = ['formularios.js'];
include __DIR__ . '/includes/publico_fim.php';
