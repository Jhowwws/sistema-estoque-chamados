<?php
// Uso: php database/criar_usuario.php "Nome" email@exemplo.com senha
if (PHP_SAPI !== 'cli' || $argc !== 4) {
    exit("Uso: php database/criar_usuario.php \"Nome\" email senha\n");
}
$c = require __DIR__ . '/../config/config.php';
$db = new PDO($c['dsn'], $c['usuario'], $c['senha'], [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
$db->prepare('INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)')
   ->execute([$argv[1], $argv[2], password_hash($argv[3], PASSWORD_DEFAULT)]);
echo "Usuário criado.\n";
