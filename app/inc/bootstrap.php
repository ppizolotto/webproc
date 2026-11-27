<?php
// Inicialização comum: sessão, conexão PDO e funções auxiliares.
// Substitui o antigo conexao.php (mysql_connect), que não constava no relatório.

declare(strict_types=1);

$CONFIG = require __DIR__ . '/config.php';
define('APP_ROOT', dirname(__DIR__));

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
    session_name('webproc');
    session_start();
}

function db(): PDO
{
    static $pdo = null;
    global $CONFIG;
    if ($pdo === null) {
        $c = $CONFIG['db'];
        $pdo = new PDO(
            "mysql:host={$c['host']};dbname={$c['name']};charset=utf8mb4",
            $c['user'],
            $c['pass'],
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]
        );
    }
    return $pdo;
}

function cfg(string $chave)
{
    global $CONFIG;
    return $CONFIG[$chave] ?? null;
}

/** Escapa texto para HTML. */
function h(?string $s): string
{
    return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
}

/** URL relativa à raiz do app, funciona em http://localhost/webcac/app/ ou num vhost. */
function url(string $caminho = ''): string
{
    $script = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '/index.php');
    $base = rtrim(dirname($script), '/');
    if (str_ends_with($base, '/admin')) {
        $base = substr($base, 0, -6);
    }
    return $base . '/' . ltrim($caminho, '/');
}

function redirecionar(string $caminho): never
{
    header('Location: ' . url($caminho));
    exit;
}

function flash(?string $msg = null, string $tipo = 'ok'): ?array
{
    if ($msg !== null) {
        $_SESSION['flash'] = ['msg' => $msg, 'tipo' => $tipo];
        return null;
    }
    $f = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $f;
}

// ---------- CSRF ----------
function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_campo(): string
{
    return '<input type="hidden" name="csrf" value="' . csrf_token() . '">';
}

function csrf_verificar(): void
{
    if (!hash_equals(csrf_token(), (string) ($_POST['csrf'] ?? ''))) {
        http_response_code(400);
        exit('Requisição inválida (token CSRF). Volte e tente novamente.');
    }
}

// ---------- Validações ----------
function so_digitos(?string $s): string
{
    return preg_replace('/\D+/', '', (string) $s);
}

function cpf_valido(string $cpf): bool
{
    $cpf = so_digitos($cpf);
    if (strlen($cpf) !== 11 || preg_match('/^(\d)\1{10}$/', $cpf)) {
        return false;
    }
    for ($t = 9; $t < 11; $t++) {
        $s = 0;
        for ($i = 0; $i < $t; $i++) {
            $s += (int) $cpf[$i] * (($t + 1) - $i);
        }
        if ((int) $cpf[$t] !== ((10 * $s) % 11) % 10) {
            return false;
        }
    }
    return true;
}

function cpf_formatar(string $cpf): string
{
    $d = so_digitos($cpf);
    return strlen($d) === 11 ? substr($d, 0, 3) . '.' . substr($d, 3, 3) . '.' . substr($d, 6, 3) . '-' . substr($d, 9) : $cpf;
}

function data_br(?string $iso): string
{
    if (!$iso) {
        return '';
    }
    $t = strtotime($iso);
    return $t ? date('d/m/Y', $t) : '';
}

/** Converte dd/mm/aaaa (ou aaaa-mm-dd) para aaaa-mm-dd; null se inválida. */
function data_iso(string $s): ?string
{
    $s = trim($s);
    if (preg_match('#^(\d{2})/?(\d{2})/?(\d{4})$#', $s, $m) && checkdate((int) $m[2], (int) $m[1], (int) $m[3])) {
        return "{$m[3]}-{$m[2]}-{$m[1]}";
    }
    if (preg_match('#^(\d{4})-(\d{2})-(\d{2})$#', $s, $m) && checkdate((int) $m[2], (int) $m[3], (int) $m[1])) {
        return $s;
    }
    return null;
}

function numero_inscricao(int $id): string
{
    return str_pad((string) $id, 6, '0', STR_PAD_LEFT);
}

// ---------- Domínio ----------

/** Ícones por curso. No original eram if() comparando o nome do curso (ver original/grafico.php). */
function icone_curso(string $icone): string
{
    $mapa = [
        'informatica' => '💻',
        'agro'        => '🚜',
        'agro_medio'  => '🚜📒',
        'info_medio'  => '💻📒',
        'ambiente'    => '🌳',
        'imoveis'     => '🏠',
    ];
    return '<span class="icone" aria-hidden="true">' . ($mapa[$icone] ?? '🎓') . '</span>';
}

function cursos(bool $soAbertos = false): array
{
    $sql = 'SELECT * FROM cursos' . ($soAbertos ? ' WHERE aberto = 1' : '') . ' ORDER BY id';
    return db()->query($sql)->fetchAll();
}

/** Edital com inscrições abertas hoje, se houver. */
function edital_aberto(): ?array
{
    $e = db()->query('SELECT * FROM editais WHERE CURDATE() BETWEEN data_inicial AND data_final ORDER BY data_final LIMIT 1')->fetch();
    return $e ?: null;
}

// ---------- Autenticação ----------
function candidato_logado(): ?array
{
    if (empty($_SESSION['candidato_id'])) {
        return null;
    }
    $st = db()->prepare('SELECT c.*, k.nome AS curso_nome FROM candidatos c JOIN cursos k ON k.id = c.curso_id WHERE c.id = ?');
    $st->execute([$_SESSION['candidato_id']]);
    return $st->fetch() ?: null;
}

function exigir_candidato(): array
{
    $c = candidato_logado();
    if (!$c) {
        redirecionar('login.php');
    }
    return $c;
}

function admin_logado(): ?array
{
    return $_SESSION['admin'] ?? null;
}

function exigir_admin(): array
{
    $a = admin_logado();
    if (!$a) {
        redirecionar('admin/login.php');
    }
    return $a;
}

require __DIR__ . '/layout.php';
