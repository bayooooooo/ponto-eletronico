<?php
if (!function_exists('mb_strtolower')) { function mb_strtolower(string $t): string { return strtolower($t); } }
if (!function_exists('mb_strlen'))     { function mb_strlen(string $t): int { return strlen(utf8_decode($t)); } }

const JORNADA_MIN   = 480;  
const INTERVALO_MIN = 120;  
const DIAS_SEMANA   = ['Dom', 'Seg', 'Ter', 'Qua', 'Qui', 'Sex', 'Sáb'];


function horaParaMinutos(string $hora): int
{
    $partes = explode(':', $hora);
    return ((int)$partes[0]) * 60 + (int)($partes[1] ?? 0);
}


function minutosParaHora(int $min, bool $comSinal = false): string
{
    if ($min < 0) {
        $sinal = '-';
    } elseif ($comSinal) {
        $sinal = '+';
    } else {
        $sinal = '';
    }
    $min = abs($min);
    return $sinal . sprintf('%02d:%02d', intdiv($min, 60), $min % 60);
}


function calcularTrabalhado(?string $entrada, ?string $saida = null): int
{
    if ($entrada === null) {
        return 0;                                
    }
    $fim   = ($saida !== null) ? horaParaMinutos($saida) : horaParaMinutos(date('H:i'));
    $total = max(0, $fim - horaParaMinutos($entrada));
    if ($total > 360) {                           
        $total -= INTERVALO_MIN;
    }
    return $total;
}


function classificarDia(int $min, bool $emAndamento): string
{
    if ($emAndamento) {
        return 'andamento';
    } elseif ($min >= JORNADA_MIN + 15) {
        return 'extra';
    } elseif ($min >= JORNADA_MIN - 15) {
        return 'completo';
    }
    return 'pendente';
}

function rotuloSituacao(string $situacao): string
{
    switch ($situacao) {                            // seleção múltipla
        case 'andamento': return 'Em andamento';
        case 'extra':     return 'Hora extra';
        case 'completo':  return 'Jornada completa';
        default:          return 'A compensar';
    }
}

/* ---------- FUNÇÃO 5: monta a MATRIZ do histórico (hoje + últimos dias úteis) ---------- */
function gerarHistorico(array $hoje): array
{
    $padroes  = [                                   // vetor de padrões [entrada, saída]
        ['08:00', '18:00'], ['07:55', '18:25'], ['08:00', '17:40'],
        ['08:00', '18:45'], ['08:05', '17:50'], ['08:00', '17:59'],
    ];
    $lista = [];
    if ($hoje['entrada'] !== null) {
        $lista[] = ['data' => date('Y-m-d'), 'entrada' => $hoje['entrada'], 'saida' => $hoje['saida']];
    }
    $dia = strtotime('-1 day');
    $i   = 0;
    while ($i < 21) {                               // repetição: 21 dias úteis anteriores
        $diaSemana = (int)date('w', $dia);
        if ($diaSemana !== 0 && $diaSemana !== 6) {
            $p       = $padroes[$i % count($padroes)];
            $lista[] = ['data' => date('Y-m-d', $dia), 'entrada' => $p[0], 'saida' => $p[1]];
            $i++;
        }
        $dia = strtotime('-1 day', $dia);
    }
    return $lista;
}

/* ---------- FUNÇÃO 6: procura um registro pela data (busca no vetor) ---------- */
function buscarRegistro(array $historico, string $data): ?array
{
    foreach ($historico as $registro) {
        if ($registro['data'] === $data) {
            return $registro;
        }
    }
    return null;
}

/* ---------- FUNÇÃO 7: soma de minutos de toda a lista ---------- */
function somarMinutos(array $historico): int
{
    $total = 0;
    foreach ($historico as $r) {
        $total += calcularTrabalhado($r['entrada'], $r['saida']);
    }
    return $total;
}

/* ---------- FUNÇÃO 8: banco de horas (saldo acumulado em minutos) ---------- */
function saldoBancoHoras(array $historico): int
{
    $saldo = 0;
    foreach ($historico as $r) {
        if ($r['saida'] !== null) {                 // só dias já encerrados
            $saldo += calcularTrabalhado($r['entrada'], $r['saida']) - JORNADA_MIN;
        }
    }
    return $saldo;
}

/* ---------- FUNÇÃO 9: minutos de cada dia da semana atual (vetor de 7 posições, seg→dom) ---------- */
function minutosDaSemana(array $historico): array
{
    $inicio = strtotime('monday this week');
    $semana = [];
    for ($i = 0; $i < 7; $i++) {                    // repetição com contador
        $data = date('Y-m-d', strtotime("+$i day", $inicio));
        $reg  = buscarRegistro($historico, $data);
        $semana[] = $reg ? calcularTrabalhado($reg['entrada'], $reg['saida']) : 0;
    }
    return $semana;
}

function nomeDiaSemana(string $data): string
{
    return DIAS_SEMANA[(int)date('w', strtotime($data))];
}

/* ---------- FUNÇÃO 10: valida login percorrendo a matriz de usuários ---------- */
function buscarUsuario(array $usuarios, string $login, string $senha): ?array
{
    $login = mb_strtolower(trim($login));
    foreach ($usuarios as $u) {
        $confere = ($login === $u['login'] || $login === $u['email']);
        if ($confere && $senha === $u['senha']) {
            return $u;
        }
    }
    return null;
}

function usuariosCadastrados(): array
{
    $padrao = [[
        'nome'  => 'Kauã Themenson',
        'login' => 'admin',
        'email' => 'admin@eponto.local',
        'senha' => 'admin',
    ]];
    return array_merge($padrao, $_SESSION['usuarios'] ?? []);
}

/* ---------- FUNÇÃO 11: bater ponto (entrada → saída → jornada encerrada) ---------- */
function registrarBatida(): array
{
    $agora = date('H:i');
    if ($_SESSION['hoje']['entrada'] === null) {
        $_SESSION['hoje']['entrada'] = $agora;
        $tipo = 'entrada';
    } elseif ($_SESSION['hoje']['saida'] === null) {
        $_SESSION['hoje']['saida'] = $agora;
        $tipo = 'saida';
    } else {
        $tipo = 'encerrada';
    }
    return ['tipo' => $tipo, 'hora' => $agora, 'hoje' => $_SESSION['hoje']];
}

function e(string $texto): string                   // escapa HTML
{
    return htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');
}
