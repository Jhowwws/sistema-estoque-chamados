<?php
// Padrões do XAMPP. Em produção, use variáveis de ambiente e um usuário com senha.
return [
    'dsn'     => getenv('DB_DSN') ?: 'mysql:host=127.0.0.1;dbname=estoque_chamados;charset=utf8mb4',
    'usuario' => getenv('DB_USER') ?: 'root',
    'senha'   => getenv('DB_PASS') ?: '',
];
