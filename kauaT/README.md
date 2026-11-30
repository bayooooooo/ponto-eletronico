# E-Ponto — sistema de ponto eletrônico
Projeto de **Desenvolvimento Web 1** + **Programação 1** · Kauã Themenson · pasta `kauaT`

## Como abrir
**Opção 1 (XAMPP/WAMP):** copie a pasta `kauaT` para `htdocs` e acesse `http://localhost/kauaT/`

**Opção 2 (PHP puro):** dentro da pasta, rode `php -S localhost:8000` e acesse `http://localhost:8000`

**Login:** usuário `admin` · senha `admin` (também funciona com quem se cadastrar em "Cadastre-se").

> Precisa de PHP 7.4+. O Tailwind é carregado pelo CDN, então é necessário ter internet; não precisa instalar Node.
> Para a câmera funcionar, abra por `localhost` e clique em **Permitir**. Sem câmera, o botão funciona em modo demonstração.

## Páginas
| Arquivo | O que faz |
|---|---|
| `index.php` | Login (admin/admin) com sessão |
| `cadastro.php` | Cadastro com validação em PHP e JS |
| `esqueci.php` | Recuperação de senha (simulada) |
| `dashboard.php` | Início: cards do dia, banco de horas, gráfico da semana |
| `ponto.php` | Bater ponto com câmera (entrada → saída) |
| `historico.php` | Tabela com filtros + formulário de ajuste manual |
| `usuario.php` | Dados da conta, aberto pelo ícone de pessoa |
| `logout.php` | Encerra a sessão |

---

## Onde está cada critério

### Desenvolvimento Web 1
| Critério | Onde |
|---|---|
| TailwindCSS | CDN incluído em `includes/publico_ini.php` e `includes/layout_ini.php` |
| Fontes não web safe | Inclusive Sans, Iosevka Charon e Jeju Gothic em `assets/fonts/` (`assets/css/fontes.css`) |
| Formulário + JS + tabela + eventos + CSS + filtros | `historico.php` + `assets/js/historico.js` (ajuste manual, 3 filtros, resumo, barra de meta) |
| Página principal (design) | `dashboard.php` e `index.php`, seguindo o Figma |
| Menu (include) | `includes/menu.php`, incluído por `includes/layout_ini.php` |
| Paleta de cores | Configuração do CDN nos cabeçalhos das páginas |

### Programação 1
| Critério | Onde |
|---|---|
| Login admin/admin + sessão (PHP) | `index.php`, `includes/auth.php`, `logout.php` |
| Estrutura de seleção | `if/elseif/switch` em `includes/funcoes.php` (`classificarDia`, `rotuloSituacao`, `registrarBatida`) |
| Estrutura de repetição | `foreach`, `for`, `while` em `gerarHistorico`, `somarMinutos`, `minutosDaSemana` |
| Vetor / matriz | `gerarHistorico()` devolve uma **matriz** de registros; é percorrida para somar, contar e buscar (`buscarRegistro`) |
| 3+ funções próprias | 11 funções em `includes/funcoes.php` (`horaParaMinutos`, `minutosParaHora`, `calcularTrabalhado`, `saldoBancoHoras`, `buscarUsuario`...) |

---

## Roteiro de apresentação (5 a 7 min)
1. **(30s) Ideia:** "O E-Ponto registra entrada e saída pela câmera e mostra horas e banco de horas." Mostre o Figma ao lado.
2. **(1 min) Login:** entre com `admin/admin`. Explique `session_start()`, a verificação em `includes/auth.php` e que, sem login, as páginas voltam para o `index.php`.
3. **(1 min) Início:** explique os cards e o gráfico. Abra `funcoes.php` e mostre `minutosDaSemana()` (vetor percorrido com `for`) e `calcularTrabalhado()` (seleção).
4. **(1 min) Ponto:** clique em **Bater ponto**. Mostre que registra a saída. Use "Reiniciar jornada" para repetir. Diga que a câmera é real e o reconhecimento facial é simulado.
5. **(2 min) Histórico (o mais importante em Web 1):** use os filtros, busque "qua", adicione um ajuste manual (mostre a validação de erro), remova.
6. **(1 min) Código:** mostre a paleta do Tailwind CDN, `assets/fonts/` e o `include` do menu.
7. **(30s) Fechamento:** cite o que foi mais difícil e o que você aprendeu.

