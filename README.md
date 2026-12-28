# Sistema de Estoque e Chamados

Sistema web em PHP e MariaDB para pequenas empresas controlarem materiais e pedidos de suporte.

> Projeto de demonstração com dados fictícios.

## Funcionalidades

- Login com senha criptografada
- Cadastro e busca de produtos
- Entradas e saídas com histórico e bloqueio de saldo negativo
- Alerta de estoque abaixo do mínimo
- Abertura, filtro e acompanhamento de chamados
- Consultas preparadas, proteção CSRF e escape de HTML

## Como rodar (XAMPP no Windows)

Requer PHP 8.1 ou superior.

1. Copie a pasta do projeto para `C:\xampp\htdocs`.
2. Inicie o Apache e o MySQL no painel do XAMPP.
3. No phpMyAdmin, importe `database/schema.sql`.
4. Na pasta do projeto, crie o primeiro usuário:
   ```
   C:\xampp\php\php.exe database\criar_usuario.php "Admin" admin@exemplo.com SuaSenha
   ```
5. Acesse `http://localhost/sistema-estoque-chamados/public/login.php`.

## Observação

A configuração padrão é apenas para uso local. Em um servidor, aponte a raiz do site para `public/` e use um usuário de banco com senha.
