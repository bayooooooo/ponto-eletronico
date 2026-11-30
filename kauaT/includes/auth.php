<?php

require_once __DIR__ . '/funcoes.php';
require_once __DIR__ . '/icones.php';
date_default_timezone_set('America/Sao_Paulo');
session_start();

if (empty($_SESSION['usuario'])) {         
    header('Location: index.php');
    exit;
}

if (!isset($_SESSION['hoje'])) {           
    $_SESSION['hoje'] = [
        'entrada' => (date('H:i') >= '08:00') ? '08:00' : null,
        'saida'   => null,
    ];
}

$usuario   = $_SESSION['usuario'];
$historico = gerarHistorico($_SESSION['hoje']);
