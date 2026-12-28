<?php
require __DIR__ . '/../includes/app.php';

if (validar_post()) {
    $u = query('SELECT * FROM usuarios WHERE email = ?', [campo('email')])->fetch();
    if ($u && password_verify(campo('senha'), $u['senha'])) {
        session_regenerate_id(true);
        $_SESSION['usuario'] = ['id' => $u['id'], 'nome' => $u['nome']];
        ir('index.php');
    }
    ir('login.php', 'E-mail ou senha incorretos.');
}

topo('Entrar'); ?>
<form method="post" class="cartao">
  <?= csrf() ?>
  <label>E-mail <input type="email" name="email" required></label>
  <label>Senha <input type="password" name="senha" required></label>
  <button>Entrar</button>
</form>
<?php rodape();
