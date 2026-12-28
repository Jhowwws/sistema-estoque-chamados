<?php
session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax']);

function db(): PDO
{
    static $db = null;
    if ($db === null) {
        $c = require __DIR__ . '/../config/config.php';
        $db = new PDO($c['dsn'], $c['usuario'], $c['senha'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }
    return $db;
}

function query(string $sql, array $dados = []): PDOStatement
{
    $st = db()->prepare($sql);
    $st->execute($dados);
    return $st;
}

function e($valor): string
{
    return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
}

function ir(string $pagina, string $aviso = ''): never
{
    $_SESSION['aviso'] = $aviso;
    header("Location: $pagina");
    exit;
}

function exigir_login(): void
{
    if (empty($_SESSION['usuario'])) {
        ir('login.php');
    }
}

function csrf(): string
{
    $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
    return '<input type="hidden" name="csrf" value="' . $_SESSION['csrf'] . '">';
}

function validar_post(): bool
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        return false;
    }
    if (!hash_equals($_SESSION['csrf'] ?? '', (string) ($_POST['csrf'] ?? ''))) {
        http_response_code(403);
        exit('Requisição inválida.');
    }
    return true;
}

function campo(string $nome): string
{
    return is_string($_POST[$nome] ?? null) ? trim($_POST[$nome]) : '';
}

function inteiro(string $nome, int $minimo = 0): ?int
{
    $v = filter_var(campo($nome), FILTER_VALIDATE_INT, ['options' => ['min_range' => $minimo, 'max_range' => 1000000]]);
    return $v === false ? null : $v;
}

function topo(string $titulo): void
{
    $aviso = $_SESSION['aviso'] ?? '';
    unset($_SESSION['aviso']);
    echo '<!doctype html><html lang="pt-BR"><head><meta charset="utf-8">'
       . '<meta name="viewport" content="width=device-width, initial-scale=1">'
       . '<title>' . e($titulo) . '</title><link rel="stylesheet" href="estilo.css"></head><body>';
    if (!empty($_SESSION['usuario'])) {
        echo '<nav><a href="index.php">Painel</a><a href="produtos.php">Estoque</a><a href="chamados.php">Chamados</a>'
           . '<form method="post" action="sair.php">' . csrf() . '<button>Sair</button></form></nav>';
    }
    echo '<main><h1>' . e($titulo) . '</h1>';
    if ($aviso !== '') {
        echo '<p class="aviso">' . e($aviso) . '</p>';
    }
}

function rodape(): void
{
    echo '</main></body></html>';
}
