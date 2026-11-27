<?php
// Gráfico de Inscritos — relação candidato/vaga em tempo real (Figura 14).
// Versão modernizada do código ORIGINAL transcrito em original/grafico.php:
//  - mysql_* -> PDO; 3 consultas por curso -> 1 consulta com LEFT JOIN
//  - ligação por curso_id em vez do nome do curso
//  - mostra também cursos ainda sem inscritos
//  - a largura da barra era "inscritos" em pixels; aqui é proporcional ao maior índice
require __DIR__ . '/inc/bootstrap.php';

$linhas = db()->query(
    'SELECT k.nome, k.vagas, k.icone, COUNT(c.id) AS inscritos
       FROM cursos k
  LEFT JOIN candidatos c ON c.curso_id = k.id
      WHERE k.aberto = 1
   GROUP BY k.id, k.nome, k.vagas, k.icone
   ORDER BY k.id'
)->fetchAll();

$maior = 0.0;
foreach ($linhas as &$l) {
    $l['indice'] = $l['vagas'] > 0 ? $l['inscritos'] / $l['vagas'] : 0;
    $maior = max($maior, $l['indice']);
}
unset($l);

topo('Gráfico de Inscritos');
?>
<h1>Gráfico de Inscritos — Candidatos por Vaga</h1>
<?php foreach ($linhas as $l):
    $largura = $maior > 0 ? max(1, (int) round($l['indice'] / $maior * 100)) : 0; ?>
  <div class="grafico-curso">
    <div class="titulo">➤ <?= h($l['nome']) ?></div>
    <div class="numeros">
      Inscritos: <b><?= str_pad((string) $l['inscritos'], 3, '0', STR_PAD_LEFT) ?></b>
      Vagas: <b><?= (int) $l['vagas'] ?></b>
      Índice: <b><?= number_format($l['indice'], 2, ',', '') ?></b>
      Candidatos Por Vaga
    </div>
    <div class="barra-linha">
      <?= icone_curso($l['icone']) ?>
      <div class="barra" style="width: <?= $largura ?>%" title="<?= number_format($l['indice'], 2, ',', '') ?> candidatos por vaga"></div>
    </div>
  </div>
<?php endforeach; ?>
<p style="text-align:right"><a href="<?= h(url('index.php')) ?>">⬅ Voltar</a></p>
<?php rodape();
