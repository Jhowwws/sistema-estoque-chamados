<?php
require __DIR__ . '/../includes/app.php';
exigir_login();

if (validar_post()) {
    if (campo('acao') === 'novo') {
        $nome = mb_substr(campo('nome'), 0, 120);
        $qtd = inteiro('quantidade');
        $min = inteiro('minimo');
        if ($nome === '' || $qtd === null || $min === null) {
            ir('produtos.php', 'Preencha os campos corretamente.');
        }
        query('INSERT INTO produtos (nome, quantidade, minimo) VALUES (?, ?, ?)', [$nome, $qtd, $min]);
        ir('produtos.php', 'Produto cadastrado.');
    }

    $id = inteiro('id', 1);
    $qtd = inteiro('quantidade', 1);
    $tipo = campo('tipo');
    if ($id === null || $qtd === null || !in_array($tipo, ['entrada', 'saida'], true)) {
        ir('produtos.php', 'Movimentação inválida.');
    }
    db()->beginTransaction();
    // A condição no UPDATE impede saldo negativo, mesmo com acessos simultâneos.
    $sql = $tipo === 'entrada'
        ? query('UPDATE produtos SET quantidade = quantidade + ? WHERE id = ?', [$qtd, $id])
        : query('UPDATE produtos SET quantidade = quantidade - ? WHERE id = ? AND quantidade >= ?', [$qtd, $id, $qtd]);
    if ($sql->rowCount() === 0) {
        db()->rollBack();
        ir('produtos.php', 'Saldo insuficiente ou produto inexistente.');
    }
    query('INSERT INTO movimentacoes (produto_id, usuario_id, tipo, quantidade) VALUES (?, ?, ?, ?)',
        [$id, $_SESSION['usuario']['id'], $tipo, $qtd]);
    db()->commit();
    ir('produtos.php', 'Estoque atualizado.');
}

$busca = is_string($_GET['busca'] ?? null) ? trim($_GET['busca']) : '';
$produtos = query('SELECT * FROM produtos WHERE nome LIKE ? ORDER BY nome', ['%' . $busca . '%'])->fetchAll();
$historico = query('SELECT m.*, p.nome AS produto, u.nome AS usuario FROM movimentacoes m
    JOIN produtos p ON p.id = m.produto_id JOIN usuarios u ON u.id = m.usuario_id
    ORDER BY m.id DESC LIMIT 10')->fetchAll();

topo('Estoque'); ?>
<form method="post" class="cartao">
  <?= csrf() ?><input type="hidden" name="acao" value="novo">
  <label>Produto <input name="nome" maxlength="120" required></label>
  <label>Quantidade <input type="number" name="quantidade" min="0" required></label>
  <label>Mínimo <input type="number" name="minimo" min="0" required></label>
  <button>Cadastrar</button>
</form>
<form class="linha"><input name="busca" placeholder="Buscar produto" value="<?= e($busca) ?>"><button>Buscar</button></form>
<table><tr><th>Produto</th><th>Saldo</th><th>Movimentar</th></tr>
<?php foreach ($produtos as $p): ?>
  <tr<?= $p['quantidade'] < $p['minimo'] ? ' class="baixo"' : '' ?>>
    <td><?= e($p['nome']) ?></td><td><?= e($p['quantidade']) ?></td>
    <td><form method="post" class="linha">
      <?= csrf() ?><input type="hidden" name="id" value="<?= e($p['id']) ?>">
      <input type="number" name="quantidade" min="1" required>
      <button name="tipo" value="entrada">Entrada</button>
      <button name="tipo" value="saida">Saída</button>
    </form></td>
  </tr>
<?php endforeach ?>
</table>
<h2>Últimas movimentações</h2>
<table><tr><th>Data</th><th>Produto</th><th>Tipo</th><th>Qtd</th><th>Usuário</th></tr>
<?php foreach ($historico as $m): ?>
  <tr><td><?= e(date('d/m/Y H:i', strtotime($m['criado_em']))) ?></td><td><?= e($m['produto']) ?></td>
      <td><?= e($m['tipo']) ?></td><td><?= e($m['quantidade']) ?></td><td><?= e($m['usuario']) ?></td></tr>
<?php endforeach ?>
</table>
<?php rodape();
