<?php
// Tela dos Editais (Figura 15). [recriado a partir do print]
require __DIR__ . '/inc/bootstrap.php';

$editais = db()->query('SELECT * FROM editais ORDER BY data_inicial DESC')->fetchAll();
$hoje = date('Y-m-d');

topo('Editais');
?>
<h1>EDITAL - Processo Seletivo</h1>
<table class="lista">
  <?php foreach ($editais as $e):
      $aberto = $hoje >= $e['data_inicial'] && $hoje <= $e['data_final'];
      $antes = $hoje < $e['data_inicial']; ?>
    <tr>
      <td>📄 <a href="<?= h(url($e['arquivo'])) ?>" target="_blank"><?= h($e['nome']) ?></a></td>
      <td class="c"><?= h(data_br($e['data_inicial'])) ?> - <?= h(data_br($e['data_final'])) ?></td>
      <td class="c <?= $aberto ? 'verde' : 'vermelho' ?>">
        <?= $aberto ? 'Inscrições Abertas' : ($antes ? 'Em breve' : 'Inscrições Encerradas') ?>
      </td>
    </tr>
  <?php endforeach; ?>
  <?php if (!$editais): ?><tr><td>Nenhum edital publicado.</td></tr><?php endif; ?>
</table>
<p style="text-align:right"><a href="<?= h(url('index.php')) ?>">⬅ Voltar</a></p>
<?php rodape();
