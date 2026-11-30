<?php
/** Cabeçalho comum das páginas internas: <head> + menu lateral + barra superior. */
$meses = ['janeiro','fevereiro','março','abril','maio','junho','julho','agosto','setembro','outubro','novembro','dezembro'];
$dataExtenso = date('j') . ' de ' . $meses[(int)date('n') - 1] . ' de ' . date('Y');
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>E-Ponto</title>
  <link rel="preload" href="assets/fonts/inclusive-sans-latin-400-normal.woff2" as="font" type="font/woff2" crossorigin>
  <link rel="stylesheet" href="assets/css/fontes.css">
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            verde: '#22C55E',
            mata: '#15803D',
            noite: '#061A0D',
            gelo: '#EEEDED',
            cinza: '#E7E7E7',
            papel: '#F4F4EF'
          },
          fontFamily: {
            sans: ['"Inclusive Sans"', 'system-ui', 'sans-serif'],
            num: ['"Iosevka Charon"', 'ui-monospace', 'monospace'],
            jeju: ['"Jeju Gothic"', 'system-ui', 'sans-serif']
          }
        }
      }
    };
  </script>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="min-h-screen bg-papel font-sans text-black">
  <div id="fundoMenu" class="fixed inset-0 z-30 hidden bg-black/50 lg:hidden"></div>
  <aside id="menuLateral" class="fixed inset-y-0 left-0 z-40 w-72 -translate-x-full bg-noite transition-transform duration-300 lg:translate-x-0">
    <?php include __DIR__ . '/menu.php'; ?>
  </aside>

  <div class="lg:pl-72">
    <header class="flex items-center justify-between gap-4 border-b border-black/10 bg-white px-4 py-4 sm:px-8">
      <button id="btnMenu" class="rounded-lg p-2 hover:bg-gelo focus-visible:ring-2 focus-visible:ring-verde lg:hidden" aria-label="Abrir menu" aria-controls="menuLateral" aria-expanded="false">
        <?= icone('menu', 'h-7 w-7') ?>
      </button>
      <p class="hidden font-jeju text-lg text-black/60 sm:block"><?= $dataExtenso ?></p>
      <div class="ml-auto flex items-center gap-4 sm:gap-6">
        <button class="rounded-full p-2 hover:bg-gelo focus-visible:ring-2 focus-visible:ring-verde" aria-label="Notificações"><?= icone('sino', 'h-7 w-7') ?></button>
        <a href="usuario.php" class="flex items-center gap-3 rounded-xl p-1 hover:bg-gelo focus-visible:ring-2 focus-visible:ring-verde" aria-label="Abrir perfil de <?= e($usuario['nome']) ?>">
          <span class="grid h-12 w-12 place-items-center rounded-full border border-mata text-mata"><?= icone('usuario', 'h-9 w-9') ?></span>
          <span class="hidden font-jeju text-xl sm:block"><?= e($usuario['nome']) ?></span>
        </a>
      </div>
    </header>
    <main class="px-4 py-6 sm:px-8 sm:py-8">
