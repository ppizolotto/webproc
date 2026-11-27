<?php
// Área do Candidato (Figura 13). [recriado]
// Inclui "Consultar Notas" do diagrama de contexto (Figura 1), não mostrado nos prints.
require __DIR__ . '/inc/bootstrap.php';

$c = exigir_candidato();
topo('Área do Candidato', ['sair' => url('sair.php')]);
?>
<h1>Área do Candidato</h1>
<p style="text-align:right">Bem Vindo - <b><?= h(mb_strtoupper($c['nome'])) ?></b></p>

<table class="lista">
  <tr><td>Inscrição nº</td><td><b><?= numero_inscricao((int) $c['id']) ?></b></td></tr>
  <tr><td>Curso</td><td><?= h($c['curso_nome']) ?></td></tr>
  <tr><td>Situação da inscrição</td>
      <td class="<?= $c['status'] ? 'verde' : 'vermelho' ?>"><b><?= $c['status'] ? 'Confirmada (pagamento recebido)' : 'Aguardando confirmação do pagamento' ?></b></td></tr>
  <?php if ($c['nota'] !== null): ?>
    <tr><td>Nota</td><td><b><?= number_format((float) $c['nota'], 2, ',', '') ?></b></td></tr>
    <tr><td>Classificação</td><td><b><?= $c['classificacao'] ? h($c['classificacao'] . 'º lugar') : '—' ?></b></td></tr>
  <?php endif; ?>
</table>

<ul class="menu-inicial" style="margin-top:16px">
  <li><a href="<?= h(url('ficha.php')) ?>" target="_blank">🖨 Imprimir Inscrição</a></li>
  <li><a href="<?= h(url('gru.php')) ?>" target="_blank">💲 Imprimir Guia de Pagamento - GRU</a></li>
  <?php if ($c['internato']): ?>
    <li><a href="<?= h(url('ficha_internato.php')) ?>" target="_blank">🏠 Imprimir Ficha Internato</a></li>
  <?php endif; ?>
</ul>
<?php rodape();
