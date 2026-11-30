<?php

require_once __DIR__ . '/includes/funcoes.php';
require_once __DIR__ . '/includes/icones.php';
date_default_timezone_set('America/Sao_Paulo');
session_start();

$enviado = false;
$erro    = '';
$email   = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erro = 'Digite um e-mail válido.';
    } else {
        $enviado = true;
    }
}

include __DIR__ . '/includes/publico_ini.php';
?>
      <h1 class="text-center text-3xl font-bold italic sm:text-4xl">Esqueceu sua senha?</h1>
      <?php if ($enviado): ?>
        <div class="mt-8 rounded-xl border border-mata bg-verde/10 p-5 text-center" role="status">
          <span class="mx-auto mb-2 grid h-12 w-12 place-items-center rounded-full bg-verde text-white"><?= icone('ok', 'h-7 w-7') ?></span>
          <p class="font-bold">Pedido enviado!</p>
          <p class="mt-1">Se <strong><?= e($email) ?></strong> estiver cadastrado, você receberá uma nova senha em instantes.</p>
        </div>
        <p class="mt-6 text-center"><a href="index.php" class="link-verde">Voltar para o login</a></p>
      <?php else: ?>
        <p class="mt-4 text-center text-lg">Informe seu e-mail para receber uma nova senha.</p>
        <form id="formEsqueci" method="post" action="esqueci.php" class="mt-8 space-y-6" novalidate>
          <div>
            <label for="email" class="rotulo">E-mail</label>
            <input id="email" name="email" type="email" autocomplete="email" class="campo" placeholder="seu@gmail.com" value="<?= e($email) ?>" required>
            <p class="erro-msg <?= $erro ? '' : 'hidden' ?>" data-erro="email"><?= e($erro) ?></p>
          </div>
          <button type="submit" class="btn-verde w-full">Confirmar</button>
        </form>
        <p class="mt-6 text-center"><a href="index.php" class="link-verde">Voltar para o login</a></p>
      <?php endif; ?>
<?php
$scripts = ['formularios.js'];
include __DIR__ . '/includes/publico_fim.php';
