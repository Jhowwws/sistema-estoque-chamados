<?php
require __DIR__ . '/../includes/app.php';
exigir_login();

$abertos  = query("SELECT COUNT(*) FROM chamados WHERE status <> 'resolvido'")->fetchColumn();
$produtos = query('SELECT COUNT(*) FROM produtos')->fetchColumn();
$baixos   = query('SELECT nome, quantidade, minimo FROM produtos WHERE quantidade < minimo ORDER BY nome')->fetchAll();

topo('Painel'); ?>
<div class="numeros">
  <div class="cartao"><strong><?= e($abertos) ?></strong>chamados pendentes</div>
  <div class="cartao"><strong><?= e($produtos) ?></strong>produtos</div>
  <div class="cartao"><strong><?= count($baixos) ?></strong>abaixo do mínimo</div>
</div>
<h2>Repor estoque</h2>
<table><tr><th>Produto</th><th>Atual</th><th>Mínimo</th></tr>
<?php foreach ($baixos as $p): ?>
  <tr><td><?= e($p['nome']) ?></td><td><?= e($p['quantidade']) ?></td><td><?= e($p['minimo']) ?></td></tr>
<?php endforeach ?>
</table>
<?php rodape();
