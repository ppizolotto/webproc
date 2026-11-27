<?php
// Inserção de Notas e Classificação. [recriado]
// Aparece no diagrama de contexto (Figura 1) e na conclusão do relatório, sem tela nem tabela.
// Regra adotada aqui: classifica por nota (maior primeiro); empate desempata pelo mais velho,
// mesma preferência usada para o internato. Só entram inscrições com pagamento confirmado.
require __DIR__ . '/../inc/admin.php';

$cursos = cursos();
$cursoId = (int) ($_GET['curso_id'] ?? $_POST['curso_id'] ?? ($cursos[0]['id'] ?? 0));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verificar();
    $pdo = db();
    $pdo->beginTransaction();
    $up = $pdo->prepare('UPDATE candidatos SET nota = ? WHERE id = ? AND curso_id = ?');
    foreach ((array) ($_POST['nota'] ?? []) as $id => $n) {
        $n = trim(str_replace(',', '.', (string) $n));
        $valor = $n === '' ? null : max(0, min(100, (float) $n));
        $up->execute([$valor, (int) $id, $cursoId]);
    }
    // recalcula a classificação do curso
    $pdo->prepare('UPDATE candidatos SET classificacao = NULL WHERE curso_id = ?')->execute([$cursoId]);
    $st = $pdo->prepare('SELECT id FROM candidatos WHERE curso_id = ? AND status = 1 AND nota IS NOT NULL ORDER BY nota DESC, data_nasc ASC, id ASC');
    $st->execute([$cursoId]);
    $cl = $pdo->prepare('UPDATE candidatos SET classificacao = ? WHERE id = ?');
    foreach ($st->fetchAll(PDO::FETCH_COLUMN) as $i => $id) {
        $cl->execute([$i + 1, $id]);
    }
    $pdo->commit();
    flash('Notas salvas e classificação recalculada.');
    header('Location: ' . url('admin/notas.php') . '?curso_id=' . $cursoId);
    exit;
}

$st = db()->prepare('SELECT id, nome, status, nota, classificacao FROM candidatos WHERE curso_id = ? ORDER BY classificacao IS NULL, classificacao, nome');
$st->execute([$cursoId]);
$lista = $st->fetchAll();
$vagas = (int) (array_column($cursos, 'vagas', 'id')[$cursoId] ?? 0);

topo_admin('Notas');
?>
<form method="get" class="filtros">
  <div><label class="rot">Curso</label><select name="curso_id" onchange="this.form.submit()">
    <?php foreach ($cursos as $c): ?><option value="<?= $c['id'] ?>"<?= $c['id'] == $cursoId ? ' selected' : '' ?>><?= h($c['nome']) ?></option><?php endforeach; ?>
  </select></div>
  <div>Vagas: <b><?= $vagas ?></b></div>
</form>
<form method="post">
  <?= csrf_campo() ?><input type="hidden" name="curso_id" value="<?= $cursoId ?>">
  <table class="lista">
    <tr><th>Classif.</th><th>Inscrição</th><th>Nome</th><th>Pagamento</th><th>Nota (0–100)</th></tr>
    <?php foreach ($lista as $c): ?>
      <tr>
        <td class="c"><?= $c['classificacao'] ? $c['classificacao'] . 'º' . ($c['classificacao'] <= $vagas ? ' ✔' : '') : '—' ?></td>
        <td class="c"><?= numero_inscricao((int) $c['id']) ?></td>
        <td><?= h($c['nome']) ?></td>
        <td class="c <?= $c['status'] ? 'verde' : 'vermelho' ?>"><?= $c['status'] ? 'Confirmado' : 'Pendente' ?></td>
        <td class="c"><input type="text" name="nota[<?= (int) $c['id'] ?>]" value="<?= $c['nota'] === null ? '' : h(number_format((float) $c['nota'], 2, ',', '')) ?>" style="width:70px"></td>
      </tr>
    <?php endforeach; ?>
  </table>
  <p class="dica">✔ = dentro do número de vagas. Inscrições com pagamento pendente não entram na classificação.</p>
  <div class="botoes"><button type="submit">Salvar notas</button></div>
</form>
<?php rodape();
