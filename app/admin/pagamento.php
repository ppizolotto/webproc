<?php
// Confirmar pagamento da taxa de inscrição. [recriado a partir da descrição no relatório]
// Busca um candidato específico ou lista os não confirmados; relatório dos pagos.
require __DIR__ . '/../inc/admin.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verificar();
    $novo = ($_POST['acao'] ?? '') === 'confirmar' ? 1 : 0;
    db()->prepare('UPDATE candidatos SET status = ? WHERE id = ?')->execute([$novo, (int) $_POST['id']]);
    flash($novo ? 'Pagamento confirmado.' : 'Confirmação desfeita.');
    header('Location: ' . url('admin/pagamento.php') . '?' . http_build_query(array_intersect_key($_POST, ['busca' => 1, 'status' => 1])));
    exit;
}

$f = $_GET + ['status' => '0'];
$lista = buscar_candidatos($f);

topo_admin('Pagamento');
?>
<form method="get" class="filtros">
  <?= filtros_html($f, ['busca', 'status', 'curso_id']) ?>
  <div><button type="submit">🔍 Buscar</button></div>
</form>
<table class="lista">
  <tr><th>Inscrição</th><th>Nome</th><th>CPF</th><th>Curso</th><th>Situação</th><th>Ação</th></tr>
  <?php foreach ($lista as $c): ?>
    <tr>
      <td class="c"><?= numero_inscricao((int) $c['id']) ?></td>
      <td><?= h($c['nome']) ?></td>
      <td class="c"><?= h(cpf_formatar($c['cpf'])) ?></td>
      <td class="c"><?= h($c['curso_nome']) ?></td>
      <td class="c <?= $c['status'] ? 'verde' : 'vermelho' ?>"><?= $c['status'] ? 'Confirmado' : 'Pendente' ?></td>
      <td class="acoes"><?= $c['status']
          ? botao_post('', ['acao' => 'desfazer', 'id' => $c['id'], 'busca' => $f['busca'] ?? '', 'status' => $f['status']], '↩️', 'Desfazer confirmação', 'Desfazer a confirmação de pagamento?')
          : botao_post('', ['acao' => 'confirmar', 'id' => $c['id'], 'busca' => $f['busca'] ?? '', 'status' => $f['status']], '✅', 'Confirmar pagamento') ?></td>
    </tr>
  <?php endforeach; ?>
</table>
<p class="total">Total: <?= count($lista) ?> inscrição(ões)</p>
<?php rodape();
