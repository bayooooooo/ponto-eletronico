<?php
require_once __DIR__ . '/includes/auth.php';

$pagina = 'usuario';

include __DIR__ . '/includes/layout_ini.php';
?>
<h1 class="text-3xl font-bold sm:text-4xl">Meu usuário</h1>

<section class="cartao mt-6 max-w-2xl p-6 sm:p-8" aria-labelledby="tituloPerfil">
  <div class="flex items-center gap-4 border-b border-black/10 pb-6">
    <span class="grid h-16 w-16 place-items-center rounded-full bg-verde/15 text-mata">
      <?= icone('usuario', 'h-10 w-10') ?>
    </span>
    <div>
      <h2 id="tituloPerfil" class="text-2xl font-bold"><?= e($usuario['nome']) ?></h2>
      <p class="text-black/60">Dados da sua conta</p>
    </div>
  </div>

  <dl class="mt-6 space-y-4">
    <div>
      <dt class="font-bold text-black/60">Usuário</dt>
      <dd><?= e($usuario['login']) ?></dd>
    </div>
    <div>
      <dt class="font-bold text-black/60">E-mail</dt>
      <dd><?= e($usuario['email'] ?? 'Não informado') ?></dd>
    </div>
    <div>
      <dt class="font-bold text-black/60">Telefone</dt>
      <dd><?= e($usuario['telefone'] ?? 'Não informado') ?: 'Não informado' ?></dd>
    </div>
  </dl>

  <a href="dashboard.php" class="btn-verde mt-8">Voltar ao início</a>
</section>
<?php include __DIR__ . '/includes/layout_fim.php'; ?>
