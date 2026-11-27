<?php
// Painel de Controle — Cursos (Figuras 17 e 18). [recriado a partir do print]
require __DIR__ . '/../inc/admin.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verificar();
    $id = (int) ($_POST['id'] ?? 0);
    $acao = $_POST['acao'] ?? '';
    if ($acao === 'excluir') {
        $st = db()->prepare('SELECT COUNT(*) FROM candidatos WHERE curso_id = ?');
        $st->execute([$id]);
        if ($st->fetchColumn() > 0) {
            flash('Este curso tem inscritos e não pode ser excluído. Feche as inscrições dele em vez disso.', 'erro');
        } else {
            db()->prepare('DELETE FROM cursos WHERE id = ?')->execute([$id]);
            flash('Curso excluído.');
        }
    } elseif ($acao === 'alternar') {
        db()->prepare('UPDATE cursos SET aberto = 1 - aberto WHERE id = ?')->execute([$id]);
        flash('Status do curso alterado.');
    }
    redirecionar('admin/index.php');
}

$cursos = cursos();
topo_admin('Cursos');
?>
<table class="lista">
  <tr><th>Curso</th><th>Categoria</th><th>Vagas</th><th>Status</th><th>Ações</th></tr>
  <?php foreach ($cursos as $c): ?>
    <tr>
      <td><?= h($c['nome']) ?></td>
      <td class="c"><?= h($c['escolaridade']) ?></td>
      <td class="c"><?= (int) $c['vagas'] ?></td>
      <td class="c"><?= botao_post('', ['acao' => 'alternar', 'id' => $c['id']],
            $c['aberto'] ? '<span class="vermelho">Aberto</span>' : '<span>Fechado</span>', 'Abrir/fechar inscrições') ?></td>
      <td class="acoes">
        <a href="<?= h(url('admin/curso_form.php?id=' . $c['id'])) ?>" title="Editar">✏️</a>
        <?= botao_post('', ['acao' => 'excluir', 'id' => $c['id']], '❌', 'Excluir', 'Excluir este curso?') ?>
      </td>
    </tr>
  <?php endforeach; ?>
</table>
<p style="text-align:right"><a class="botao" href="<?= h(url('admin/curso_form.php')) ?>">➕ Cadastrar Curso</a></p>
<?php rodape();
