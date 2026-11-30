<?php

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
<div class="grid min-h-screen lg:grid-cols-[1fr_minmax(0,46rem)]">

  <section class="relative hidden flex-col justify-between overflow-hidden bg-noite p-12 text-white lg:flex" aria-label="E-Ponto">
    <div>
      <p class="font-num text-6xl font-bold leading-none">E-</p>
      <p class="-mt-1 font-num text-8xl font-bold italic leading-none text-verde">Ponto</p>
    </div>

    <div class="mx-auto w-full max-w-[34rem]">
      <img src="assets/img/ilustracao-login.svg" alt="Pessoa registrando o ponto em um painel digital" class="h-auto w-full">
    </div>

    <div class="max-w-md">
      <h2 class="font-jeju text-4xl leading-tight">Sua jornada, organizada em um só lugar.</h2>
      <p class="mt-4 text-lg text-white/70">Registre seus horários e acompanhe suas horas de trabalho com facilidade.</p>
    </div>
  </section>

  
  <main class="flex items-center justify-center px-4 py-10 sm:px-8">
    <div class="w-full max-w-xl rounded-2xl border border-black/40 bg-white p-6 shadow-[0_14px_40px_-12px_rgba(6,26,13,.35)] sm:p-10">
      <p class="mb-6 text-center font-num text-4xl font-bold italic text-mata lg:hidden">E-Ponto</p>
