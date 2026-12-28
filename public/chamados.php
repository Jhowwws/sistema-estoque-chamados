<?php
require __DIR__ . '/../includes/app.php';
exigir_login();

$prioridades = ['baixa', 'media', 'alta'];
$status = ['aberto', 'em andamento', 'resolvido'];

if (validar_post()) {
    if (campo('acao') === 'novo') {
        $titulo = mb_substr(campo('titulo'), 0, 150);
        $descricao = mb_substr(campo('descricao'), 0, 5000);
        if ($titulo === '' || $descricao === '' || !in_array(campo('prioridade'), $prioridades, true)) {
            ir('chamados.php', 'Preencha os campos corretamente.');
        }
        query('INSERT INTO chamados (titulo, descricao, prioridade, usuario_id) VALUES (?, ?, ?, ?)',
            [$titulo, $descricao, campo('prioridade'), $_SESSION['usuario']['id']]);
        ir('chamados.php', 'Chamado aberto.');
    }
    $id = inteiro('id', 1);
    if ($id !== null && in_array(campo('status'), $status, true)) {
        query('UPDATE chamados SET status = ? WHERE id = ?', [campo('status'), $id]);
        ir('chamados.php', 'Status atualizado.');
    }
    ir('chamados.php', 'Dados inválidos.');
}

$filtro = in_array($_GET['status'] ?? '', $status, true) ? $_GET['status'] : '';
$chamados = query('SELECT c.*, u.nome AS autor FROM chamados c JOIN usuarios u ON u.id = c.usuario_id'
    . ($filtro ? ' WHERE c.status = ?' : '') . ' ORDER BY c.id DESC', $filtro ? [$filtro] : [])->fetchAll();

topo('Chamados'); ?>
<form method="post" class="cartao">
  <?= csrf() ?><input type="hidden" name="acao" value="novo">
  <label>Título <input name="titulo" maxlength="150" required></label>
  <label>Descrição <textarea name="descricao" rows="3" required></textarea></label>
  <label>Prioridade <select name="prioridade">
    <option value="baixa">Baixa</option><option value="media" selected>Média</option><option value="alta">Alta</option>
  </select></label>
  <button>Abrir chamado</button>
</form>
<p>Filtrar: <a href="chamados.php">todos</a>
<?php foreach ($status as $s): ?> · <a href="?status=<?= e(urlencode($s)) ?>"><?= e($s) ?></a><?php endforeach ?></p>
<?php foreach ($chamados as $c): ?>
  <article class="cartao">
    <h3>#<?= e($c['id']) ?> <?= e($c['titulo']) ?></h3>
    <small>Prioridade <?= e($c['prioridade']) ?> · <?= e($c['autor']) ?> · <?= e(date('d/m/Y H:i', strtotime($c['criado_em']))) ?></small>
    <p><?= nl2br(e($c['descricao'])) ?></p>
    <form method="post" class="linha">
      <?= csrf() ?><input type="hidden" name="id" value="<?= e($c['id']) ?>">
      <select name="status"><?php foreach ($status as $s): ?>
        <option<?= $s === $c['status'] ? ' selected' : '' ?>><?= e($s) ?></option><?php endforeach ?>
      </select>
      <button>Atualizar</button>
    </form>
  </article>
<?php endforeach ?>
<?php rodape();
