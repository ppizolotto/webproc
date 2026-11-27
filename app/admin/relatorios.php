<?php
// Relatórios: inscritos, por curso, por cidade de prova e classificados. [recriado]
// Itens do diagrama de contexto (Figura 1): Relatório de Inscritos, Por Cursos, Por Cidades/Prova.
require __DIR__ . '/../inc/admin.php';

$tipo = $_GET['tipo'] ?? 'cursos';
$f = $_GET;

// Exportação CSV da relação de inscritos (abre no Excel/LibreOffice)
if ($tipo === 'inscritos' && isset($f['csv'])) {
    $lista = buscar_candidatos($f);
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="inscritos-' . date('Ymd-His') . '.csv"');
    $out = fopen('php://output', 'w');
    fwrite($out, "\xEF\xBB\xBF");
    fputcsv($out, ['Inscrição', 'Nome', 'CPF', 'Curso', 'Cidade da prova', 'Internato', 'Pagamento'], ';', '"', '');
    foreach ($lista as $c) {
        fputcsv($out, [numero_inscricao((int) $c['id']), $c['nome'], cpf_formatar($c['cpf']), $c['curso_nome'],
            $c['cidade_prova'], $c['internato'] ? 'Sim' : 'Não', $c['status'] ? 'Confirmado' : 'Pendente'], ';', '"', '');
    }
    exit;
}

topo_admin('Relatórios');
$abas = ['cursos' => 'Por curso', 'cidades' => 'Por cidade de prova', 'inscritos' => 'Relação de inscritos', 'classificados' => 'Classificados'];
echo '<div class="filtros">';
foreach ($abas as $k => $r) {
    echo '<a class="botao"' . ($k === $tipo ? ' style="font-weight:bold"' : '') . ' href="?tipo=' . $k . '">' . h($r) . '</a>';
}
echo '<button onclick="window.print()">🖨 Imprimir</button></div>';

if ($tipo === 'cursos'):
    $l = db()->query('SELECT k.nome, k.vagas, COUNT(c.id) inscritos, COALESCE(SUM(c.status),0) confirmados, COALESCE(SUM(c.internato),0) internato
                        FROM cursos k LEFT JOIN candidatos c ON c.curso_id = k.id GROUP BY k.id, k.nome, k.vagas ORDER BY k.id')->fetchAll(); ?>
  <h1>Inscritos por curso</h1>
  <table class="lista">
    <tr><th>Curso</th><th>Vagas</th><th>Inscritos</th><th>Confirmados</th><th>Internato</th><th>Candidato/vaga</th></tr>
    <?php foreach ($l as $r): ?>
      <tr><td><?= h($r['nome']) ?></td><td class="c"><?= $r['vagas'] ?></td><td class="c"><?= $r['inscritos'] ?></td>
          <td class="c"><?= $r['confirmados'] ?></td><td class="c"><?= $r['internato'] ?></td>
          <td class="c"><?= $r['vagas'] ? number_format($r['inscritos'] / $r['vagas'], 2, ',', '') : '-' ?></td></tr>
    <?php endforeach; ?>
  </table>
  <p class="total">Total de inscritos: <?= array_sum(array_column($l, 'inscritos')) ?></p>

<?php elseif ($tipo === 'cidades'):
    $l = db()->query('SELECT c.cidade_prova, k.nome curso, COUNT(*) n FROM candidatos c JOIN cursos k ON k.id = c.curso_id
                       GROUP BY c.cidade_prova, k.id, k.nome ORDER BY c.cidade_prova, k.id')->fetchAll(); ?>
  <h1>Inscritos por cidade de prova</h1>
  <table class="lista">
    <tr><th>Cidade da prova</th><th>Curso</th><th>Inscritos</th></tr>
    <?php foreach ($l as $r): ?>
      <tr><td><?= h($r['cidade_prova']) ?></td><td><?= h($r['curso']) ?></td><td class="c"><?= $r['n'] ?></td></tr>
    <?php endforeach; ?>
  </table>
  <?php $tot = [];
  foreach ($l as $r) { $tot[$r['cidade_prova']] = ($tot[$r['cidade_prova']] ?? 0) + $r['n']; } ?>
  <p class="total"><?php foreach ($tot as $cid => $n): ?><?= h($cid) ?>: <?= $n ?> &nbsp; <?php endforeach; ?></p>

<?php elseif ($tipo === 'inscritos'):
    $lista = buscar_candidatos($f, 'k.id, c.nome'); ?>
  <form method="get" class="filtros">
    <input type="hidden" name="tipo" value="inscritos">
    <?= filtros_html($f) ?>
    <div><button type="submit">Filtrar</button> <button type="submit" name="csv" value="1">⬇ CSV</button></div>
  </form>
  <h1>Relação de inscritos</h1>
  <table class="lista">
    <tr><th>Inscrição</th><th>Nome</th><th>Curso</th><th>Cidade da prova</th><th>Pagamento</th></tr>
    <?php foreach ($lista as $c): ?>
      <tr><td class="c"><?= numero_inscricao((int) $c['id']) ?></td><td><?= h($c['nome']) ?></td><td class="c"><?= h($c['curso_nome']) ?></td>
          <td class="c"><?= h($c['cidade_prova']) ?></td><td class="c <?= $c['status'] ? 'verde' : 'vermelho' ?>"><?= $c['status'] ? 'Confirmado' : 'Pendente' ?></td></tr>
    <?php endforeach; ?>
  </table>
  <p class="total">Total de inscritos: <?= count($lista) ?></p>

<?php else:
    $l = db()->query('SELECT c.id, c.nome, c.nota, c.classificacao, k.nome curso, k.vagas FROM candidatos c JOIN cursos k ON k.id = c.curso_id
                       WHERE c.classificacao IS NOT NULL ORDER BY k.id, c.classificacao')->fetchAll(); ?>
  <h1>Relatório final dos classificados</h1>
  <?php if (!$l): ?><p>Nenhuma nota lançada ainda. Use a aba <a href="<?= h(url('admin/notas.php')) ?>">Notas</a>.</p><?php endif; ?>
  <table class="lista">
    <tr><th>Curso</th><th>Classif.</th><th>Inscrição</th><th>Nome</th><th>Nota</th><th>Situação</th></tr>
    <?php foreach ($l as $r): ?>
      <tr><td class="c"><?= h($r['curso']) ?></td><td class="c"><?= $r['classificacao'] ?>º</td><td class="c"><?= numero_inscricao((int) $r['id']) ?></td>
          <td><?= h($r['nome']) ?></td><td class="c"><?= number_format((float) $r['nota'], 2, ',', '') ?></td>
          <td class="c <?= $r['classificacao'] <= $r['vagas'] ? 'verde' : '' ?>"><?= $r['classificacao'] <= $r['vagas'] ? 'Classificado' : 'Suplente' ?></td></tr>
    <?php endforeach; ?>
  </table>
<?php endif;
rodape();
