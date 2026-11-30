<?php

require_once __DIR__ . '/includes/funcoes.php';
session_start();

$nome = '';
$sobrenome = '';
$telefone = '';
$email = '';
$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome =$_POST['nome'] ?? '';
    $sobrenome =$_POST['sobrenome'] ?? '';
    $telefone =$_POST['telefone'] ?? '';
    $email = $_POST['email'] ?? '';
    $senha = $_POST['senha'] ?? '';

    if ($nome === '' || $sobrenome === '' || $telefone === '' || $email === '' || $senha === '') {
        $erro = 'Preencha todos os campos.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erro = 'Digite um e-mail válido.';
    } elseif (strlen($senha) < 6) {
        $erro = 'A senha precisa ter pelo menos 6 caracteres.';
    } else {
        foreach (usuariosCadastrados() as $usuario) {
            if ($email === $usuario['email']) {
                $erro = 'Este e-mail já está cadastrado.';
                break;
            }
        }

        if ($erro === '') {
            $_SESSION['usuarios'][] = [
                'nome' => $nome . ' ' . $sobrenome,
                'login' => $email,
                'email' => $email,
                'telefone' => $telefone,
                'senha' => $senha,
            ];
            header('Location: index.php?cadastro=1');
            exit;
        }
    }
}

include __DIR__ . '/includes/publico_ini.php';
?>
      <h1 class="text-center text-3xl font-bold italic sm:text-4xl">Cadastre-se</h1>
      <?php if ($erro !== ''): ?>
        <p class="mt-6 rounded-xl border border-[#b91c1c]/40 bg-[#b91c1c]/5 px-4 py-3 text-[#b91c1c]" role="alert"><?= e($erro) ?></p>
      <?php endif; ?>
      <form method="post" action="cadastro.php" class="mt-8 space-y-5">
        <div>
          <label for="nome" class="rotulo">Nome</label>
          <input id="nome" name="nome" type="text" autocomplete="given-name" class="campo" placeholder="Seu nome" value="<?= e($nome) ?>" required>
        </div>
        <div>
          <label for="sobrenome" class="rotulo">Sobrenome</label>
          <input id="sobrenome" name="sobrenome" type="text" autocomplete="family-name" class="campo" placeholder="Seu sobrenome" value="<?= e($sobrenome) ?>" required>
        </div>
        <div>
          <label for="telefone" class="rotulo">Telefone</label>
          <input id="telefone" name="telefone" type="tel" autocomplete="tel" class="campo" placeholder="(47) 90000-0000" value="<?= e($telefone) ?>" required>
        </div>
        <div>
          <label for="email" class="rotulo">E-mail</label>
          <input id="email" name="email" type="email" autocomplete="email" class="campo" placeholder="seu@gmail.com" value="<?= e($email) ?>" required>
        </div>
        <div>
          <label for="senha" class="rotulo">Senha</label>
          <input id="senha" name="senha" type="password" autocomplete="new-password" minlength="6" class="campo" placeholder="Mínimo 6 caracteres" required>
        </div>
        <button type="submit" class="btn-verde w-full">Inscrever-se</button>
      </form>
      <p class="mt-6 text-center text-sm font-bold italic sm:text-base">Já tem conta? <a href="index.php" class="link-verde">Entrar</a></p>
<?php
include __DIR__ . '/includes/publico_fim.php';
